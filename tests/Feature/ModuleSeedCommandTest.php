<?php

namespace Modulith\Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Modulith\Tests\TestCase;

class ModuleSeedCommandTest extends TestCase
{
    public function test_class_option_requires_module(): void
    {
        $this->assertSame(1, Artisan::call('module:seed', ['--class' => 'PostSeeder']));
    }

    public function test_unknown_module_fails(): void
    {
        $this->assertSame(1, Artisan::call('module:seed', ['module' => 'Ghost']));
    }

    public function test_explicit_module_without_seeder_class_fails(): void
    {
        $this->createBareModule('Blog');

        $exit = Artisan::call('module:seed', ['module' => 'Blog']);

        $this->assertSame(1, $exit);
        $this->assertStringContainsString('Modules\\Blog\\Database\\Seeders\\BlogDatabaseSeeder', Artisan::output());
    }

    public function test_all_modules_mode_skips_modules_without_seeder(): void
    {
        $this->createBareModule('Blog');

        $exit = Artisan::call('module:seed');

        $this->assertSame(0, $exit);
        $this->assertStringContainsString('skipped', Artisan::output());
    }

    public function test_default_seeder_of_module_is_executed(): void
    {
        Artisan::call('module:make', ['name' => 'SeedDefault']);
        require_once $this->modulePath('SeedDefault/database/seeders/SeedDefaultDatabaseSeeder.php');

        $exit = Artisan::call('module:seed', ['module' => 'SeedDefault']);

        $this->assertSame(0, $exit, Artisan::output());
    }

    public function test_custom_seeder_by_short_and_full_class_name(): void
    {
        $this->createBareModule('SeedCls');
        Artisan::call('module:make-seeder', ['module' => 'SeedCls', 'name' => 'Post']);
        require_once $this->modulePath('SeedCls/database/seeders/PostSeeder.php');

        $this->assertSame(0, Artisan::call('module:seed', ['module' => 'SeedCls', '--class' => 'PostSeeder']), Artisan::output());
        $this->assertSame(0, Artisan::call('module:seed', [
            'module' => 'SeedCls',
            '--class' => 'Modules\\SeedCls\\Database\\Seeders\\PostSeeder',
        ]), Artisan::output());
        $this->assertSame(1, Artisan::call('module:seed', ['module' => 'SeedCls', '--class' => 'NopeSeeder']));
    }
}
