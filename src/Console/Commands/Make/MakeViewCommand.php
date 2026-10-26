<?php

namespace Modular\Console\Commands\Make;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Modular\Console\Concerns\InteractsWithModules;
use Modular\Modules\ModuleManager;
use Modular\Support\Stubs;

class MakeViewCommand extends Command
{
    use InteractsWithModules;

    protected $signature = 'module:make-view {module : Module name}
                            {name : View name using a dot or /, e.g. posts.index}
                            {--force : Overwrite if it already exists}';

    protected $description = 'Create a new view (blade) in the module';

    public function handle(Filesystem $files, ModuleManager $manager): int
    {
        $module = $this->resolveModuleOrFail($manager, $this->argument('module'));

        if ($module === null) {
            return self::FAILURE;
        }

        $name = trim((string) $this->argument('name'));

        if (! preg_match('/^[A-Za-z0-9_-]+(?:[.\/][A-Za-z0-9_-]+)*$/', $name)) {
            $this->error('The view name is invalid (e.g. posts.index or admin/dashboard).');

            return self::FAILURE;
        }

        $relative = str_replace('.', '/', $name);
        $target = $module->path . '/resources/views/' . $relative . '.blade.php';

        if ($files->exists($target) && ! $this->option('force')) {
            $this->error("The view {$name} already exists. Use --force to overwrite it.");

            return self::FAILURE;
        }

        $files->ensureDirectoryExists(dirname($target));
        $files->put($target, Stubs::render(Stubs::get($files, 'view'), ['name' => $name]));

        $this->info("The view was created: {$target}");
        $this->line('Usage name: ' . $module->alias() . '::' . str_replace('/', '.', $relative));

        return self::SUCCESS;
    }
}
