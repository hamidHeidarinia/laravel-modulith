<?php

namespace Modulith\Console\Commands\Migrate;

class ModuleMigrateRefreshCommand extends AbstractModuleMigrateCommand
{
    protected $signature = 'module:migrate-refresh {module? : Module name (default: all enabled modules)} {--database= : Connection name} {--force : Run in production without confirmation} {--seed : Run the seeder of the module(s) with module:seed after refreshing} {--seeder= : Seeder class for --seed (short name or fully qualified; needs a module name)} {--step= : Number of migrations to roll back}';

    protected $description = 'Roll back and re-run the migrations of a module';

    protected array $passthrough = ['database', 'force', 'step'];

    protected function laravelCommand(): string
    {
        return 'migrate:refresh';
    }
}
