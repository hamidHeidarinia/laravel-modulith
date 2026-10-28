<?php

namespace Modulith\Console\Commands\Make;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Modulith\Console\Concerns\InteractsWithModules;
use Modulith\Modules\ModuleManager;
use Modulith\Support\Stubs;

class MakeConfigCommand extends Command
{
    use InteractsWithModules;

    protected $signature = 'module:make-config {module : Module name}
                            {name : Config file name, e.g. services}
                            {--force : Overwrite if it already exists}';

    protected $description = 'Create a new config file in a module';

    public function handle(Filesystem $files, ModuleManager $manager): int
    {
        $module = $this->resolveModuleOrFail($manager, $this->argument('module'));

        if ($module === null) {
            return self::FAILURE;
        }

        $name = trim((string) $this->argument('name'));

        if (! preg_match('/^[A-Za-z0-9_-]+$/', $name)) {
            $this->error('Invalid config name; use only letters, numbers, hyphens and underscores.');

            return self::FAILURE;
        }

        $target = $module->path . '/config/' . $name . '.php';

        if ($files->exists($target) && ! $this->option('force')) {
            $this->error("Config {$name} already exists. Use --force to overwrite it.");

            return self::FAILURE;
        }

        $files->ensureDirectoryExists(dirname($target));
        $files->put($target, Stubs::render(Stubs::get($files, 'config'), []));

        $this->info("Config created: {$target}");

        $key = $name === 'config' ? $module->alias() : $module->alias() . '.' . $name;
        $this->line("Config key: config('{$key}')");

        return self::SUCCESS;
    }
}
