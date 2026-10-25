<?php

namespace Modular\Console\Commands;

use Illuminate\Console\Command;
use Modular\Modules\ModuleManager;

class ModuleDisableCommand extends Command
{
    protected $signature = 'module:disable {name}';

    protected $description = 'Disabling a module';

    public function handle(ModuleManager $manager): int
    {
        $name = $this->argument('name');

        if (! $manager->has($name)) {
            $this->error("Module {$name} was not found.");
            return self::FAILURE;
        }

        $manager->disable($name);
        $this->info("Module {$name} was disabled.");

        return self::SUCCESS;
    }
}
