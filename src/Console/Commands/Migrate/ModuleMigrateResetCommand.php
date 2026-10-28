<?php

namespace Modulith\Console\Commands\Migrate;

class ModuleMigrateResetCommand extends AbstractModuleMigrateCommand
{
    protected $signature = 'module:migrate-reset {module? : Module name (default: all enabled modules)} {--database= : Connection name} {--force : Run in production without confirmation} {--pretend : Only display the SQL statements}';

    protected $description = 'Roll back all migrations of a module';

    protected array $passthrough = ['database', 'force', 'pretend'];

    protected function laravelCommand(): string
    {
        return 'migrate:reset';
    }
}
