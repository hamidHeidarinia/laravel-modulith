<?php

namespace Modulith\Tests\Feature\Generators;

use Illuminate\Support\Facades\Artisan;
use Modulith\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class MakeViewAndConfigCommandsTest extends TestCase
{
    public function test_view_with_dot_notation_creates_nested_folders(): void
    {
        $this->createBareModule('Blog');

        $exit = Artisan::call('module:make-view', ['module' => 'Blog', 'name' => 'posts.index']);

        $this->assertSame(0, $exit);
        $this->assertFileExists($this->modulePath('Blog/resources/views/posts/index.blade.php'));
        $this->assertStringContainsString('blog::posts.index', Artisan::output());
    }

    public function test_view_accepts_slash_and_refuses_overwrite(): void
    {
        $this->createBareModule('Blog');

        Artisan::call('module:make-view', ['module' => 'Blog', 'name' => 'admin/dashboard']);
        $this->assertFileExists($this->modulePath('Blog/resources/views/admin/dashboard.blade.php'));

        $this->assertSame(1, Artisan::call('module:make-view', ['module' => 'Blog', 'name' => 'admin.dashboard']));
        $this->assertSame(0, Artisan::call('module:make-view', ['module' => 'Blog', 'name' => 'admin.dashboard', '--force' => true]));
    }

    #[DataProvider('badViewNames')]
    public function test_invalid_view_names(string $name): void
    {
        $this->createBareModule('Blog');

        $this->assertSame(1, Artisan::call('module:make-view', ['module' => 'Blog', 'name' => $name]));
    }

    public static function badViewNames(): array
    {
        return [['bad name'], ['..'], ['a..b'], ['.index'], ['index.']];
    }

    public function test_config_file_is_created_and_key_is_reported(): void
    {
        $this->createBareModule('TaskManager/Hamid');

        $exit = Artisan::call('module:make-config', ['module' => 'TaskManager/Hamid', 'name' => 'services']);

        $this->assertSame(0, $exit);
        $this->assertFileExists($this->modulePath('TaskManager/Hamid/config/services.php'));
        $this->assertStringContainsString("config('task-manager-hamid.services')", Artisan::output());
        $this->assertSame(1, Artisan::call('module:make-config', ['module' => 'TaskManager/Hamid', 'name' => 'services']));
    }

    public function test_config_invalid_name(): void
    {
        $this->createBareModule('Blog');

        $this->assertSame(1, Artisan::call('module:make-config', ['module' => 'Blog', 'name' => 'bad/name']));
    }
}
