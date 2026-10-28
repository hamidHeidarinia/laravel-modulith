<?php

namespace Modulith\Console\Commands\Migrate;

use Illuminate\Console\Command;
use Modulith\Console\Concerns\InteractsWithModules;
use Modulith\Modules\ModuleManager;

/**
 * Base class of the module:migrate-* commands; runs the matching Laravel command only on the
 * database/migrations path of the selected module(s).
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

        $paths = [];

        foreach ($modules as $module) {
            $dir = $module->path . '/database/migrations';

            if (is_dir($dir)) {
                $paths[] = $dir;
            }
        }

        if ($paths === []) {
            $this->warn('No migration directory was found for the selected module(s).');

            return self::SUCCESS;
        }

        $arguments = ['--path' => $paths, '--realpath' => true];

        foreach ($this->passthrough as $option) {
            $value = $this->option($option);

            if ($value !== null && $value !== false) {
                $arguments['--' . $option] = $value;
            }
        }

        return $this->call($this->laravelCommand(), $arguments);
    }
}
