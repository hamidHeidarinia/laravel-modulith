<?php

namespace Modulith\Console\Commands;

use Illuminate\Console\Command;
use Modulith\Console\Concerns\InteractsWithModules;
use Modulith\Modules\ModuleManager;

class ModulePublishCommand extends Command
{
    use InteractsWithModules;

    protected $signature = 'module:publish {module : Module name}
                            {--force : Overwrite existing files}';

    protected $description = 'Publish the config files of a module into the project (like vendor:publish)';

    public function handle(ModuleManager $manager): int
    {
        $module = $this->resolveModuleOrFail($manager, $this->argument('module'));

        if ($module === null) {
            return self::FAILURE;
        }

        $status = self::SUCCESS;

        if ($this->option('force')) {
            $arguments['--force'] = true;
        }

        return $status;
    }
}
