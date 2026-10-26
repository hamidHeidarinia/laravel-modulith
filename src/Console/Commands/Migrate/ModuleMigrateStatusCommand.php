<?php

namespace Modular\Console\Commands\Migrate;

class ModuleMigrateStatusCommand extends AbstractModuleMigrateCommand
{
    protected $signature = 'module:migrate-status {module? : Module name (default: all enabled modules)} {--database= : Connection name} {--pending : Only the migrations that have not been run}';

    protected $description = 'Display the status of the migrations of a module';

    protected array $passthrough = ['database', 'pending'];

    protected function laravelCommand(): string
    {
        return 'migrate:status';
    }
}
