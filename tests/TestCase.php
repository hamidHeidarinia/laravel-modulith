<?php

namespace Modulith\Tests;

use Illuminate\Filesystem\Filesystem;
use Modulith\Facades\Module;
use Modulith\ModulithServiceProvider;
use Modulith\Modules\ModuleManager;
use Modulith\Support\ComposerRunner;
use Modulith\Tests\Support\FakeComposerRunner;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    /** Isolated temporary directory used as the test application's base_path */
    protected string $workspace;

    protected FakeComposerRunner $composer;

    protected function setUp(): void
    {
        $this->workspace = sys_get_temp_dir() . '/modulith-tests-' . uniqid('', true);

        mkdir($this->workspace . '/Modules', 0777, true);

        file_put_contents($this->workspace . '/composer.json', json_encode([
            'name' => 'test/app',
            'autoload' => ['psr-4' => ['App\\' => 'app/']],
        ], JSON_PRETTY_PRINT));

        $this->composer = new FakeComposerRunner();

        parent::setUp();

        // From here on, base_path() points to the temporary workspace
        // so that no test touches the real files.
        $this->app->setBasePath($this->workspace);

        $this->app->singleton(ModuleManager::class, fn ($app) => new ModuleManager(
            $app['files'],
            $this->workspace . '/Modules',
            $this->workspace . '/modules_statuses.json',
        ));

        $this->app->instance(ComposerRunner::class, $this->composer);

        Module::clearResolvedInstance('modulith');
    }

    protected function tearDown(): void
    {
        parent::tearDown();

        (new Filesystem())->deleteDirectory($this->workspace);
    }

    protected function getPackageProviders($app): array
    {
        return [ModulithServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return ['Module' => Module::class];
    }

    protected function defineEnvironment($app): void
    {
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
     * Quickly creates a minimal module (module.json only) and rescans.
     */
    protected function createBareModule(string $name, array $meta = []): void
    {
        $dir = $this->modulePath($name);
        mkdir($dir, 0777, true);
        file_put_contents($dir . '/module.json', json_encode(['name' => basename($name)] + $meta));

        $this->manager()->scan();
    }
}
