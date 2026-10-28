<?php

namespace Modulith\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Modulith\Console\Concerns\InteractsWithModules;
use Modulith\Modules\Module;
use Modulith\Modules\ModuleManager;
use Modulith\Support\ComposerRunner;

class ModuleDeleteCommand extends Command
{
    use InteractsWithModules;

    protected $signature = 'module:delete {name : Module name, e.g. Blog or TaskManager/Hamid}
                            {--force : Delete without asking for confirmation}
                            {--with-nested : Also delete modules nested inside this module}';

    protected $description = 'Permanently delete a module: its files, PSR-4 mappings and status entry';

    public function handle(Filesystem $files, ModuleManager $manager): int
    {
        $module = $this->resolveModuleOrFail($manager, $this->argument('name'));

        if ($module === null) {
            return self::FAILURE;
        }

        $nested = $manager->nested($module);

        if ($nested !== [] && ! $this->option('with-nested')) {
            $this->error("Module {$module->name} contains nested modules: " . implode(', ', array_map(fn (Module $m) => $m->name, $nested)));
            $this->line('Delete them first, or pass --with-nested to delete everything at once.');

            return self::FAILURE;
        }

        if (! $this->option('force') && ! $this->confirm($this->confirmationQuestion($module, $nested), false)) {
            $this->line('Aborted. Nothing was deleted.');

            return self::FAILURE;
        }

        // Deepest modules first, the requested module last.
        usort($nested, fn (Module $a, Module $b) => count($b->segments()) <=> count($a->segments()));
        $targets = [...$nested, $module];

        $this->unregisterAutoload($files, $targets);

        foreach ($targets as $target) {
            $manager->delete($target);
        }

        foreach ($targets as $target) {
            $this->info("Module {$target->name} was deleted.");
        }

        $this->line('Running composer dump-autoload ...');
        $this->laravel->make(ComposerRunner::class)->dumpAutoload(base_path());

        return self::SUCCESS;
    }

    protected function confirmationQuestion(Module $module, array $nested): string
    {
        $question = "Permanently delete module {$module->name} ({$module->path})? This cannot be undone.";

        if ($nested !== []) {
            $question = "Permanently delete module {$module->name} and its " . count($nested) . " nested module(s)? This cannot be undone.";
        }

        return $question;
    }

    /**
     * Removes the PSR-4 mappings that module:make added to the project's composer.json.
     *
     * @param Module[] $modules
     */
    protected function unregisterAutoload(Filesystem $files, array $modules): void
    {
        $composerPath = base_path('composer.json');

        if (! $files->exists($composerPath)) {
            $this->warn('The project composer.json was not found; remove the PSR-4 mappings manually.');

            return;
        }

        $json = json_decode($files->get($composerPath), true);

        if (! is_array($json)) {
            $this->warn('The project composer.json could not be parsed; remove the PSR-4 mappings manually.');

            return;
        }

        foreach ($modules as $module) {
            $namespace = 'Modules\\' . $module->namespacePath() . '\\';

            foreach ([$namespace, $namespace . 'Database\\Factories\\', $namespace . 'Database\\Seeders\\'] as $key) {
                unset($json['autoload']['psr-4'][$key]);
            }
        }

        // An empty PHP array would be written as [] instead of {}, which Composer rejects.
        if (isset($json['autoload']['psr-4']) && $json['autoload']['psr-4'] === []) {
            $json['autoload']['psr-4'] = new \stdClass();
        }

        $files->put(
            $composerPath,
            json_encode($json, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "\n"
        );
    }
}
