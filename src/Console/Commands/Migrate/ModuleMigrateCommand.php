<?php

namespace Modulith\Console\Commands\Migrate;

class ModuleMigrateCommand extends AbstractModuleMigrateCommand
{
    protected $signature = 'module:migrate {module? : Module name (default: all enabled modules)} {--database= : Connection name} {--force : Run in production without confirmation} {--pretend : Only display the SQL statements} {--seed : Run the seeder of the module(s) with module:seed after migrating} {--seeder= : Seeder class for --seed (short name or fully qualified; needs a module name)} {--step : Run each migration in its own batch}';

    protected $description = 'Run the migrations of a module (or of all enabled modules)';

    protected array $passthrough = ['database', 'force', 'pretend', 'step'];

    protected function laravelCommand(): string
    {
        return 'migrate';
    }
}
