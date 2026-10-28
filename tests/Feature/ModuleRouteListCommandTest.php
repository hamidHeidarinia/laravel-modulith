<?php

namespace Modulith\Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use Modulith\Tests\TestCase;

class ModuleRouteListCommandTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->createBareModule('Shop');
        $this->createBareModule('Shop/Orders');
        $this->createBareModule('Blog');

        Route::get('/shop', fn () => 'shop')->name('shop.index');
        Route::get('/shop/orders', fn () => 'orders')->name('shop.orders.index');
        Route::post('/blog/posts', fn () => 'blog')->name('blog.posts.store');
        Route::get('/unrelated', fn () => 'x')->name('unrelated.index');
    }

    public function test_lists_only_routes_of_the_given_module(): void
    {
        $exit = Artisan::call('module:route-list', ['module' => 'Blog']);
        $output = Artisan::output();

        $this->assertSame(0, $exit);
        $this->assertStringContainsString('blog.posts.store', $output);
        $this->assertStringContainsString('/blog/posts', $output);
        $this->assertStringNotContainsString('shop.index', $output);
        $this->assertStringNotContainsString('unrelated.index', $output);
    }

    public function test_parent_module_does_not_claim_nested_module_routes(): void
    {
        Artisan::call('module:route-list', ['module' => 'Shop']);
        $output = Artisan::output();

        $this->assertStringContainsString('shop.index', $output);
        $this->assertStringNotContainsString('shop.orders.index', $output);

        Artisan::call('module:route-list', ['module' => 'Shop/Orders']);

        $this->assertStringContainsString('shop.orders.index', Artisan::output());
    }

    public function test_without_argument_lists_all_enabled_modules(): void
    {
        $this->manager()->disable('Blog');

        Artisan::call('module:route-list');
        $output = Artisan::output();

        $this->assertStringContainsString('shop.index', $output);
        $this->assertStringContainsString('shop.orders.index', $output);
        $this->assertStringNotContainsString('blog.posts.store', $output);
        $this->assertStringNotContainsString('unrelated.index', $output);
    }

    public function test_warns_when_module_has_no_routes(): void
    {
        $this->createBareModule('Quiet');

        $exit = Artisan::call('module:route-list', ['module' => 'Quiet']);

        $this->assertSame(0, $exit);
        $this->assertStringContainsString('No routes were found', Artisan::output());
    }

    public function test_unknown_module_fails(): void
    {
        $this->assertSame(1, Artisan::call('module:route-list', ['module' => 'Ghost']));
    }
}
