<?php

namespace Modular\Console\Commands\Make;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;
use Modular\Console\Concerns\InteractsWithModules;
use Modular\Modules\ModuleManager;

class MakeMigrationCommand extends Command
{
    use InteractsWithModules;

    protected $signature = 'module:make-migration {module : Module name}
                            {name : Migration name, e.g. create_posts_table}
                            {--create= : Create a table with this name}
                            {--table= : Modify the existing table with this name}';

    protected $description = 'Create a new migration in the module';

    public function handle(Filesystem $files, ModuleManager $manager): int
    {
        $module = $this->resolveModuleOrFail($manager, $this->argument('module'));

        if ($module === null) {
            return self::FAILURE;
        }

        $name = Str::snake(trim((string) $this->argument('name')));

        if (! preg_match('/^[a-z][a-z0-9_]*$/', $name)) {
            $this->error('The migration name is invalid; only English letters, numbers, and underscores are allowed (e.g. create_posts_table).');

            return self::FAILURE;
        }

        if ($this->option('create')) {
            [$table, $create] = [(string) $this->option('create'), true];
        } elseif ($this->option('table')) {
            [$table, $create] = [(string) $this->option('table'), false];
        } else {
            [$table, $create] = self::guess($name);
        }

        $stub = $table === null ? 'migration.blank' : ($create ? 'migration.create' : 'migration.update');

        $path = $this->writeMigration($module, $files, $name, $stub, ['table' => (string) $table]);

        if ($path === null) {
            return self::FAILURE;
        }

        $this->info("migration was created: {$path}");

        return self::SUCCESS;
    }

    /**
    * Guess the table name and the migration type from its name (like Laravel's own TableGuesser).
    *
    * @return array{0: string|null, 1: bool} [table, create]
    */
    public static function guess(string $name): array
    {
        if (preg_match('/^create_(.+)_table$/', $name, $m) || preg_match('/^create_(.+)$/', $name, $m)) {
            return [$m[1], true];
        }

        if (preg_match('/_(?:to|from|in)_(.+)_table$/', $name, $m) || preg_match('/_(?:to|from|in)_(.+)$/', $name, $m)) {
            return [$m[1], false];
        }

        return [null, false];
    }
}