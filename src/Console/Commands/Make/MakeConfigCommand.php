<?php

namespace Modular\Console\Commands\Make;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Modular\Console\Concerns\InteractsWithModules;
use Modular\Modules\ModuleManager;
use Modular\Support\Stubs;

class MakeConfigCommand extends Command
{
    use InteractsWithModules;

    protected $signature = 'module:make-config {module : Module name}
                            {name : Config file name, e.g. services}
                            {--force : Overwrite if it already exists}';

    protected $description = 'Create a new config file in the module';

    public function handle(Filesystem $files, ModuleManager $manager): int
    {
        $module = $this->resolveModuleOrFail($manager, $this->argument('module'));

        if ($module === null) {
            return self::FAILURE;
        }

        $name = trim((string) $this->argument('name'));

        if (! preg_match('/^[A-Za-z0-9_-]+$/', $name)) {
            $this->error('The config name is invalid; only letters, numbers, hyphens, and underscores are allowed.');

            return self::FAILURE;
        }

        $target = $module->path . '/config/' . $name . '.php';

        if ($files->exists($target) && ! $this->option('force')) {
            $this->error("The config {$name} already exists. Use --force to overwrite it.");

            return self::FAILURE;
        }

        $files->ensureDirectoryExists(dirname($target));
        $files->put($target, Stubs::render(Stubs::get($files, 'config'), []));

        $this->info("The config was created: {$target}");

        $key = $name === 'config' ? $module->alias() : $module->alias() . '.' . $name;
        $this->line("Usage key: config('{$key}')");

        return self::SUCCESS;
    }
}
