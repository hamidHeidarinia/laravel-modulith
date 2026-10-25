<?php

namespace Modular\Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Modular\Tests\TestCase;

class EnableDisableCommandTest extends TestCase
{
    public function test_disable_command_disables_an_existing_module(): void
    {
        $this->createBareModule('Blog');

        $exit = Artisan::call('module:disable', ['name' => 'Blog']);

        $this->assertSame(0, $exit);
        $this->assertStringContainsString('was disabled', Artisan::output());
        $this->assertFalse($this->manager()->find('Blog')->enabled);
        $this->assertSame(['Blog'], json_decode(file_get_contents($this->statusFile()), true));
    }

    public function test_disable_command_fails_for_unknown_module(): void
    {
        $exit = Artisan::call('module:disable', ['name' => 'Ghost']);

        $this->assertSame(1, $exit);
        $this->assertStringContainsString('Ghost', Artisan::output());
        $this->assertStringContainsString('was not found', Artisan::output());
        $this->assertFileDoesNotExist($this->statusFile());
    }

    public function test_enable_command_enables_a_disabled_module(): void
    {
        $this->createBareModule('Blog');
        $this->manager()->disable('Blog');

        $exit = Artisan::call('module:enable', ['name' => 'Blog']);

        $this->assertSame(0, $exit);
        $this->assertStringContainsString('was enabled', Artisan::output());
        $this->assertTrue($this->manager()->find('Blog')->enabled);
        $this->assertSame([], json_decode(file_get_contents($this->statusFile()), true));
    }

    public function test_enable_command_fails_for_unknown_module(): void
    {
        $exit = Artisan::call('module:enable', ['name' => 'Ghost']);

        $this->assertSame(1, $exit);
        $this->assertStringContainsString('was not found', Artisan::output());
    }

    public function test_nested_module_can_be_disabled_and_enabled_via_commands(): void
    {
        $this->createBareModule('ArticleManagement/Category');

        $this->assertSame(0, Artisan::call('module:disable', ['name' => 'ArticleManagement/Category']));
        $this->assertFalse($this->manager()->find('ArticleManagement/Category')->enabled);

        $this->assertSame(0, Artisan::call('module:enable', ['name' => 'ArticleManagement/Category']));
        $this->assertTrue($this->manager()->find('ArticleManagement/Category')->enabled);
    }

    public function test_disabling_one_module_does_not_affect_others(): void
    {
        $this->createBareModule('Blog');
        $this->createBareModule('Shop');

        Artisan::call('module:disable', ['name' => 'Blog']);

        $this->assertTrue($this->manager()->find('Shop')->enabled);
    }
}
