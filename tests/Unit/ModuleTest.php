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
        $module = new Module('TaskManager/Task', '/app/Modules/TaskManager/Task');

        $this->assertSame(['TaskManager', 'Task'], $module->segments());
        $this->assertSame('Task', $module->shortName());
        $this->assertSame('TaskManager\\Task', $module->namespacePath());
        $this->assertSame('task-manager-task', $module->alias());
        $this->assertSame('task-manager/task', $module->routePrefix());
        $this->assertSame('task-manager.task', $module->routeName());
        $this->assertSame(
            'Modules\\TaskManager\\Task\\Providers\\TaskServiceProvider',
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
