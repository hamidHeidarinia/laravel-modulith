<?php

namespace Modular\Console\Commands\Migrate;

class ModuleMigrateResetCommand extends AbstractModuleMigrateCommand
{
    protected $signature = 'module:migrate-reset {module? : Module name (default: all enabled modules)} {--database= : Connection name} {--force : Run in production} {--pretend : Only display the SQL}';

    protected $description = 'Roll back all the migrations of a module';

    protected array $passthrough = ['database', 'force', 'pretend'];

    protected function laravelCommand(): string
    {
        return 'migrate:reset';
    }
}
