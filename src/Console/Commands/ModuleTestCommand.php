<?php

namespace Modular\Console\Commands;

use Illuminate\Console\Command;
use Modular\Console\Concerns\InteractsWithModules;
use Modular\Modules\ModuleManager;
use Modular\Support\PhpunitRunner;

class ModuleTestCommand extends Command
{
    use InteractsWithModules;

    protected $signature = 'module:test {module? : Module name (default: all active modules)}
                            {--filter= : Only run tests that match this pattern}
                            {--stop-on-failure : Stop on the first failure}';

    protected $description = 'Run tests for a module (or all active modules)';

    public function handle(ModuleManager $manager, PhpunitRunner $runner): int
    {
        $modules = $this->targetModules($manager);

        if ($modules === null) {
            return self::FAILURE;
        }

        $options = [
            '--filter' => $this->option('filter'),
            '--stop-on-failure' => (bool) $this->option('stop-on-failure'),
        ];

        $ran = 0;
        $status = self::SUCCESS;

        foreach ($modules as $module) {
            $dir = $module->path . '/tests';

            if (! is_dir($dir)) {
                continue;
            }

            $this->info("Tests for module {$module->name}");
            $ran++;

            if ($runner->run($dir, $options) !== 0) {
                $status = self::FAILURE;

                if ($options['--stop-on-failure']) {
                    break;
                }
            }
        }

        if ($ran === 0) {
            $this->warn('No tests directory found for the module(s).');
        }

        return $status;
    }
}
