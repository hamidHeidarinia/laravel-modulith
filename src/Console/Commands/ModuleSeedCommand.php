<?php

namespace Modular\Console\Commands;

use Illuminate\Console\Command;
use Modular\Console\Concerns\InteractsWithModules;
use Modular\Modules\Module;
use Modular\Modules\ModuleManager;

class ModuleSeedCommand extends Command
{
    use InteractsWithModules;

    protected $signature = "module:seed {module? : Module name (default: all enabled modules)}
                            {--class= : Seeder class (short name inside the module's Database\Seeders or the full name)}
                            {--database= : Connection name}
                            {--force : Run in production}";

    protected $description = 'Run the seeder of a module (or of all enabled modules)';

    public function handle(ModuleManager $manager): int
    {
        if ($this->option('class') && $this->argument('module') === null) {
            $this->error('To use --class, you must also provide the module name.');

            return self::FAILURE;
        }

        $modules = $this->targetModules($manager);

        if ($modules === null) {
            return self::FAILURE;
        }

        $explicit = $this->argument('module') !== null;
        $status = self::SUCCESS;

        foreach ($modules as $module) {
            $class = $this->seederClass($module);

            if (! class_exists($class)) {
                if ($explicit) {
                    $this->error("Seeder class was not found: {$class}");
                    $status = self::FAILURE;
                } else {
                    $this->warn("Module {$module->name}: seeder was not found ({$class}), skipped.");
                }

                continue;
            }

            $arguments = ['--class' => $class];

            if ($this->option('database')) {
                $arguments['--database'] = $this->option('database');
            }

            if ($this->option('force')) {
                $arguments['--force'] = true;
            }

            if ($this->call('db:seed', $arguments) !== self::SUCCESS) {
                $status = self::FAILURE;
            }
        }

        return $status;
    }

    protected function seederClass(Module $module): string
    {
        $class = (string) ($this->option('class') ?: $module->shortName() . 'DatabaseSeeder');

        if (str_contains($class, '\\')) {
            return ltrim($class, '\\');
        }

        return 'Modules\\' . $module->namespacePath() . '\\Database\\Seeders\\' . $class;
    }
}
