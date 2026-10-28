<?php

namespace Modulith\Console\Commands;

use Illuminate\Console\Command;
use Modulith\Console\Concerns\InteractsWithModules;
use Modulith\Modules\ModuleManager;
use Modulith\Support\PhpunitRunner;

class ModuleTestCommand extends Command
{
    use InteractsWithModules;

    protected $signature = 'module:test {module? : Module name (default: all enabled modules)}
                            {--filter= : Only run tests matching this pattern}
                            {--stop-on-failure : Stop on the first failure}';

    protected $description = 'Run the tests of a module (or of all enabled modules)';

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

            $this->info("Running tests of module {$module->name}");
            $ran++;

            if ($runner->run($dir, $options) !== 0) {
                $status = self::FAILURE;

                if ($options['--stop-on-failure']) {
                    break;
                }
            }
        }

        if ($ran === 0) {
            $this->warn('No tests directory was found for the selected module(s).');
        }

        return $status;
    }
}
