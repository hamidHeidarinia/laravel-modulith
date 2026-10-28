<?php

namespace Modulith\Console\Concerns;

use Illuminate\Filesystem\Filesystem;
use Modulith\Modules\Module;
use Modulith\Modules\ModuleManager;
use Modulith\Support\Stubs;

trait InteractsWithModules
{
    /**
     * Finds the module from the argument; prints an error and returns null when it does not exist.
     */
    protected function resolveModuleOrFail(ModuleManager $manager, ?string $name): ?Module
    {
        $module = ($name === null || $name === '') ? null : $manager->resolve($name);

        if ($module === null) {
            $this->error('Module ' . ($name ?? '') . ' was not found.');
            $this->line('To see the list of modules: php artisan module:list');
        }

        return $module;
    }

    /**
     * For commands with an optional {module?} argument:
     * if a name is given only that module is targeted, otherwise all enabled modules. Returns null on error.
     *
     * @return Module[]|null
     */
    protected function targetModules(ModuleManager $manager): ?array
    {
        $name = $this->argument('module');

        if ($name === null) {
            return array_values($manager->enabled());
        }

        $module = $this->resolveModuleOrFail($manager, $name);

        return $module === null ? null : [$module];
    }

    /**
     * Writes a new timestamped migration file to the module's database/migrations directory.
     * Reports an error and returns null if a migration with the same name already exists.
     *
     * @param array<string, string> $replacements
     */
    protected function writeMigration(Module $module, Filesystem $files, string $name, string $stub, array $replacements = []): ?string
    {
        $dir = $module->path . '/database/migrations';
        $files->ensureDirectoryExists($dir);

        foreach ($files->files($dir) as $existing) {
            if (str_ends_with($existing->getFilename(), '_' . $name . '.php')) {
                $this->error("A migration named {$name} already exists.");

                return null;
            }
        }

        $path = $dir . '/' . date('Y_m_d_His') . '_' . $name . '.php';
        $files->put($path, Stubs::render(Stubs::get($files, $stub), $replacements));

        return $path;
    }
}
