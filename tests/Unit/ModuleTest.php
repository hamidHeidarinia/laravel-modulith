<?php

namespace Modulith\Tests\Unit;

use Modulith\Modules\Module;
use PHPUnit\Framework\TestCase;

class ModuleTest extends TestCase
{
    public function test_single_level_module(): void
    {
        $module = new Module('Blog', '/app/Modules/Blog');

        $this->assertSame(['Blog'], $module->segments());
        $this->assertSame('Blog', $module->shortName());
        $this->assertSame('Blog', $module->namespacePath());
        $this->assertSame('blog', $module->alias());
        $this->assertSame('blog', $module->routePrefix());
        $this->assertSame('blog', $module->routeName());
        $this->assertSame('Modules\\Blog\\Providers\\BlogServiceProvider', $module->serviceProviderClass());
    }

    public function test_nested_module(): void
    {
        $module = new Module('TaskManager/Hamid', '/app/Modules/TaskManager/Hamid');

        $this->assertSame(['TaskManager', 'Hamid'], $module->segments());
        $this->assertSame('Hamid', $module->shortName());
        $this->assertSame('TaskManager\\Hamid', $module->namespacePath());
        $this->assertSame('task-manager-hamid', $module->alias());
        $this->assertSame('task-manager/hamid', $module->routePrefix());
        $this->assertSame('task-manager.hamid', $module->routeName());
        $this->assertSame(
            'Modules\\TaskManager\\Hamid\\Providers\\HamidServiceProvider',
            $module->serviceProviderClass()
        );
    }

    public function test_deeply_nested_module(): void
    {
        $module = new Module('Shop/Orders/Refunds', '/x');

        $this->assertSame('Shop\\Orders\\Refunds', $module->namespacePath());
        $this->assertSame('shop/orders/refunds', $module->routePrefix());
        $this->assertSame('Refunds', $module->shortName());
    }

    public function test_segments_are_converted_to_studly_case(): void
    {
        $module = new Module('task-manager/blog_post', '/x');

        $this->assertSame(['TaskManager', 'BlogPost'], $module->segments());
        $this->assertSame('task-manager-blog-post', $module->alias());
    }

    public function test_leading_trailing_and_duplicate_slashes_are_ignored(): void
    {
        $module = new Module('/Shop//Orders/', '/x');

        $this->assertSame(['Shop', 'Orders'], $module->segments());
        $this->assertSame('Shop\\Orders', $module->namespacePath());
    }

    public function test_json_path_and_to_array(): void
    {
        $module = new Module('Blog', '/app/Modules/Blog', false);

        $this->assertSame('/app/Modules/Blog/module.json', $module->jsonPath());
        $this->assertSame(
            ['name' => 'Blog', 'path' => '/app/Modules/Blog', 'enabled' => false],
            $module->toArray()
        );
    }

    public function test_module_is_enabled_by_default(): void
    {
        $this->assertTrue((new Module('Blog', '/x'))->enabled);
    }
}
