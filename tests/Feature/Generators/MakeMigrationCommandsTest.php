<?php

namespace Modulith\Tests\Feature\Generators;

use Illuminate\Support\Facades\Artisan;
use Modulith\Console\Commands\Make\MakeMigrationCommand;
use Modulith\Generators\GeneratorRegistry;
use Modulith\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class MakeMigrationCommandsTest extends TestCase
{
    private function migrationFile(string $module, string $suffix): ?string
    {
        $files = glob($this->modulePath("{$module}/database/migrations/*_{$suffix}.php")) ?: [];

        return $files[0] ?? null;
    }

    #[DataProvider('guesses')]
    public function test_table_guesser(string $name, ?string $table, bool $create): void
    {
        $this->assertSame([$table, $create], MakeMigrationCommand::guess($name));
    }

    public static function guesses(): array
    {
        return [
            'create with _table' => ['create_posts_table', 'posts', true],
            'create without _table' => ['create_posts', 'posts', true],
            'add to' => ['add_votes_to_users_table', 'users', false],
            'remove from' => ['remove_votes_from_users', 'users', false],
            'unknown' => ['do_something', null, false],
        ];
    }

    public function test_create_migration_is_guessed_from_name(): void
    {
        $this->createBareModule('Blog');

        $this->assertSame(0, Artisan::call('module:make-migration', ['module' => 'Blog', 'name' => 'create_posts_table']));

        $file = $this->migrationFile('Blog', 'create_posts_table');
        $this->assertNotNull($file);
        $this->assertMatchesRegularExpression('/\d{4}_\d{2}_\d{2}_\d{6}_create_posts_table\.php$/', $file);

        $code = file_get_contents($file);
        $this->assertStringContainsString("Schema::create('posts'", $code);
        $this->assertStringContainsString("Schema::dropIfExists('posts')", $code);
        token_get_all($code, TOKEN_PARSE);
        $this->addToAssertionCount(1);
    }

    public function test_update_migration_is_guessed_from_name(): void
    {
        $this->createBareModule('Blog');

        Artisan::call('module:make-migration', ['module' => 'Blog', 'name' => 'add_votes_to_posts_table']);

        $this->assertStringContainsString(
            "Schema::table('posts'",
            file_get_contents($this->migrationFile('Blog', 'add_votes_to_posts_table'))
        );
    }

    public function test_blank_migration_when_nothing_can_be_guessed(): void
    {
        $this->createBareModule('Blog');

        Artisan::call('module:make-migration', ['module' => 'Blog', 'name' => 'do_something']);

        $code = file_get_contents($this->migrationFile('Blog', 'do_something'));
        $this->assertStringNotContainsString('Schema::create', $code);
        $this->assertStringNotContainsString('Schema::table', $code);
    }

    public function test_create_and_table_options_override_guessing(): void
    {
        $this->createBareModule('Blog');

        Artisan::call('module:make-migration', ['module' => 'Blog', 'name' => 'make_it', '--create' => 'articles']);
        Artisan::call('module:make-migration', ['module' => 'Blog', 'name' => 'change_it', '--table' => 'articles']);

        $this->assertStringContainsString("Schema::create('articles'", file_get_contents($this->migrationFile('Blog', 'make_it')));
        $this->assertStringContainsString("Schema::table('articles'", file_get_contents($this->migrationFile('Blog', 'change_it')));
    }

    public function test_duplicate_migration_name_is_rejected(): void
    {
        $this->createBareModule('Blog');

        Artisan::call('module:make-migration', ['module' => 'Blog', 'name' => 'create_posts_table']);

        $this->assertSame(1, Artisan::call('module:make-migration', ['module' => 'Blog', 'name' => 'create_posts_table']));
        $this->assertStringContainsString('already exists', Artisan::output());
        $this->assertCount(1, glob($this->modulePath('Blog/database/migrations/*create_posts_table.php')));
    }

    public function test_invalid_migration_name_and_unknown_module(): void
    {
        $this->createBareModule('Blog');

        $this->assertSame(1, Artisan::call('module:make-migration', ['module' => 'Blog', 'name' => 'bad name!']));
        $this->assertSame(1, Artisan::call('module:make-migration', ['module' => 'Ghost', 'name' => 'create_posts_table']));
    }

    public function test_nested_module_gets_migration_in_its_own_folder(): void
    {
        $this->createBareModule('TaskManager/Hamid');

        Artisan::call('module:make-migration', ['module' => 'TaskManager/Hamid', 'name' => 'create_tasks_table']);

        $this->assertNotNull($this->migrationFile('TaskManager/Hamid', 'create_tasks_table'));
    }

    public static function tableMigrations(): array
    {
        $cases = [];

        foreach (GeneratorRegistry::tableMigrations() as $name => $meta) {
            $cases[$name] = [$name, $meta['migration']];
        }

        return $cases;
    }

    #[DataProvider('tableMigrations')]
    public function test_ready_made_table_migrations(string $command, string $migration): void
    {
        $this->createBareModule('Blog');

        $this->assertSame(0, Artisan::call("module:make-{$command}", ['module' => 'Blog']), Artisan::output());

        $file = $this->migrationFile('Blog', $migration);
        $this->assertNotNull($file);

        token_get_all(file_get_contents($file), TOKEN_PARSE);
        $this->addToAssertionCount(1);

        // running it again must be rejected
        $this->assertSame(1, Artisan::call("module:make-{$command}", ['module' => 'Blog']));
    }

    public function test_table_migration_for_unknown_module_fails(): void
    {
        $this->assertSame(1, Artisan::call('module:make-queue-table', ['module' => 'Ghost']));
    }
}
