<?php

namespace Modular;

use Illuminate\Support\ServiceProvider;
use Modular\Console\Commands\ModuleDisableCommand;
use Modular\Console\Commands\ModuleEnableCommand;
use Modular\Console\Commands\ModuleListCommand;
use Modular\Console\Commands\Migrate\ModuleMigrateCommand;
use Modular\Console\Commands\Migrate\ModuleMigrateRefreshCommand;
use Modular\Console\Commands\Migrate\ModuleMigrateResetCommand;
use Modular\Console\Commands\Migrate\ModuleMigrateRollbackCommand;
use Modular\Console\Commands\Migrate\ModuleMigrateStatusCommand;
use Modular\Console\Commands\ModuleMakeCommand;
use Modular\Console\Commands\ModulePublishCommand;
use Modular\Console\Commands\ModuleRouteListCommand;
use Modular\Console\Commands\ModuleSeedCommand;
use Modular\Console\Commands\ModuleTestCommand;
use Modular\Generators\GeneratorRegistry;
use Modular\Modules\ModuleManager;

class ModularServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/modular.php', 'modular');

        $this->app->singleton(ModuleManager::class, function ($app) {
            return new ModuleManager(
                $app['files'],
                base_path(config('modular.modules_path', 'Modules')),
                base_path(config('modular.status_file', 'modules_statuses.json')),
            );
        });

        $this->app->alias(ModuleManager::class, 'modular');
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/modular.php' => config_path('modular.php'),
        ], 'modular-config');

        $this->publishes([
            __DIR__ . '/../stubs' => base_path('stubs/modular'),
        ], 'modular-stubs');

        if ($this->app->runningInConsole()) {
            $this->commands([
                ModuleMakeCommand::class,
                ModuleListCommand::class,
                ModuleEnableCommand::class,
                ModuleDisableCommand::class,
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
    * Automatically load the Service Provider of every enabled module
    * (routes, views, migrations, and translations are also registered inside each module's own ServiceProvider)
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