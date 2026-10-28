<?php

namespace Modulith\Console\Commands\Migrate;

class ModuleMigrateCommand extends AbstractModuleMigrateCommand
{
    protected $signature = 'module:migrate {module? : Module name (default: all enabled modules)} {--database= : Connection name} {--force : Run in production without confirmation} {--pretend : Only display the SQL statements} {--seed : Run the seeder after migrating} {--step : Run each migration in its own batch}';

    protected $description = 'Run the migrations of a module (or of all enabled modules)';

    protected array $passthrough = ['database', 'force', 'pretend', 'seed', 'step'];

    protected function laravelCommand(): string
    {
        return 'migrate';
    }
}
