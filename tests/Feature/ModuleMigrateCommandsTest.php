<?php

namespace Modulith\Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Modulith\Tests\TestCase;

class ModuleMigrateCommandsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (! extension_loaded('pdo_sqlite')) {
            $this->markTestSkipped('pdo_sqlite is required.');
        }

        $this->createBareModule('Blog');
        $this->createBareModule('Shop');

        Artisan::call('module:make-migration', ['module' => 'Blog', 'name' => 'create_posts_table']);
        Artisan::call('module:make-migration', ['module' => 'Shop', 'name' => 'create_orders_table']);
    }

    public function test_migrate_single_module_only_runs_its_migrations(): void
    {
        $exit = Artisan::call('module:migrate', ['module' => 'Blog']);

        $this->assertSame(0, $exit, Artisan::output());
        $this->assertTrue(Schema::hasTable('posts'));
        $this->assertFalse(Schema::hasTable('orders'));
    }

    public function test_migrate_without_argument_runs_all_enabled_modules(): void
    {
        $this->manager()->disable('Shop');

        Artisan::call('module:migrate');

        $this->assertTrue(Schema::hasTable('posts'));
        $this->assertFalse(Schema::hasTable('orders'), 'A disabled module must not be migrated');

        Artisan::call('module:migrate', ['module' => 'Shop']);

        $this->assertTrue(Schema::hasTable('orders'), 'A disabled module given by name must be migrated');
    }

    public function test_migrate_all_modules_when_both_enabled(): void
    {
        Artisan::call('module:migrate');

        $this->assertTrue(Schema::hasTable('posts'));
        $this->assertTrue(Schema::hasTable('orders'));
    }

    public function test_rollback_only_affects_given_module(): void
    {
        Artisan::call('module:migrate');

        $exit = Artisan::call('module:migrate-rollback', ['module' => 'Blog']);

        $this->assertSame(0, $exit, Artisan::output());
        $this->assertFalse(Schema::hasTable('posts'));
        $this->assertTrue(Schema::hasTable('orders'));
    }

    public function test_reset_drops_all_tables_of_the_module(): void
    {
        Artisan::call('module:migrate');

        $exit = Artisan::call('module:migrate-reset', ['module' => 'Shop']);

        $this->assertSame(0, $exit, Artisan::output());
        $this->assertFalse(Schema::hasTable('orders'));
        $this->assertTrue(Schema::hasTable('posts'));
    }

    public function test_refresh_reruns_module_migrations(): void
    {
        Artisan::call('module:migrate', ['module' => 'Blog']);
        Schema::table('posts', fn ($t) => $t->string('temp')->nullable());
        $this->assertTrue(Schema::hasColumn('posts', 'temp'));

        $exit = Artisan::call('module:migrate-refresh', ['module' => 'Blog']);

        $this->assertSame(0, $exit, Artisan::output());
        $this->assertTrue(Schema::hasTable('posts'));
        $this->assertFalse(Schema::hasColumn('posts', 'temp'));
    }

    public function test_status_lists_module_migrations_only(): void
    {
        // migrate:status fails with "Migration table not found." until something has been migrated
        Artisan::call('module:migrate', ['module' => 'Blog']);

        $exit = Artisan::call('module:migrate-status', ['module' => 'Blog']);
        $output = Artisan::output();

        $this->assertSame(0, $exit);
        $this->assertStringContainsString('create_posts_table', $output);
        $this->assertStringNotContainsString('create_orders_table', $output);
    }

    public function test_unknown_module_fails_for_every_migrate_command(): void
    {
        foreach (['migrate', 'migrate-rollback', 'migrate-reset', 'migrate-refresh', 'migrate-status'] as $suffix) {
            $this->assertSame(1, Artisan::call("module:{$suffix}", ['module' => 'Ghost']), $suffix);
        }
    }

    public function test_module_without_migrations_folder_is_a_noop_with_warning(): void
    {
        $this->createBareModule('Empty');

        $exit = Artisan::call('module:migrate', ['module' => 'Empty']);

        $this->assertSame(0, $exit);
        $this->assertStringContainsString('No migration directory', Artisan::output());
        $this->assertFalse(Schema::hasTable('posts'));
    }

    private function createSeedingModule(string $name): string
    {
        Artisan::call('module:make', ['name' => $name]);

        $file = $this->modulePath("{$name}/database/seeders/{$name}DatabaseSeeder.php");
        file_put_contents($file, str_replace(
            "        //\n",
            "        file_put_contents(base_path('seeded.marker'), static::class);\n",
            file_get_contents($file)
        ));
        require_once $file;

        return $this->workspace . '/seeded.marker';
    }

    public function test_seed_option_runs_the_seeder_of_the_module_not_the_application_seeder(): void
    {
        $marker = $this->createSeedingModule('SeedMigrate');

        $exit = Artisan::call('module:migrate', ['module' => 'SeedMigrate', '--seed' => true]);

        $this->assertSame(0, $exit, Artisan::output());
        $this->assertFileExists($marker);
        $this->assertSame('Modules\\SeedMigrate\\Database\\Seeders\\SeedMigrateDatabaseSeeder', file_get_contents($marker));
    }

    public function test_seed_option_of_refresh_runs_the_seeder_of_the_module(): void
    {
        $marker = $this->createSeedingModule('SeedRefresh');
        Artisan::call('module:migrate', ['module' => 'SeedRefresh']);
        $this->assertFileDoesNotExist($marker);

        $exit = Artisan::call('module:migrate-refresh', ['module' => 'SeedRefresh', '--seed' => true]);

        $this->assertSame(0, $exit, Artisan::output());
        $this->assertFileExists($marker);
    }

    public function test_seeder_option_without_a_module_name_fails_before_migrating(): void
    {
        $exit = Artisan::call('module:migrate', ['--seed' => true, '--seeder' => 'PostSeeder']);
        $output = Artisan::output();

        $this->assertSame(1, $exit);
        $this->assertStringContainsString('You must specify a module name when using --seeder.', $output);
        $this->assertFalse(Schema::hasTable('posts'));
    }

    public function test_seed_option_is_ignored_for_a_dry_run(): void
    {
        $exit = Artisan::call('module:migrate', ['module' => 'Blog', '--seed' => true, '--pretend' => true]);
        $output = Artisan::output();

        $this->assertSame(0, $exit, $output);
        $this->assertStringNotContainsString('Seeder class not found', $output);
    }

    public function test_seed_option_reports_a_missing_seeder_after_migrating(): void
    {
        $exit = Artisan::call('module:migrate', ['module' => 'Blog', '--seed' => true]);
        $output = Artisan::output();

        $this->assertSame(1, $exit);
        $this->assertTrue(Schema::hasTable('posts'), 'the migration itself must still have run');
        $this->assertStringContainsString('Seeder class not found', $output);
    }
}
