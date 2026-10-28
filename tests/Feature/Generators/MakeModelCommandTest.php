<?php

namespace Modulith\Tests\Feature\Generators;

use Illuminate\Support\Facades\Artisan;
use Modulith\Tests\TestCase;

class MakeModelCommandTest extends TestCase
{
    public function test_plain_model(): void
    {
        $this->createBareModule('Blog');

        $this->assertSame(0, Artisan::call('module:make-model', ['module' => 'Blog', 'name' => 'Post']));

        $code = file_get_contents($this->modulePath('Blog/app/Models/Post.php'));
        $this->assertStringContainsString('namespace Modules\\Blog\\Models;', $code);
        $this->assertStringContainsString('Modules\\Blog\\Database\\Factories\\PostFactory::new()', $code);

        $this->assertFileDoesNotExist($this->modulePath('Blog/database/factories/PostFactory.php'));
        $this->assertSame([], glob($this->modulePath('Blog/database/migrations/*')) ?: []);
    }

    public function test_individual_flags(): void
    {
        $this->createBareModule('Blog');

        Artisan::call('module:make-model', ['module' => 'Blog', 'name' => 'Post', '-m' => true, '-f' => true]);

        $this->assertFileExists($this->modulePath('Blog/database/factories/PostFactory.php'));
        $this->assertCount(1, glob($this->modulePath('Blog/database/migrations/*_create_posts_table.php')));
        $this->assertFileDoesNotExist($this->modulePath('Blog/database/seeders/PostSeeder.php'));
        $this->assertFileDoesNotExist($this->modulePath('Blog/app/Http/Controllers/PostController.php'));
    }

    public function test_all_flag_creates_everything(): void
    {
        $this->createBareModule('Blog');

        $exit = Artisan::call('module:make-model', ['module' => 'Blog', 'name' => 'BlogPost', '--all' => true]);

        $this->assertSame(0, $exit, Artisan::output());
        $this->assertFileExists($this->modulePath('Blog/app/Models/BlogPost.php'));
        $this->assertFileExists($this->modulePath('Blog/database/factories/BlogPostFactory.php'));
        $this->assertFileExists($this->modulePath('Blog/database/seeders/BlogPostSeeder.php'));
        $this->assertFileExists($this->modulePath('Blog/app/Policies/BlogPostPolicy.php'));
        $this->assertCount(1, glob($this->modulePath('Blog/database/migrations/*_create_blog_posts_table.php')));

        $controller = file_get_contents($this->modulePath('Blog/app/Http/Controllers/BlogPostController.php'));
        $this->assertStringContainsString('function create', $controller);
    }

    public function test_failed_model_creation_does_not_create_related_files(): void
    {
        $this->assertSame(1, Artisan::call('module:make-model', ['module' => 'Ghost', 'name' => 'Post', '--all' => true]));
        $this->assertDirectoryDoesNotExist($this->modulePath('Ghost'));
    }
}
