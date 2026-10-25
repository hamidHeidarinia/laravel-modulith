<?php

namespace Modular\Modules;

use Illuminate\Filesystem\Filesystem;

class ModuleManager
{
    protected array $modules = [];

    public function __construct(
        protected Filesystem $files,
        protected string $modulesPath,
        protected string $statusFile,
    ) {
        $this->scan();
    }

    /**
    * Recursively scan the modules directory; every directory that contains
    * a module.json is considered a module (at any depth, so nested modules
    * are supported as well).
    */
    public function scan(): void
    {
        $this->modules = [];

        if (! $this->files->isDirectory($this->modulesPath)) {
            return;
        }

        $disabled = $this->disabledModules();
        $root = rtrim(str_replace('\\', '/', $this->modulesPath), '/');

        foreach ($this->findModuleDirectories($this->modulesPath) as $dir) {
            $normalizedDir = rtrim(str_replace('\\', '/', $dir), '/');
            $name = trim(substr($normalizedDir, strlen($root)), '/');

            $jsonPath = $dir . '/module.json';
            $meta = $this->files->exists($jsonPath)
                ? json_decode($this->files->get($jsonPath), true)
                : [];

            $this->modules[$name] = new Module(
                name: $name,
                path: $dir,
                enabled: ! in_array($name, $disabled, true),
            );
        }

        // Loading order is based on the priority in module.json (default 0)
        uasort($this->modules, function (Module $a, Module $b) {
            $pa = $this->readMeta($a)['priority'] ?? 0;
            $pb = $this->readMeta($b)['priority'] ?? 0;
            return $pa <=> $pb;
        });
    }

    /**
    * Recursively search for every directory that contains a module.json, at any depth.
    */
    protected function findModuleDirectories(string $dir): array
    {
        $found = [];

        if ($this->files->exists($dir . '/module.json')) {
            $found[] = $dir;
        }

        foreach ($this->files->directories($dir) as $sub) {
            $found = array_merge($found, $this->findModuleDirectories($sub));
        }

        return $found;
    }

    protected function readMeta(Module $module): array
    {
        if (! $this->files->exists($module->jsonPath())) {
            return [];
        }
        return json_decode($this->files->get($module->jsonPath()), true) ?? [];
    }

    public function all(): array
    {
        return $this->modules;
    }

    public function enabled(): array
    {
        return array_filter($this->modules, fn (Module $m) => $m->enabled);
    }

    public function disabled(): array
    {
        return array_filter($this->modules, fn (Module $m) => ! $m->enabled);
    }

    public function find(string $name): ?Module
    {
        return $this->modules[$name] ?? null;
    }

    /**
    * Find a module by the name the user typed; besides an exact match, it is
    * insensitive to case and to "-" and "_" (blog, article-management/category and ArticleManagement/Category are all the same).
    */
    public function resolve(string $name): ?Module
    {
        $name = trim(str_replace('\\', '/', $name), '/');

        if ($name === '') {
            return null;
        }

        if (isset($this->modules[$name])) {
            return $this->modules[$name];
        }

        $normalize = fn (string $n) => strtolower(str_replace(['-', '_'], '', $n));
        $wanted = $normalize($name);

        foreach ($this->modules as $key => $module) {
            if ($normalize($key) === $wanted) {
                return $module;
            }
        }

        return null;
    }

    public function has(string $name): bool
    {
        return isset($this->modules[$name]);
    }

    protected function disabledModules(): array
    {
        if (! $this->files->exists($this->statusFile)) {
            return [];
        }

        return json_decode($this->files->get($this->statusFile), true) ?? [];
    }

    public function enable(string $name): void
    {
        $disabled = $this->disabledModules();
        $disabled = array_values(array_diff($disabled, [$name]));
        $this->writeStatus($disabled);
        $this->scan();
    }

    public function disable(string $name): void
    {
        $disabled = $this->disabledModules();
        if (! in_array($name, $disabled, true)) {
            $disabled[] = $name;
        }
        $this->writeStatus($disabled);
        $this->scan();
    }

    protected function writeStatus(array $disabled): void
    {
        $this->files->put($this->statusFile, json_encode(array_values($disabled), JSON_PRETTY_PRINT));
    }

    public function modulesPath(?string $append = null): string
    {
        return $this->modulesPath . ($append ? '/' . ltrim($append, '/') : '');
    }
}
