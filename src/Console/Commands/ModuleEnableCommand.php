<?php

namespace Modulith\Console\Commands;

use Illuminate\Console\Command;
use Modulith\Modules\ModuleManager;

class ModuleEnableCommand extends Command
{
    protected $signature = 'module:enable {name}';

    protected $description = 'Enable a module';

    public function handle(ModuleManager $manager): int
    {
        $name = $this->argument('name');

        if (! $manager->has($name)) {
            $this->error("Module {$name} was not found.");
            return self::FAILURE;
        }

        $manager->enable($name);
        $this->info("Module {$name} has been enabled.");

        return self::SUCCESS;
    }
}
