<?php

namespace Modulith\Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Modulith\Tests\TestCase;

class ModulePublishCommandTest extends TestCase
{
    public function test_unknown_module_fails(): void
    {
        $this->assertSame(1, Artisan::call('module:publish', ['module' => 'Ghost']));
    }

    public function test_invalid_tag_fails(): void
    {
        $this->createBareModule('Blog');

        $exit = Artisan::call('module:publish', ['module' => 'Blog', '--tag' => ['bogus']]);

        $this->assertSame(1, $exit);
        $this->assertStringContainsString('bogus', Artisan::output());
    }

    public function test_valid_tags_are_accepted(): void
    {
        $this->createBareModule('TaskManager/Hamid');

        $this->assertSame(0, Artisan::call('module:publish', ['module' => 'TaskManager/Hamid']), Artisan::output());
        $this->assertSame(0, Artisan::call('module:publish', ['module' => 'TaskManager/Hamid', '--tag' => ['config', 'lang']]), Artisan::output());
    }
}
