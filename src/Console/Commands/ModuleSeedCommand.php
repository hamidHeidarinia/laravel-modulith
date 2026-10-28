<?php

namespace Modulith\Console\Commands;

use Illuminate\Console\Command;
use Modulith\Console\Concerns\InteractsWithModules;
use Modulith\Modules\Module;
use Modulith\Modules\ModuleManager;

class ModuleSeedCommand extends Command
{
    use InteractsWithModules;

    protected $signature = 'module:seed {module? : Module name (default: all enabled modules)}
                            {--class= : Seeder class (short name inside the Database\Seeders namespace of the module, or a fully qualified name)}
                            {--database= : Connection name}
                            {--force : Run in production without confirmation}';

    protected $description = 'Run the seeder of a module (or of all enabled modules)';

    public function handle(ModuleManager $manager): int
    {
        if ($this->option('class') && $this->argument('module') === null) {
            $this->error('You must specify a module name when using --class.');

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
                    $this->error("Seeder class not found: {$class}");
                    $status = self::FAILURE;
                } else {
                    $this->warn("Module {$module->name}: seeder not found ({$class}), skipped.");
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
