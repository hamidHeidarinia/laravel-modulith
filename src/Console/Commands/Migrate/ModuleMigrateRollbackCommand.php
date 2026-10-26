<?php

namespace Modular\Console\Commands\Migrate;

class ModuleMigrateRollbackCommand extends AbstractModuleMigrateCommand
{
    protected $signature = 'module:migrate-rollback {module? : Module name (default: all enabled modules)} {--database= : Connection name} {--force : Run in production} {--pretend : Only display the SQL} {--step= : Number of migrations to roll back} {--batch= : Batch number}';

    protected $description = 'Roll back the latest migrations of a module';

    protected array $passthrough = ['database', 'force', 'pretend', 'step', 'batch'];

    protected function laravelCommand(): string
    {
        return 'migrate:rollback';
    }
}
