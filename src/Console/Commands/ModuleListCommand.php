<?php

namespace Modular\Console\Commands;

use Illuminate\Console\Command;
use Modular\Modules\ModuleManager;

class ModuleListCommand extends Command
{
    protected $signature = 'module:list';

    protected $description = 'Display the list of all modules and their statuses';

    public function handle(ModuleManager $manager): int
    {
        $rows = [];

        foreach ($manager->all() as $module) {
            $rows[] = [
                $module->name,
                'Modules\\' . $module->namespacePath(),
                $module->enabled ? '<fg=green>Enabled</>' : '<fg=red>Disabled</>',
                $module->path,
            ];
        }

        if (empty($rows)) {
            $this->warn('No modules were found. Create one with module:make.');
            return self::SUCCESS;
        }

        $this->table(['Name', 'Namespace', 'Status', 'Path'], $rows);

        return self::SUCCESS;
    }
}
