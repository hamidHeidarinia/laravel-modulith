<?php

namespace Modulith\Tests\Feature;

use Illuminate\Console\Application as ConsoleApplication;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\ServiceProvider;
use Modulith\Tests\TestCase;

/**
 * Real behaviour of the provider that module:make generates for every module:
 * extra config files, automatic command registration and publish tags.
 *
 * Every test uses a unique module name because generated classes are required inside a single process.
 */
class ModuleProviderStubTest extends TestCase
{
    public function test_generated_provider_contains_new_hooks(): void
    {
        Artisan::call('module:make', ['name' => 'ProvText']);

        $code = file_get_contents($this->modulePath('ProvText/app/Providers/ProvTextServiceProvider.php'));

        $this->assertStringContainsString("'-lang'", $code);
        $this->assertStringContainsString('registerModuleCommands', $code);
        $this->assertStringContainsString("config/*.php", $code);
        $this->assertStringNotContainsString('{{', $code);
    }

    public function test_extra_config_files_are_merged_under_alias_dot_filename(): void
    {
        Artisan::call('module:make', ['name' => 'ProvConfig']);
        Artisan::call('module:make-config', ['module' => 'ProvConfig', 'name' => 'services']);
        file_put_contents(
            $this->modulePath('ProvConfig/config/services.php'),
            "<?php\n\nreturn ['api_key' => 'secret'];\n"
        );

        require_once $this->modulePath('ProvConfig/app/Providers/ProvConfigServiceProvider.php');
        $this->app->register(\Modules\ProvConfig\Providers\ProvConfigServiceProvider::class);

        $this->assertSame('ProvConfig', config('prov-config.name'));
        $this->assertSame('secret', config('prov-config.services.api_key'));
    }

    public function test_commands_in_module_are_registered_automatically(): void
    {
        Artisan::call('module:make', ['name' => 'ProvCmd']);
        Artisan::call('module:make-command', ['module' => 'ProvCmd', 'name' => 'DoIt']);

        require_once $this->modulePath('ProvCmd/app/Providers/ProvCmdServiceProvider.php');
        require_once $this->modulePath('ProvCmd/app/Console/Commands/DoIt.php');

        $this->app->register(\Modules\ProvCmd\Providers\ProvCmdServiceProvider::class);

        // build a fresh console so that the Artisan::starting callbacks run
        $console = new ConsoleApplication($this->app, $this->app['events'], $this->app->version());

        $this->assertTrue($console->has('prov-cmd:do-it'));
    }

    public function test_module_without_commands_folder_boots_fine(): void
    {
        Artisan::call('module:make', ['name' => 'ProvPlain']);

        require_once $this->modulePath('ProvPlain/app/Providers/ProvPlainServiceProvider.php');
        $this->app->register(\Modules\ProvPlain\Providers\ProvPlainServiceProvider::class);

        $this->assertSame('ProvPlain', config('prov-plain.name'));
    }

    public function test_publish_tags_for_config_views_and_lang_are_registered(): void
    {
        Artisan::call('module:make', ['name' => 'ProvTags']);

        require_once $this->modulePath('ProvTags/app/Providers/ProvTagsServiceProvider.php');
        $this->app->register(\Modules\ProvTags\Providers\ProvTagsServiceProvider::class);

        foreach (['config', 'views', 'lang'] as $tag) {
            $this->assertNotEmpty(
                ServiceProvider::pathsToPublish(null, "prov-tags-{$tag}"),
                "tag prov-tags-{$tag} is not registered"
            );
        }
    }

    public function test_nested_module_uses_nested_alias_for_tags_and_config(): void
    {
        Artisan::call('module:make', ['name' => 'ProvNest/Inner']);

        require_once $this->modulePath('ProvNest/Inner/app/Providers/InnerServiceProvider.php');
        $this->app->register(\Modules\ProvNest\Inner\Providers\InnerServiceProvider::class);

        $this->assertSame('Inner', config('prov-nest-inner.name'));
        $this->assertNotEmpty(ServiceProvider::pathsToPublish(null, 'prov-nest-inner-lang'));
    }

    public function test_repository_interfaces_are_bound_automatically(): void
    {
        Artisan::call('module:make', ['name' => 'ProvRepo', '--repository' => true]);
        Artisan::call('module:make-repository', ['module' => 'ProvRepo', 'name' => 'Admin/Report', '--model' => 'ProvRepo']);

        $app = $this->modulePath('ProvRepo/app');
        foreach ([
            'Providers/ProvRepoServiceProvider.php',
            'Models/ProvRepo.php',
            'Repositories/Contracts/ProvRepoRepositoryInterface.php',
            'Repositories/ProvRepoRepository.php',
            'Repositories/Contracts/Admin/ReportRepositoryInterface.php',
            'Repositories/Admin/ReportRepository.php',
        ] as $file) {
            require_once "{$app}/{$file}";
        }

        $this->app->register(\Modules\ProvRepo\Providers\ProvRepoServiceProvider::class);

        $flat = $this->app->make(\Modules\ProvRepo\Repositories\Contracts\ProvRepoRepositoryInterface::class);
        $nested = $this->app->make(\Modules\ProvRepo\Repositories\Contracts\Admin\ReportRepositoryInterface::class);

        $this->assertInstanceOf(\Modules\ProvRepo\Repositories\ProvRepoRepository::class, $flat);
        $this->assertInstanceOf(\Modules\ProvRepo\Repositories\Admin\ReportRepository::class, $nested);
    }

    public function test_repository_interface_without_implementation_is_not_bound(): void
    {
        Artisan::call('module:make', ['name' => 'ProvLone', '--repository' => true]);
        unlink($this->modulePath('ProvLone/app/Repositories/ProvLoneRepository.php'));

        require_once $this->modulePath('ProvLone/app/Providers/ProvLoneServiceProvider.php');
        require_once $this->modulePath('ProvLone/app/Repositories/Contracts/ProvLoneRepositoryInterface.php');

        $this->app->register(\Modules\ProvLone\Providers\ProvLoneServiceProvider::class);

        $this->assertFalse($this->app->bound(\Modules\ProvLone\Repositories\Contracts\ProvLoneRepositoryInterface::class));
    }
}
