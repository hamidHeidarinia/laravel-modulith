<?php

namespace Modulith\Tests\Feature;

use Modulith\Facades\Module;
use Modulith\ModulithServiceProvider;
use Modulith\Modules\ModuleManager;
use Modulith\Tests\TestCase;
use ReflectionMethod;

class ModulithServiceProviderTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        require_once __DIR__ . '/../Support/fake-providers.php';
    }

    public function test_module_manager_is_bound_as_singleton_with_alias(): void
    {
        $this->assertSame($this->app->make(ModuleManager::class), $this->app->make(ModuleManager::class));
        $this->assertSame($this->app->make(ModuleManager::class), $this->app->make('modulith'));
    }

    public function test_default_config_is_merged(): void
    {
        $this->assertSame('Modules', config('modulith.modules_path'));
        $this->assertSame('modules_statuses.json', config('modulith.status_file'));
        $this->assertSame('Modules', config('modulith.namespace'));
    }

    public function test_package_commands_are_registered(): void
    {
        $commands = array_keys($this->app['Illuminate\Contracts\Console\Kernel']->all());

        $expected = [
            'module:make', 'module:list', 'module:enable', 'module:disable', 'module:delete',
            'module:migrate', 'module:migrate-rollback', 'module:migrate-reset', 'module:migrate-refresh',
            'module:migrate-status', 'module:seed', 'module:route-list', 'module:test', 'module:publish',
            'module:make-controller', 'module:make-model', 'module:make-migration', 'module:make-view',
            'module:make-config', 'module:make-queue-table', 'module:make-repository', 'module:make-service',
        ];

        foreach ($expected as $command) {
            $this->assertContains($command, $commands);
        }
    }

    public function test_facade_proxies_to_the_manager(): void
    {
        $this->createBareModule('Blog');

        $this->assertTrue(Module::has('Blog'));
        $this->assertSame('Blog', Module::find('Blog')->name);
        $this->assertSame(['Blog'], array_keys(Module::all()));
        $this->assertSame($this->workspace . '/Modules', Module::modulesPath());

        Module::disable('Blog');

        $this->assertSame([], Module::enabled());
        $this->assertSame(['Blog'], array_keys(Module::disabled()));
    }

    public function test_only_enabled_modules_have_their_provider_registered(): void
    {
        $this->createBareModule('Alpha');
        $this->createBareModule('Beta');
        $this->manager()->disable('Beta');

        $this->invokeRegisterModules();

        $this->assertNotNull($this->app->getProvider(\Modules\Alpha\Providers\AlphaServiceProvider::class));
        $this->assertNull($this->app->getProvider(\Modules\Beta\Providers\BetaServiceProvider::class));
    }

    public function test_module_whose_provider_class_does_not_exist_is_skipped_silently(): void
    {
        $this->createBareModule('NoProvider');

        $this->invokeRegisterModules();

        $this->assertTrue($this->manager()->has('NoProvider'));
    }

    private function invokeRegisterModules(): void
    {
        $method = new ReflectionMethod(ModulithServiceProvider::class, 'registerModules');
        $method->setAccessible(true);
        $method->invoke(new ModulithServiceProvider($this->app));
    }
}
