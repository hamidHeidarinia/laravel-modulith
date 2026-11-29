<?php

namespace Modulith\Console\Commands\Migrate;

use Illuminate\Console\Command;
use Modulith\Console\Concerns\InteractsWithModules;
use Modulith\Modules\ModuleManager;

/**
 * Base class of the module:migrate-* commands; runs the matching Laravel command only on the
 * database/migrations path of the selected module(s).
 *
 * --seed and --seeder (only on module:migrate and module:migrate-refresh) are NOT passed to Laravel: Laravel's own
 * --seed would run the application seeder (Database\Seeders\DatabaseSeeder) instead of the seeder of the module.
 * They are handled here by running `module:seed` for the same module selection after a successful migration.
 */
abstract class AbstractModuleMigrateCommand extends Command
{
    use InteractsWithModules;

    /** Name of the Laravel command that is invoked, e.g. migrate:rollback */
    abstract protected function laravelCommand(): string;

    /** Options that are passed to the Laravel command unchanged */
    protected array $passthrough = [];

    public function handle(ModuleManager $manager): int
    {
        $modules = $this->targetModules($manager);

        if ($modules === null) {
            return self::FAILURE;
        }

        if ($this->wantsSeeding() && $this->option('seeder') && $this->argument('module') === null) {
            $this->error('You must specify a module name when using --seeder.');

            return self::FAILURE;
        }

        $paths = [];

        foreach ($modules as $module) {
            $dir = $module->path . '/database/migrations';

            if (is_dir($dir)) {
                $paths[] = $dir;
            }
        }

        $exit = self::SUCCESS;

        if ($paths === []) {
            $this->warn('No migration directory was found for the selected module(s).');
        } else {
            $arguments = ['--path' => $paths, '--realpath' => true];

            foreach ($this->passthrough as $option) {
                $value = $this->option($option);

                if ($value !== null && $value !== false) {
                    $arguments['--' . $option] = $value;
                }
            }

            $exit = $this->call($this->laravelCommand(), $arguments);
        }

        if ($exit !== self::SUCCESS || ! $this->wantsSeeding()) {
            return $exit;
        }

        return $this->seedModules();
    }

    /**
     * True when the command has a --seed/--seeder option, it was given, and the run is not a dry run.
     */
    protected function wantsSeeding(): bool
    {
        if (! $this->input->hasOption('seed')) {
            return false;
        }

        if ($this->input->hasOption('pretend') && $this->option('pretend')) {
            return false;
        }

        return (bool) ($this->option('seed') || $this->option('seeder'));
    }

    /**
     * Runs module:seed for the same module selection (a named module, or all enabled modules).
     */
    protected function seedModules(): int
    {
        $arguments = [];

        if ($this->argument('module') !== null) {
            $arguments['module'] = $this->argument('module');
        }

        if ($this->option('seeder')) {
            $arguments['--class'] = $this->option('seeder');
        }

        if ($this->option('database')) {
            $arguments['--database'] = $this->option('database');
        }

        if ($this->option('force')) {
            $arguments['--force'] = true;
        }

        return $this->call('module:seed', $arguments);
    }
}
