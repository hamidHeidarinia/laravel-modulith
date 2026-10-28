<?php

namespace Modulith\Modules;

use Illuminate\Support\Str;

class Module
{
    /**
     * @param string $name Relative module path separated by /, e.g. "TaskManager/Hamid"
     */
    public function __construct(
        public string $name,
        public string $path,
        public bool $enabled = true,
    ) {
    }

    /**
     * Name segments in StudlyCase, e.g. ['TaskManager', 'Hamid']
     */
    public function segments(): array
    {
        return array_values(array_map(
            fn (string $s) => Str::studly($s),
            array_filter(explode('/', trim($this->name, '/')), fn ($s) => $s !== '')
        ));
    }

    /**
     * Last name segment (used for class names), e.g. "Hamid"
     */
    public function shortName(): string
    {
        $segments = $this->segments();
        return end($segments) ?: $this->name;
    }

    /**
     * Full namespace joined by \ (without the Modules prefix), e.g. "TaskManager\Hamid"
     */
    public function namespacePath(): string
    {
        return implode('\\', $this->segments());
    }

    /**
     * Unique flat alias (kebab-case joined by -) for config/view/lang, e.g. "task-manager-hamid"
     */
    public function alias(): string
    {
        return implode('-', array_map(fn ($s) => Str::kebab($s), $this->segments()));
    }

    /**
     * Nested route prefix (kebab-case joined by /), e.g. "task-manager/hamid"
     */
    public function routePrefix(): string
    {
        return implode('/', array_map(fn ($s) => Str::kebab($s), $this->segments()));
    }

    /**
     * Route name prefix joined by ".", e.g. "task-manager.hamid"
     */
    public function routeName(): string
    {
        return implode('.', array_map(fn ($s) => Str::kebab($s), $this->segments()));
    }

    public function serviceProviderClass(): string
    {
        return 'Modules\\' . $this->namespacePath() . '\\Providers\\' . $this->shortName() . 'ServiceProvider';
    }

    public function jsonPath(): string
    {
        return $this->path . '/module.json';
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'path' => $this->path,
            'enabled' => $this->enabled,
        ];
    }
}
