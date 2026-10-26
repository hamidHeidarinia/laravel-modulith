<?php

namespace Modular\Console\Commands\Migrate;

class ModuleMigrateCommand extends AbstractModuleMigrateCommand
{
    protected $signature = 'module:migrate {module? : Module name (default: all enabled modules)} {--database= : Connection name} {--force : Run in production} {--pretend : Only display the SQL} {--seed : Run the seeder after migrating} {--step : Run each migration in a separate batch}';

    protected $description = 'Run the migrations of a module (or of all enabled modules)';
    
    protected array $passthrough = ['database', 'force', 'pretend', 'seed', 'step'];

    protected function laravelCommand(): string
    {
        return 'migrate';
    }
}
