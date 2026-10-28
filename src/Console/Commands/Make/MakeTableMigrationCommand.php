<?php

namespace Modulith\Console\Commands\Make;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Modulith\Console\Concerns\InteractsWithModules;
use Modulith\Modules\ModuleManager;

/**
 * Module-aware equivalents of make:cache-table, make:queue-table, make:session-table, ...
 */
class MakeTableMigrationCommand extends Command
{
    use InteractsWithModules;

    public function __construct(
        string $commandName,
        string $description,
        protected string $stubName,
        protected string $migrationName,
    ) {
        $this->signature = $commandName . ' {module : Module name}';
        $this->description = $description;

        parent::__construct();
    }

    public function handle(Filesystem $files, ModuleManager $manager): int
    {
        $module = $this->resolveModuleOrFail($manager, $this->argument('module'));

        if ($module === null) {
            return self::FAILURE;
        }

        $path = $this->writeMigration($module, $files, $this->migrationName, $this->stubName);

        if ($path === null) {
            return self::FAILURE;
        }

        $this->info("Migration created: {$path}");

        return self::SUCCESS;
    }
}
