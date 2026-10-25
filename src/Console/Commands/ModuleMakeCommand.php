<?php

namespace Modular\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;
use Modular\Modules\ModuleManager;

class ModuleMakeCommand extends Command
{
    protected $signature = 'module:make {name : Module name; for a nested module use /, e.g. ArticleManagement/category}
                            {--force : Overwrite if it already exists}
                            {--repository : Create a Repository and its Interface (app/Repositories)}';

    protected $description = 'Create the skeleton of a new module (nested modules are supported as well)';

    public function handle(Filesystem $files, ModuleManager $manager): int
    {
        $segments = $this->parseSegments($this->argument('name'));

        if ($segments === null) {
            return self::FAILURE;
        }

        $name = implode('/', $segments);           // "ArticleManagement/category"
        $shortName = end($segments);                 // "category"
        $namespacePath = implode('\\', $segments);    // "ArticleManagement\category"  (single backslash, for php files)
        $namespacePathJson = implode('\\\\', $segments); // "ArticleManagement\\category" (double backslash, for json files)
        $kebabSegments = array_map(fn ($s) => Str::kebab($s), $segments);
        $moduleAlias = implode('-', $kebabSegments);      // "article-management-category"
        $moduleRoute = implode('/', $kebabSegments);      // "article-management/category"
        $moduleRouteName = implode('.', $kebabSegments);  // "article-management.category"

        $base = $manager->modulesPath($name);

        if ($files->isDirectory($base) && ! $this->option('force')) {
            $this->error("Module {$name} already exists. Use --force to overwrite it.");
            return self::FAILURE;
        }

        $stub = __DIR__ . '/../../../stubs/module';

        $files->copyDirectory($stub, $base);

        $this->renamePlaceholders($files, $base, $shortName);
        $this->replaceInFiles($files, $base, [
            '{{ ModuleName }}' => $shortName,
            '{{ ModuleNamespace }}' => $namespacePath,
            '{{ ModuleNamespaceJson }}' => $namespacePathJson,
            '{{ module-name }}' => $moduleAlias,
            '{{ module-route }}' => $moduleRoute,
            '{{ module-route-name }}' => $moduleRouteName,
        ]);
        $this->registerAutoload($files, $name, $namespacePath, $manager);

        $manager->scan();
        $optionalStatus = $this->generateOptionalParts($name, $shortName);

        $this->info("Module {$name} was created successfully at: {$base}");
        $this->line('Running composer dump-autoload ...');
        $this->runComposerDumpAutoload();

        $this->newLine();
        $this->line('To view the list of modules:');
        $this->line('  ./vendor/bin/sail artisan module:list  (or php artisan module:list)');

        return $optionalStatus;
    }

    /**
     * Creates the optional part (--repository) using the module:make-repository command.
     */
    protected function generateOptionalParts(string $name, string $shortName): int
    {
        if (! $this->option('repository')) {
            return self::SUCCESS;
        }

        $status = $this->call('module:make-repository', [
            'module' => $name,
            'name' => $shortName,
            '--force' => true,
        ]);

        return $status === self::SUCCESS ? self::SUCCESS : self::FAILURE;
    }

    /**
     * Splits the name by / into segments and validates each segment.
     * Example: "ArticleManagement/category" -> ['ArticleManagement', 'category']
     */
    protected function parseSegments(string $raw): ?array
    {
        $raw = str_replace('\\', '/', $raw);
        $parts = array_values(array_filter(explode('/', $raw), fn ($p) => trim($p) !== ''));

        if (empty($parts)) {
            $this->error('The module name cannot be empty.');
            return null;
        }

        foreach ($parts as $part) {
            if (! preg_match('/^[A-Za-z][A-Za-z0-9_-]*$/', $part)) {
                $this->error("The segment \"{$part}\" of the module name is invalid.");
                $this->line('Each segment must start with a letter and contain only letters, numbers, hyphens, or underscores.');
                $this->line('For a nested module use /, e.g.: ArticleManagement/category');
                return null;
            }
        }

        return array_map(fn ($p) => Str::studly($p), $parts);
    }

    /**
     * Adds the new module's PSR-4 mapping to the main project's composer.json
     * so that Laravel can find the classes without needing a separate composer.json in each module.
     */
    protected function registerAutoload(Filesystem $files, string $name, string $namespacePath, ModuleManager $manager): void
    {
        $composerPath = base_path('composer.json');

        if (! $files->exists($composerPath)) {
            $this->warn('The project composer.json was not found; you need to add psr-4 manually.');
            return;
        }

        $json = json_decode($files->get($composerPath), true);

        $modulesPath = config('modular.modules_path', 'Modules');
        $root = "{$modulesPath}/{$name}";

        // Since we use json_encode to write the file, there is no need to manually escape backslashes.
        $json['autoload']['psr-4']["Modules\\{$namespacePath}\\"] = "{$root}/app/";
        $json['autoload']['psr-4']["Modules\\{$namespacePath}\\Database\\Factories\\"] = "{$root}/database/factories/";
        $json['autoload']['psr-4']["Modules\\{$namespacePath}\\Database\\Seeders\\"] = "{$root}/database/seeders/";

        $files->put(
            $composerPath,
            json_encode($json, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "\n"
        );
    }

    protected function runComposerDumpAutoload(): void
    {
        $process = proc_open(
            'composer dump-autoload',
            [1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
            $pipes,
            base_path()
        );

        if (is_resource($process)) {
            fclose($pipes[1]);
            fclose($pipes[2]);
            proc_close($process);
        }
    }

    protected function renamePlaceholders(Filesystem $files, string $base, string $shortName): void
    {
        // app/Providers/ModuleServiceProvider.php -> app/Providers/{ShortName}ServiceProvider.php
        $providerOld = $base . '/app/Providers/ModuleServiceProvider.php';
        $providerNew = $base . "/app/Providers/{$shortName}ServiceProvider.php";
        if ($files->exists($providerOld)) {
            $files->move($providerOld, $providerNew);
        }

        // Any file that has {{ ModuleName }} in its name (controller, model, factory, seeder, test) gets renamed
        foreach ($files->allFiles($base) as $file) {
            $path = $file->getPathname();
            if (str_contains($path, '{{ ModuleName }}')) {
                $newPath = str_replace('{{ ModuleName }}', $shortName, $path);
                $files->move($path, $newPath);
            }
        }
    }

    protected function replaceInFiles(Filesystem $files, string $base, array $replacements): void
    {
        foreach ($files->allFiles($base) as $file) {
            $path = $file->getPathname();
            $contents = $files->get($path);

            $contents = str_replace(array_keys($replacements), array_values($replacements), $contents);

            $files->put($path, $contents);
        }
    }
}