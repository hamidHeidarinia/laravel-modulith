<?php

namespace Modulith\Console\Commands;

use Illuminate\Console\Command;
use Modulith\Modules\ModuleManager;

class ModuleDisableCommand extends Command
{
    protected $signature = 'module:disable {name}';

    protected $description = 'Disable a module';

    public function handle(ModuleManager $manager): int
    {
        $name = $this->argument('name');

        if (! $manager->has($name)) {
            $this->error("Module {$name} was not found.");
            return self::FAILURE;
        }

        $manager->disable($name);
        $this->info("Module {$name} has been disabled.");

        return self::SUCCESS;
    }
}
