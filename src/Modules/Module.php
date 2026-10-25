<?php

namespace Modular\Modules;

use Illuminate\Support\Str;

class Module
{
    /**
    * @param string $name Relative module path separated by "/", e.g. "ArticleManagement/Category"
    */
    public function __construct(
        public string $name,
        public string $path,
        public bool $enabled = true,
    ) {
    }

    /**
    * Name segments in StudlyCase, e.g. ['ArticleManagement', 'Category']
    */
    public function segments(): array
    {
        return array_values(array_map(
            fn (string $s) => Str::studly($s),
            array_filter(explode('/', trim($this->name, '/')), fn ($s) => $s !== '')
        ));
    }

    /**
    * The last segment of the name (used for class names), e.g. "Category"
    */
    public function shortName(): string
    {
        $segments = $this->segments();
        return end($segments) ?: $this->name;
    }

    /**
    * Full namespace separated by "\" (without the Modules prefix), e.g. "ArticleManagement\Category"
    */
    public function namespacePath(): string
    {
        return implode('\\', $this->segments());
    }

    /**
    * Unique flat alias (kebab-case, separated by "-") for config/view/lang, e.g. "article-management-category"
    */
    public function alias(): string
    {
        return implode('-', array_map(fn ($s) => Str::kebab($s), $this->segments()));
    }

    /**
    * Nested route prefix (kebab-case, separated by "/"), e.g. "article-management/category"
    */
    public function routePrefix(): string
    {
        return implode('/', array_map(fn ($s) => Str::kebab($s), $this->segments()));
    }

    /**
    * Route name prefix separated by ".", e.g. "article-management.category"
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
