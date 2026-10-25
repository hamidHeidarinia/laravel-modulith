<?php

namespace Modular\Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Modular\Tests\Support\TestableModuleMakeCommand;
use Modular\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class ModuleMakeCommandTest extends TestCase
{
    private const PLACEHOLDER_PATTERN =
        '/\{\{(ModuleName|ModuleNamespace|ModuleNamespaceJson|module-name|module-route|module-route-name)\}\}/';

    public function test_it_creates_the_full_module_skeleton(): void
    {
        $exit = Artisan::call('module:make', ['name' => 'Blog']);

        $this->assertSame(0, $exit);

        foreach ([
            'module.json',
            'composer.json',
            'README.md',
            'app/Http/Controllers/BlogController.php',
            'app/Models/Blog.php',
            'app/Providers/BlogServiceProvider.php',
            'config/config.php',
            'database/factories/BlogFactory.php',
            'database/seeders/BlogDatabaseSeeder.php',
            'resources/views/index.blade.php',
            'resources/lang/en/messages.php',
            'routes/web.php',
            'routes/api.php',
            'tests/Feature/BlogTest.php',
        ] as $file) {
            $this->assertFileExists($this->modulePath("Blog/{$file}"), "File {$file} was not created");
        }

        $this->assertDirectoryExists($this->modulePath('Blog/database/migrations'));
        $this->assertFileDoesNotExist($this->modulePath('Blog/app/Providers/ModuleServiceProvider.php'));
    }

    public function test_no_placeholders_are_left_in_file_names_or_contents(): void
    {
        Artisan::call('module:make', ['name' => 'TaskManager/Hamid']);

        $base = $this->modulePath('TaskManager/Hamid');
        $checked = 0;

        foreach ($this->app['files']->allFiles($base) as $file) {
            $path = $file->getPathname();

            $this->assertDoesNotMatchRegularExpression(self::PLACEHOLDER_PATTERN, $path);
            $this->assertDoesNotMatchRegularExpression(
                self::PLACEHOLDER_PATTERN,
                file_get_contents($path),
                "Placeholder left behind in {$path}"
            );
            $checked++;
        }

        $this->assertGreaterThan(10, $checked);
    }

    public function test_generated_php_files_are_syntactically_valid(): void
    {
        Artisan::call('module:make', ['name' => 'TaskManager/Hamid']);

        foreach ($this->app['files']->allFiles($this->modulePath('TaskManager/Hamid')) as $file) {
            $path = $file->getPathname();

            if (! str_ends_with($path, '.php') || str_ends_with($path, '.blade.php')) {
                continue;
            }

            // On a syntax error, a ParseError is thrown and the test fails
            token_get_all(file_get_contents($path), TOKEN_PARSE);
            $this->addToAssertionCount(1);
        }
    }

    public function test_nested_module_gets_correct_namespaces_routes_and_alias(): void
    {
        Artisan::call('module:make', ['name' => 'TaskManager/Hamid']);

        $base = $this->modulePath('TaskManager/Hamid');

        $this->assertFileExists("{$base}/app/Providers/HamidServiceProvider.php");

        $provider = file_get_contents("{$base}/app/Providers/HamidServiceProvider.php");
        $this->assertStringContainsString('namespace Modules\\TaskManager\\Hamid\\Providers;', $provider);
        $this->assertStringContainsString('class HamidServiceProvider', $provider);
        $this->assertStringContainsString("'task-manager-hamid'", $provider);

        $routes = file_get_contents("{$base}/routes/web.php");
        $this->assertStringContainsString("prefix('task-manager/hamid')", $routes);
        $this->assertStringContainsString("->name('task-manager.hamid.index')", $routes);
        $this->assertStringContainsString('use Modules\\TaskManager\\Hamid\\Http\\Controllers\\HamidController;', $routes);

        $this->assertStringContainsString(
            "prefix('api/task-manager/hamid')",
            file_get_contents("{$base}/routes/api.php")
        );

        $this->assertStringContainsString(
            "view('task-manager-hamid::index')",
            file_get_contents("{$base}/app/Http/Controllers/HamidController.php")
        );

        $this->assertStringContainsString(
            "config('task-manager-hamid.name')",
            file_get_contents("{$base}/resources/views/index.blade.php")
        );

        $test = file_get_contents("{$base}/tests/Feature/HamidTest.php");
        $this->assertStringContainsString('namespace Modules\\TaskManager\\Hamid\\Tests\\Feature;', $test);
        $this->assertStringContainsString("get('/task-manager/hamid')", $test);
    }

    public function test_module_composer_json_is_valid_json_with_nested_namespace(): void
    {
        Artisan::call('module:make', ['name' => 'TaskManager/Hamid']);

        $json = json_decode(file_get_contents($this->modulePath('TaskManager/Hamid/composer.json')), true);

        $this->assertNotNull($json, 'The module composer.json is not valid JSON');
        $this->assertSame('modules/task-manager-hamid', $json['name']);
        $this->assertSame('app/', $json['autoload']['psr-4']['Modules\\TaskManager\\Hamid\\']);
    }

    public function test_module_json_contains_name_and_alias(): void
    {
        Artisan::call('module:make', ['name' => 'TaskManager/Hamid']);

        $meta = json_decode(file_get_contents($this->modulePath('TaskManager/Hamid/module.json')), true);

        $this->assertSame('Hamid', $meta['name']);
        $this->assertSame('task-manager-hamid', $meta['alias']);
    }

    public function test_it_registers_psr4_mappings_in_root_composer_json(): void
    {
        Artisan::call('module:make', ['name' => 'Blog']);

        $psr4 = $this->rootComposerJson()['autoload']['psr-4'];

        $this->assertSame('Modules/Blog/app/', $psr4['Modules\\Blog\\']);
        $this->assertSame('Modules/Blog/database/factories/', $psr4['Modules\\Blog\\Database\\Factories\\']);
        $this->assertSame('Modules/Blog/database/seeders/', $psr4['Modules\\Blog\\Database\\Seeders\\']);
        // Previous mappings remain untouched
        $this->assertSame('app/', $psr4['App\\']);
    }

    public function test_it_registers_psr4_mappings_for_nested_module(): void
    {
        Artisan::call('module:make', ['name' => 'TaskManager/Hamid']);

        $psr4 = $this->rootComposerJson()['autoload']['psr-4'];

        $this->assertSame('Modules/TaskManager/Hamid/app/', $psr4['Modules\\TaskManager\\Hamid\\']);
        $this->assertArrayHasKey('Modules\\TaskManager\\Hamid\\Database\\Factories\\', $psr4);
        $this->assertArrayHasKey('Modules\\TaskManager\\Hamid\\Database\\Seeders\\', $psr4);
    }

    public function test_it_runs_composer_dump_autoload_once(): void
    {
        Artisan::call('module:make', ['name' => 'Blog']);

        $this->assertSame(1, TestableModuleMakeCommand::$dumpAutoloadCalls);
    }

    public function test_created_module_is_discoverable_after_rescan(): void
    {
        Artisan::call('module:make', ['name' => 'TaskManager/Hamid']);

        $this->manager()->scan();

        $this->assertTrue($this->manager()->has('TaskManager/Hamid'));
        $this->assertTrue($this->manager()->find('TaskManager/Hamid')->enabled);
    }

    public function test_input_name_is_normalized_to_studly_case(): void
    {
        Artisan::call('module:make', ['name' => 'task-manager/blog_post']);

        $this->assertDirectoryExists($this->modulePath('TaskManager/BlogPost'));
        $this->assertFileExists($this->modulePath('TaskManager/BlogPost/app/Providers/BlogPostServiceProvider.php'));
    }

    public function test_backslash_separator_is_accepted(): void
    {
        Artisan::call('module:make', ['name' => 'Shop\\Orders']);

        $this->assertDirectoryExists($this->modulePath('Shop/Orders'));
    }

    public function test_trailing_slash_is_ignored(): void
    {
        $exit = Artisan::call('module:make', ['name' => 'Blog/']);

        $this->assertSame(0, $exit);
        $this->assertDirectoryExists($this->modulePath('Blog'));
    }

    #[DataProvider('invalidNames')]
    public function test_invalid_names_are_rejected_without_touching_the_filesystem(string $name): void
    {
        $composerBefore = file_get_contents($this->workspace . '/composer.json');

        $exit = Artisan::call('module:make', ['name' => $name]);

        $this->assertSame(1, $exit);
        $this->assertSame([], glob($this->modulePath('*')));
        $this->assertSame($composerBefore, file_get_contents($this->workspace . '/composer.json'));
        $this->assertSame(0, TestableModuleMakeCommand::$dumpAutoloadCalls);
    }

    public static function invalidNames(): array
    {
        return [
            'only slash' => ['/'],
            'starts with digit' => ['1Blog'],
            'contains space' => ['Bl og'],
            'special character' => ['Blog!'],
            'invalid nested part' => ['Shop/Or ders'],
            'starts with dash' => ['-blog'],
            'starts with underscore in nested part' => ['Shop/_orders'],
        ];
    }

    public function test_empty_name_shows_clear_error(): void
    {
        $exit = Artisan::call('module:make', ['name' => '/']);

        $this->assertSame(1, $exit);
        $this->assertStringContainsString('The module name cannot be empty', Artisan::output());
    }

    public function test_invalid_name_error_mentions_the_bad_segment(): void
    {
        Artisan::call('module:make', ['name' => 'Shop/Or ders']);

        $this->assertStringContainsString('Or ders', Artisan::output());
    }

    public function test_it_refuses_to_overwrite_existing_module_without_force(): void
    {
        Artisan::call('module:make', ['name' => 'Blog']);
        file_put_contents($this->modulePath('Blog/custom.txt'), 'keep me');

        $exit = Artisan::call('module:make', ['name' => 'Blog']);

        $this->assertSame(1, $exit);
        $this->assertStringContainsString('already exists', Artisan::output());
        $this->assertFileExists($this->modulePath('Blog/custom.txt'));
    }

    public function test_force_overwrites_existing_module(): void
    {
        Artisan::call('module:make', ['name' => 'Blog']);
        file_put_contents($this->modulePath('Blog/module.json'), 'garbage');

        $exit = Artisan::call('module:make', ['name' => 'Blog', '--force' => true]);

        $this->assertSame(0, $exit);
        $this->assertNotNull(json_decode(file_get_contents($this->modulePath('Blog/module.json')), true));
    }

    public function test_without_flags_no_repository_is_created(): void
    {
        Artisan::call('module:make', ['name' => 'Order']);

        $this->assertDirectoryDoesNotExist($this->modulePath('Order/app/Repositories'));
    }

    public function test_repository_flag_creates_interface_and_repository(): void
    {
        $exit = Artisan::call('module:make', ['name' => 'Order', '--repository' => true]);

        $this->assertSame(0, $exit, Artisan::output());
        $this->assertFileExists($this->modulePath('Order/app/Repositories/Contracts/OrderRepositoryInterface.php'));
        $this->assertFileExists($this->modulePath('Order/app/Repositories/OrderRepository.php'));

        // The base structure is also created as before
        $this->assertFileExists($this->modulePath('Order/app/Models/Order.php'));
        $this->assertFileExists($this->modulePath('Order/app/Http/Controllers/OrderController.php'));
        $this->assertFileExists($this->modulePath('Order/app/Providers/OrderServiceProvider.php'));
    }

    public function test_flags_work_for_nested_modules(): void
    {
        Artisan::call('module:make', ['name' => 'TaskManager/Hamid', '--repository' => true]);

        $base = $this->modulePath('TaskManager/Hamid/app');

        $this->assertStringContainsString(
            'namespace Modules\\TaskManager\\Hamid\\Repositories\\Contracts;',
            file_get_contents("{$base}/Repositories/Contracts/HamidRepositoryInterface.php")
        );
    }

    public function test_flags_still_run_composer_dump_autoload_only_once(): void
    {
        Artisan::call('module:make', ['name' => 'Order', '--repository' => true]);

        $this->assertSame(1, TestableModuleMakeCommand::$dumpAutoloadCalls);
    }

    public function test_flags_with_force_regenerate_existing_files(): void
    {
        Artisan::call('module:make', ['name' => 'Order', '--repository' => true]);
        file_put_contents($this->modulePath('Order/app/Repositories/OrderRepository.php'), 'garbage');

        $exit = Artisan::call('module:make', ['name' => 'Order', '--repository' => true, '--force' => true]);

        $this->assertSame(0, $exit, Artisan::output());
        $this->assertStringContainsString('class OrderRepository', file_get_contents($this->modulePath('Order/app/Repositories/OrderRepository.php')));
    }

    public function test_flags_do_not_run_when_module_creation_is_rejected(): void
    {
        Artisan::call('module:make', ['name' => 'Order']);

        $exit = Artisan::call('module:make', ['name' => 'Order', '--repository' => true]);

        $this->assertSame(1, $exit);
        $this->assertDirectoryDoesNotExist($this->modulePath('Order/app/Repositories'));
    }
}