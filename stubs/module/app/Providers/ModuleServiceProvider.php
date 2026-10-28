<?php

namespace Modules\{{ModuleNamespace}}\Providers;

use Illuminate\Support\ServiceProvider;

class {{ModuleName}}ServiceProvider extends ServiceProvider
{
    protected string $moduleName = '{{ModuleName}}';
    protected string $moduleNameLower = '{{module-name}}';

    /**
     * Module root path (two levels above app/Providers)
     */
    protected function modulePath(string $path = ''): string
    {
        return __DIR__ . '/../../' . ltrim($path, '/');
    }

    public function register(): void
    {
        $this->mergeConfigFrom(
            $this->modulePath('config/config.php'),
            $this->moduleNameLower
        );

        // Other module config files (e.g. module:make-config services) are merged under the key {alias}.{file}
        foreach (glob($this->modulePath('config/*.php')) ?: [] as $file) {
            $key = basename($file, '.php');

            if ($key !== 'config') {
                $this->mergeConfigFrom($file, $this->moduleNameLower . '.' . $key);
            }
        }

        $this->bindRepositories();
    }

    /**
     * Automatically binds every XRepositoryInterface in app/Repositories/Contracts to the matching XRepository
     */
    protected function bindRepositories(): void
    {
        $directory = $this->modulePath('app/Repositories/Contracts');

        if (! is_dir($directory)) {
            return;
        }

        $root = substr(__NAMESPACE__, 0, -strlen('Providers')) . 'Repositories\\';
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($directory, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if (! str_ends_with($file->getFilename(), 'RepositoryInterface.php')) {
                continue;
            }

            $relative = str_replace(['/', '\\'], '\\', substr($file->getPathname(), strlen($directory) + 1, -4));
            $interface = $root . 'Contracts\\' . $relative;
            $concrete = $root . substr($relative, 0, -strlen('Interface'));

            if (interface_exists($interface) && class_exists($concrete)) {
                $this->app->bind($interface, $concrete);
            }
        }
    }

    public function boot(): void
    {
        $this->loadRoutesFrom($this->modulePath('routes/web.php'));
        $this->loadRoutesFrom($this->modulePath('routes/api.php'));

        $this->loadMigrationsFrom($this->modulePath('database/migrations'));

        $this->loadViewsFrom($this->modulePath('resources/views'), $this->moduleNameLower);

        $this->loadTranslationsFrom($this->modulePath('resources/lang'), $this->moduleNameLower);

        $this->publishes([
            $this->modulePath('config/config.php') => config_path($this->moduleNameLower . '.php'),
        ], $this->moduleNameLower . '-config');

        $this->publishes([
            $this->modulePath('resources/views') => resource_path('views/modules/' . $this->moduleNameLower),
        ], $this->moduleNameLower . '-views');

        $this->publishes([
            $this->modulePath('resources/lang') => lang_path('modules/' . $this->moduleNameLower),
        ], $this->moduleNameLower . '-lang');

        if ($this->app->runningInConsole()) {
            $this->registerModuleCommands();
        }
    }

    /**
     * Automatically registers the Artisan commands in the module's app/Console/Commands directory
     */
    protected function registerModuleCommands(): void
    {
        $directory = $this->modulePath('app/Console/Commands');

        if (! is_dir($directory)) {
            return;
        }

        $namespace = substr(__NAMESPACE__, 0, -strlen('Providers')) . 'Console\\Commands\\';
        $commands = [];

        foreach (glob($directory . '/*.php') ?: [] as $file) {
            $class = $namespace . basename($file, '.php');

            if (class_exists($class)) {
                $commands[] = $class;
            }
        }

        if ($commands !== []) {
            $this->commands($commands);
        }
    }
}
