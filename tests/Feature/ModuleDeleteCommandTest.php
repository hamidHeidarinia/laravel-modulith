<?php

namespace Modulith\Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Modulith\Tests\TestCase;

class ModuleDeleteCommandTest extends TestCase
{
    public function test_it_deletes_the_module_directory(): void
    {
        Artisan::call('module:make', ['name' => 'Blog']);
        Artisan::call('module:make', ['name' => 'Shop']);

        $exit = Artisan::call('module:delete', ['name' => 'Blog', '--force' => true]);
        $output = Artisan::output();   // fetch() clears the buffer, so read it only once

        $this->assertSame(0, $exit, $output);
        $this->assertDirectoryDoesNotExist($this->modulePath('Blog'));
        $this->assertDirectoryExists($this->modulePath('Shop'));
        $this->assertStringContainsString('Module Blog was deleted.', $output);
    }

    public function test_it_removes_only_the_psr4_mappings_of_the_deleted_module(): void
    {
        Artisan::call('module:make', ['name' => 'Blog']);
        Artisan::call('module:make', ['name' => 'Shop']);

        Artisan::call('module:delete', ['name' => 'Blog', '--force' => true]);

        $psr4 = $this->rootComposerJson()['autoload']['psr-4'];

        $this->assertArrayNotHasKey('Modules\\Blog\\', $psr4);
        $this->assertArrayNotHasKey('Modules\\Blog\\Database\\Factories\\', $psr4);
        $this->assertArrayNotHasKey('Modules\\Blog\\Database\\Seeders\\', $psr4);

        $this->assertArrayHasKey('Modules\\Shop\\', $psr4);
        $this->assertArrayHasKey('App\\', $psr4);
    }

    public function test_it_runs_composer_dump_autoload_once(): void
    {
        Artisan::call('module:make', ['name' => 'Blog']);
        $this->composer->calls = 0;

        Artisan::call('module:delete', ['name' => 'Blog', '--force' => true]);

        $this->assertSame(1, $this->composer->calls);
    }

    public function test_it_removes_the_module_from_the_status_file(): void
    {
        Artisan::call('module:make', ['name' => 'Blog']);
        Artisan::call('module:make', ['name' => 'Shop']);
        $this->manager()->disable('Blog');
        $this->manager()->disable('Shop');

        Artisan::call('module:delete', ['name' => 'Blog', '--force' => true]);

        $this->assertSame(['Shop'], json_decode(file_get_contents($this->statusFile()), true));
    }

    public function test_it_does_not_create_a_status_file_when_there_was_none(): void
    {
        Artisan::call('module:make', ['name' => 'Blog']);

        Artisan::call('module:delete', ['name' => 'Blog', '--force' => true]);

        $this->assertFileDoesNotExist($this->statusFile());
    }

    public function test_module_name_is_resolved_loosely(): void
    {
        Artisan::call('module:make', ['name' => 'TaskManager/Hamid']);

        $exit = Artisan::call('module:delete', ['name' => 'task-manager/hamid', '--force' => true]);

        $this->assertSame(0, $exit);
        $this->assertDirectoryDoesNotExist($this->modulePath('TaskManager/Hamid'));
    }

    public function test_unknown_module_fails_and_changes_nothing(): void
    {
        Artisan::call('module:make', ['name' => 'Blog']);
        $composerBefore = file_get_contents($this->workspace . '/composer.json');

        $exit = Artisan::call('module:delete', ['name' => 'Ghost', '--force' => true]);

        $this->assertSame(1, $exit);
        $this->assertStringContainsString('was not found', Artisan::output());
        $this->assertDirectoryExists($this->modulePath('Blog'));
        $this->assertSame($composerBefore, file_get_contents($this->workspace . '/composer.json'));
    }

    public function test_without_force_a_non_interactive_run_aborts(): void
    {
        Artisan::call('module:make', ['name' => 'Blog']);

        // ArrayInput is interactive by default and confirm() would wait for STDIN forever,
        // so the non-interactive mode must be requested explicitly.
        $exit = Artisan::call('module:delete', ['name' => 'Blog', '--no-interaction' => true]);

        $this->assertSame(1, $exit);
        $this->assertStringContainsString('Aborted', Artisan::output());
        $this->assertDirectoryExists($this->modulePath('Blog'));
    }

    public function test_interactive_confirmation_yes_deletes_and_no_keeps(): void
    {
        Artisan::call('module:make', ['name' => 'Blog']);
        $question = 'Permanently delete module Blog (' . $this->modulePath('Blog') . ')? This cannot be undone.';

        $this->artisan('module:delete', ['name' => 'Blog'])
            ->expectsConfirmation($question, 'no')
            ->assertExitCode(1);

        $this->assertDirectoryExists($this->modulePath('Blog'));

        $this->artisan('module:delete', ['name' => 'Blog'])
            ->expectsConfirmation($question, 'yes')
            ->assertExitCode(0);

        $this->assertDirectoryDoesNotExist($this->modulePath('Blog'));
    }

    public function test_module_with_nested_modules_is_refused_without_with_nested(): void
    {
        Artisan::call('module:make', ['name' => 'Shop']);
        Artisan::call('module:make', ['name' => 'Shop/Orders']);

        $exit = Artisan::call('module:delete', ['name' => 'Shop', '--force' => true]);

        $this->assertSame(1, $exit);
        $this->assertStringContainsString('Shop/Orders', Artisan::output());
        $this->assertDirectoryExists($this->modulePath('Shop'));
        $this->assertDirectoryExists($this->modulePath('Shop/Orders'));
    }

    public function test_with_nested_deletes_the_module_and_everything_inside(): void
    {
        Artisan::call('module:make', ['name' => 'Shop']);
        Artisan::call('module:make', ['name' => 'Shop/Orders']);
        Artisan::call('module:make', ['name' => 'Blog']);

        $exit = Artisan::call('module:delete', ['name' => 'Shop', '--force' => true, '--with-nested' => true]);

        $this->assertSame(0, $exit, Artisan::output());
        $this->assertDirectoryDoesNotExist($this->modulePath('Shop'));

        $psr4 = $this->rootComposerJson()['autoload']['psr-4'];
        $this->assertArrayNotHasKey('Modules\\Shop\\', $psr4);
        $this->assertArrayNotHasKey('Modules\\Shop\\Orders\\', $psr4);
        $this->assertArrayHasKey('Modules\\Blog\\', $psr4);
    }

    public function test_deleting_a_nested_module_keeps_its_parent_when_the_parent_is_a_module(): void
    {
        Artisan::call('module:make', ['name' => 'Shop']);
        Artisan::call('module:make', ['name' => 'Shop/Orders']);

        Artisan::call('module:delete', ['name' => 'Shop/Orders', '--force' => true]);

        $this->assertDirectoryDoesNotExist($this->modulePath('Shop/Orders'));
        $this->assertFileExists($this->modulePath('Shop/module.json'));
        $this->assertArrayHasKey('Modules\\Shop\\', $this->rootComposerJson()['autoload']['psr-4']);
    }

    public function test_empty_parent_directories_are_pruned_but_not_shared_ones(): void
    {
        Artisan::call('module:make', ['name' => 'TaskManager/Hamid']);
        Artisan::call('module:make', ['name' => 'TaskManager/Other']);

        Artisan::call('module:delete', ['name' => 'TaskManager/Hamid', '--force' => true]);

        $this->assertDirectoryExists($this->modulePath('TaskManager'), 'shared parent must stay');

        Artisan::call('module:delete', ['name' => 'TaskManager/Other', '--force' => true]);

        $this->assertDirectoryDoesNotExist($this->modulePath('TaskManager'), 'empty parent must be removed');
        $this->assertDirectoryExists($this->modulePath(''), 'the modules root must never be removed');
    }

    public function test_composer_json_stays_valid_when_the_last_mapping_is_removed(): void
    {
        file_put_contents($this->workspace . '/composer.json', json_encode(['name' => 'test/app']));
        Artisan::call('module:make', ['name' => 'Blog']);

        Artisan::call('module:delete', ['name' => 'Blog', '--force' => true]);

        $raw = file_get_contents($this->workspace . '/composer.json');
        $this->assertNotNull(json_decode($raw, true));
        $this->assertStringContainsString('"psr-4": {}', $raw);
    }

    public function test_deleted_module_can_be_created_again(): void
    {
        Artisan::call('module:make', ['name' => 'Blog']);
        Artisan::call('module:delete', ['name' => 'Blog', '--force' => true]);

        $exit = Artisan::call('module:make', ['name' => 'Blog']);

        $this->assertSame(0, $exit, Artisan::output());
        $this->assertFileExists($this->modulePath('Blog/module.json'));
    }
}
