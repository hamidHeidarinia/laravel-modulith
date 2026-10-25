<?php

namespace Modular\Tests;

use Illuminate\Filesystem\Filesystem;
use Modular\Console\Commands\ModuleMakeCommand;
use Modular\Facades\Module;
use Modular\ModularServiceProvider;
use Modular\Modules\ModuleManager;
use Modular\Tests\Support\TestableModuleMakeCommand;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    /** Isolated temporary directory used as the base_path of the test application */
    protected string $workspace;

    protected function setUp(): void
    {
        $this->workspace = sys_get_temp_dir() . '/modular-tests-' . uniqid('', true);

        mkdir($this->workspace . '/Modules', 0777, true);

        file_put_contents($this->workspace . '/composer.json', json_encode([
            'name' => 'test/app',
            'autoload' => ['psr-4' => ['App\\' => 'app/']],
        ], JSON_PRETTY_PRINT));

        TestableModuleMakeCommand::$dumpAutoloadCalls = 0;

        parent::setUp();

        // From here on, base_path() points to the temporary workspace
        // so that no test touches the real files.
        $this->app->setBasePath($this->workspace);

        $this->app->singleton(ModuleManager::class, fn ($app) => new ModuleManager(
            $app['files'],
            $this->workspace . '/Modules',
            $this->workspace . '/modules_statuses.json',
        ));

        Module::clearResolvedInstance('modular');
    }

    protected function tearDown(): void
    {
        parent::tearDown();

        (new Filesystem())->deleteDirectory($this->workspace);
    }

    protected function getPackageProviders($app): array
    {
        return [ModularServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return ['Module' => Module::class];
    }

    protected function defineEnvironment($app): void
    {
        $app->bind(ModuleMakeCommand::class, TestableModuleMakeCommand::class);

        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
    }

    protected function manager(): ModuleManager
    {
        return $this->app->make(ModuleManager::class);
    }

    protected function modulePath(string $append = ''): string
    {
        return $this->workspace . '/Modules' . ($append !== '' ? '/' . ltrim($append, '/') : '');
    }

    protected function statusFile(): string
    {
        return $this->workspace . '/modules_statuses.json';
    }

    protected function rootComposerJson(): array
    {
        return json_decode(file_get_contents($this->workspace . '/composer.json'), true);
    }

    /**
    * Quickly create a minimal module (only module.json) and rescan.
    */
    protected function createBareModule(string $name, array $meta = []): void
    {
        $dir = $this->modulePath($name);
        mkdir($dir, 0777, true);
        file_put_contents($dir . '/module.json', json_encode(['name' => basename($name)] + $meta));

        $this->manager()->scan();
    }
}
