<?php

namespace Modulith;

use Illuminate\Support\ServiceProvider;
use Modulith\Console\Commands\ModuleDisableCommand;
use Modulith\Console\Commands\ModuleEnableCommand;
use Modulith\Console\Commands\ModuleListCommand;
use Modulith\Console\Commands\Migrate\ModuleMigrateCommand;
use Modulith\Console\Commands\Migrate\ModuleMigrateRefreshCommand;
use Modulith\Console\Commands\Migrate\ModuleMigrateResetCommand;
use Modulith\Console\Commands\Migrate\ModuleMigrateRollbackCommand;
use Modulith\Console\Commands\Migrate\ModuleMigrateStatusCommand;
use Modulith\Console\Commands\ModuleDeleteCommand;
use Modulith\Console\Commands\ModuleMakeCommand;
use Modulith\Console\Commands\ModulePublishCommand;
use Modulith\Console\Commands\ModuleRouteListCommand;
use Modulith\Console\Commands\ModuleSeedCommand;
use Modulith\Console\Commands\ModuleTestCommand;
use Modulith\Generators\GeneratorRegistry;
use Modulith\Modules\ModuleManager;

class ModulithServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/modulith.php', 'modulith');

        $this->app->singleton(ModuleManager::class, function ($app) {
            return new ModuleManager(
                $app['files'],
                base_path(config('modulith.modules_path', 'Modules')),
                base_path(config('modulith.status_file', 'modules_statuses.json')),
            );
        });

        $this->app->alias(ModuleManager::class, 'modulith');
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/modulith.php' => config_path('modulith.php'),
        ], 'modulith-config');

        $this->publishes([
            __DIR__ . '/../stubs' => base_path('stubs/modulith'),
        ], 'modulith-stubs');

        if ($this->app->runningInConsole()) {
            $this->commands([
                ModuleMakeCommand::class,
                ModuleListCommand::class,
                ModuleEnableCommand::class,
                ModuleDisableCommand::class,
                ModuleDeleteCommand::class,
                ModuleMigrateCommand::class,
                ModuleMigrateRollbackCommand::class,
                ModuleMigrateResetCommand::class,
                ModuleMigrateRefreshCommand::class,
                ModuleMigrateStatusCommand::class,
                ModuleSeedCommand::class,
                ModuleRouteListCommand::class,
                ModuleTestCommand::class,
                ModulePublishCommand::class,
                ...GeneratorRegistry::commands(),
            ]);
        }

        $this->registerModules();
    }

    /**
     * Automatically loads the service provider of every enabled module
     * (routes, views, migrations and translations are registered inside each module's own service provider)
     */
    protected function registerModules(): void
    {
        /** @var ModuleManager $manager */
        $manager = $this->app->make(ModuleManager::class);

        foreach ($manager->enabled() as $module) {
            $providerClass = $module->serviceProviderClass();

            if (class_exists($providerClass)) {
                $this->app->register($providerClass);
            }
        }
    }
}
