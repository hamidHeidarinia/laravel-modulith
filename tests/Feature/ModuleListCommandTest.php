<?php

namespace Modular\Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Modular\Tests\TestCase;

class ModuleListCommandTest extends TestCase
{
    public function test_it_warns_when_there_are_no_modules(): void
    {
        $exit = Artisan::call('module:list');

        $this->assertSame(0, $exit);
        $this->assertStringContainsString('No modules were found', Artisan::output());
    }

    public function test_it_lists_modules_with_full_namespace(): void
    {
        $this->createBareModule('Blog');
        $this->createBareModule('ArticleManagement/Category');

        $exit = Artisan::call('module:list');
        $output = Artisan::output();

        $this->assertSame(0, $exit);
        $this->assertStringContainsString('Blog', $output);
        $this->assertStringContainsString('Modules\\Blog', $output);
        $this->assertStringContainsString('ArticleManagement/Category', $output);
        $this->assertStringContainsString('Modules\\ArticleManagement\\Category', $output);
        $this->assertStringNotContainsString('No modules were found', $output);
    }

    public function test_it_shows_enabled_and_disabled_status(): void
    {
        $this->createBareModule('Blog');
        $this->manager()->disable('Blog');

        Artisan::call('module:list');
        $output = Artisan::output();

        $this->assertStringContainsString('Disabled', $output);

        $this->manager()->enable('Blog');

        Artisan::call('module:list');
        $output = Artisan::output();

        $this->assertStringNotContainsString('Disabled', $output);
        $this->assertStringContainsString('Enabled', $output);
    }
}
