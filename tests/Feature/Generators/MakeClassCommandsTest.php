<?php

namespace Modulith\Tests\Feature\Generators;

use Illuminate\Support\Facades\Artisan;
use Modulith\Generators\GeneratorDefinition;
use Modulith\Generators\GeneratorRegistry;
use Modulith\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class MakeClassCommandsTest extends TestCase
{
    private const PLACEHOLDER = '/\{\{ ?[A-Za-z]+ ?\}\}/';

    public static function definitions(): array
    {
        $cases = [];

        foreach (GeneratorRegistry::definitions() as $definition) {
            $cases[$definition->name] = [$definition];
        }

        return $cases;
    }

    #[DataProvider('definitions')]
    public function test_every_generator_creates_a_valid_file(GeneratorDefinition $g): void
    {
        $this->createBareModule('Blog');

        $exit = Artisan::call($g->commandName(), ['module' => 'Blog', 'name' => 'Sample']);

        $this->assertSame(0, $exit, Artisan::output());

        $class = 'Sample' . $g->suffix;
        $file = $this->modulePath("Blog/{$g->dir}/{$class}.php");
        $this->assertFileExists($file);

        $code = file_get_contents($file);
        $this->assertDoesNotMatchRegularExpression(self::PLACEHOLDER, $code);

        $expectedNamespace = 'Modules\\Blog' . ($g->namespace !== '' ? '\\' . $g->namespace : '');
        $this->assertStringContainsString("namespace {$expectedNamespace};", $code);
        $this->assertMatchesRegularExpression('/\b(class|interface|trait|enum) ' . $class . '\b/', $code);

        token_get_all($code, TOKEN_PARSE);   // syntax error => ParseError
        $this->addToAssertionCount(1);
    }

    #[DataProvider('definitions')]
    public function test_every_generator_refuses_to_overwrite_without_force(GeneratorDefinition $g): void
    {
        $this->createBareModule('Blog');

        Artisan::call($g->commandName(), ['module' => 'Blog', 'name' => 'Sample']);

        $this->assertSame(1, Artisan::call($g->commandName(), ['module' => 'Blog', 'name' => 'Sample']));
        $this->assertStringContainsString('already exists', Artisan::output());
        $this->assertSame(0, Artisan::call($g->commandName(), ['module' => 'Blog', 'name' => 'Sample', '--force' => true]));
    }

    public function test_unknown_module_fails(): void
    {
        $exit = Artisan::call('module:make-controller', ['module' => 'Ghost', 'name' => 'Post']);
        $output = Artisan::output();   // fetch() clears the buffer, so read it only once

        $this->assertSame(1, $exit);
        $this->assertStringContainsString('Ghost', $output);
        $this->assertStringContainsString('was not found', $output);
    }

    public function test_module_name_is_resolved_loosely(): void
    {
        $this->createBareModule('TaskManager/Hamid');

        $exit = Artisan::call('module:make-controller', ['module' => 'task-manager/hamid', 'name' => 'Post']);

        $this->assertSame(0, $exit);
        $this->assertFileExists($this->modulePath('TaskManager/Hamid/app/Http/Controllers/PostController.php'));
    }

    public function test_nested_module_namespace(): void
    {
        $this->createBareModule('TaskManager/Hamid');

        Artisan::call('module:make-event', ['module' => 'TaskManager/Hamid', 'name' => 'Done']);

        $code = file_get_contents($this->modulePath('TaskManager/Hamid/app/Events/Done.php'));
        $this->assertStringContainsString('namespace Modules\\TaskManager\\Hamid\\Events;', $code);
    }

    public function test_sub_directories_in_name_become_namespace_and_folders(): void
    {
        $this->createBareModule('Blog');

        Artisan::call('module:make-controller', ['module' => 'Blog', 'name' => 'Admin/Reports/Post']);

        $file = $this->modulePath('Blog/app/Http/Controllers/Admin/Reports/PostController.php');
        $this->assertFileExists($file);
        $this->assertStringContainsString(
            'namespace Modules\\Blog\\Http\\Controllers\\Admin\\Reports;',
            file_get_contents($file)
        );
    }

    public function test_suffix_is_not_duplicated(): void
    {
        $this->createBareModule('Blog');

        Artisan::call('module:make-controller', ['module' => 'Blog', 'name' => 'PostController']);

        $this->assertFileExists($this->modulePath('Blog/app/Http/Controllers/PostController.php'));
        $this->assertFileDoesNotExist($this->modulePath('Blog/app/Http/Controllers/PostControllerController.php'));
    }

    public function test_invalid_names_are_rejected(): void
    {
        $this->createBareModule('Blog');

        foreach (['1Post', 'Po st', 'Post!', '/'] as $name) {
            $this->assertSame(1, Artisan::call('module:make-class', ['module' => 'Blog', 'name' => $name]), $name);
        }

        $this->assertDirectoryDoesNotExist($this->modulePath('Blog/app'));
    }

    public function test_controller_variants(): void
    {
        $this->createBareModule('Blog');

        Artisan::call('module:make-controller', ['module' => 'Blog', 'name' => 'Plain']);
        Artisan::call('module:make-controller', ['module' => 'Blog', 'name' => 'Api', '--api' => true]);
        Artisan::call('module:make-controller', ['module' => 'Blog', 'name' => 'Single', '--invokable' => true]);
        Artisan::call('module:make-controller', ['module' => 'Blog', 'name' => 'Full', '--resource' => true]);

        $dir = $this->modulePath('Blog/app/Http/Controllers');

        $plain = file_get_contents("{$dir}/PlainController.php");
        $this->assertStringNotContainsString('function index', $plain);

        $api = file_get_contents("{$dir}/ApiController.php");
        $this->assertStringContainsString('function index', $api);
        $this->assertStringNotContainsString('function create', $api);

        $this->assertStringContainsString('function __invoke', file_get_contents("{$dir}/SingleController.php"));

        $full = file_get_contents("{$dir}/FullController.php");
        $this->assertStringContainsString('function create', $full);
        $this->assertStringContainsString('function edit', $full);
    }

    public function test_test_generator_feature_and_unit(): void
    {
        $this->createBareModule('Blog');

        Artisan::call('module:make-test', ['module' => 'Blog', 'name' => 'Post']);
        Artisan::call('module:make-test', ['module' => 'Blog', 'name' => 'Slug', '--unit' => true]);

        $feature = file_get_contents($this->modulePath('Blog/tests/Feature/PostTest.php'));
        $this->assertStringContainsString('namespace Modules\\Blog\\Tests\\Feature;', $feature);
        $this->assertStringContainsString('use Tests\\TestCase;', $feature);

        $unit = file_get_contents($this->modulePath('Blog/tests/Unit/SlugTest.php'));
        $this->assertStringContainsString('namespace Modules\\Blog\\Tests\\Unit;', $unit);
        $this->assertStringContainsString('use PHPUnit\\Framework\\TestCase;', $unit);
    }

    public function test_factory_observer_and_policy_derive_model_from_name(): void
    {
        $this->createBareModule('Blog');

        Artisan::call('module:make-factory', ['module' => 'Blog', 'name' => 'Post']);
        Artisan::call('module:make-observer', ['module' => 'Blog', 'name' => 'Post']);
        Artisan::call('module:make-policy', ['module' => 'Blog', 'name' => 'Post', '--model' => 'Article']);

        $factory = file_get_contents($this->modulePath('Blog/database/factories/PostFactory.php'));
        $this->assertStringContainsString('use Modules\\Blog\\Models\\Post;', $factory);
        $this->assertStringContainsString('protected $model = Post::class;', $factory);

        $observer = file_get_contents($this->modulePath('Blog/app/Observers/PostObserver.php'));
        $this->assertStringContainsString('use Modules\\Blog\\Models\\Post;', $observer);
        $this->assertStringContainsString('$post', $observer);

        $policy = file_get_contents($this->modulePath('Blog/app/Policies/PostPolicy.php'));
        $this->assertStringContainsString('use Modules\\Blog\\Models\\Article;', $policy);
        $this->assertStringContainsString('function view(Authenticatable $user, Article $article)', $policy);
    }

    public function test_command_generator_default_and_custom_signature(): void
    {
        $this->createBareModule('TaskManager/Hamid');

        Artisan::call('module:make-command', ['module' => 'TaskManager/Hamid', 'name' => 'SendEmails']);
        Artisan::call('module:make-command', ['module' => 'TaskManager/Hamid', 'name' => 'Other', '--command' => 'tasks:other']);

        $dir = $this->modulePath('TaskManager/Hamid/app/Console/Commands');

        $this->assertStringContainsString(
            "'task-manager-hamid:send-emails'",
            file_get_contents("{$dir}/SendEmails.php")
        );
        $this->assertStringContainsString("'tasks:other'", file_get_contents("{$dir}/Other.php"));
    }

    public function test_component_creates_class_and_view(): void
    {
        $this->createBareModule('Blog');

        Artisan::call('module:make-component', ['module' => 'Blog', 'name' => 'Admin/AlertBox']);

        $class = file_get_contents($this->modulePath('Blog/app/View/Components/Admin/AlertBox.php'));
        $this->assertStringContainsString("view('blog::components.admin.alert-box')", $class);
        $this->assertFileExists($this->modulePath('Blog/resources/views/components/admin/alert-box.blade.php'));
    }

    public function test_mail_creates_class_and_view(): void
    {
        $this->createBareModule('Blog');

        Artisan::call('module:make-mail', ['module' => 'Blog', 'name' => 'WelcomeMail']);

        $this->assertStringContainsString(
            "view: 'blog::mail.welcome-mail'",
            file_get_contents($this->modulePath('Blog/app/Mail/WelcomeMail.php'))
        );
        $this->assertFileExists($this->modulePath('Blog/resources/views/mail/welcome-mail.blade.php'));
    }

    public function test_provider_gets_service_provider_suffix(): void
    {
        $this->createBareModule('Blog');

        Artisan::call('module:make-provider', ['module' => 'Blog', 'name' => 'Event']);

        $this->assertFileExists($this->modulePath('Blog/app/Providers/EventServiceProvider.php'));
    }

    public function test_custom_published_stub_overrides_package_stub(): void
    {
        $this->createBareModule('Blog');

        $dir = $this->workspace . '/stubs/modulith/generators';
        mkdir($dir, 0777, true);
        file_put_contents("{$dir}/trait.stub", "<?php\n// custom {{ class }}\n");

        Artisan::call('module:make-trait', ['module' => 'Blog', 'name' => 'Sluggable']);

        $this->assertStringContainsString(
            '// custom Sluggable',
            file_get_contents($this->modulePath('Blog/app/Traits/Sluggable.php'))
        );
    }
}
