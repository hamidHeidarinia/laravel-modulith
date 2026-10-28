<?php

namespace Modulith\Console\Commands\Make;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Modulith\Console\Concerns\InteractsWithModules;
use Modulith\Modules\ModuleManager;
use Modulith\Support\Stubs;

class MakeViewCommand extends Command
{
    use InteractsWithModules;

    protected $signature = 'module:make-view {module : Module name}
                            {name : View name using dots or /, e.g. posts.index}
                            {--force : Overwrite if it already exists}';

    protected $description = 'Create a new view (Blade) in a module';

    public function handle(Filesystem $files, ModuleManager $manager): int
    {
        $module = $this->resolveModuleOrFail($manager, $this->argument('module'));

        if ($module === null) {
            return self::FAILURE;
        }

        $name = trim((string) $this->argument('name'));

        if (! preg_match('/^[A-Za-z0-9_-]+(?:[.\/][A-Za-z0-9_-]+)*$/', $name)) {
            $this->error('Invalid view name (e.g. posts.index or admin/dashboard).');

            return self::FAILURE;
        }

        $relative = str_replace('.', '/', $name);
        $target = $module->path . '/resources/views/' . $relative . '.blade.php';

        if ($files->exists($target) && ! $this->option('force')) {
            $this->error("View {$name} already exists. Use --force to overwrite it.");

            return self::FAILURE;
        }

        $files->ensureDirectoryExists(dirname($target));
        $files->put($target, Stubs::render(Stubs::get($files, 'view'), ['name' => $name]));

        $this->info("View created: {$target}");
        $this->line('Usage name: ' . $module->alias() . '::' . str_replace('/', '.', $relative));

        return self::SUCCESS;
    }
}
