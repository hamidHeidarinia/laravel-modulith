<?php

namespace Modular\Console\Commands\Make;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;
use Modular\Console\Concerns\InteractsWithModules;
use Modular\Generators\GeneratorDefinition;
use Modular\Modules\ModuleManager;
use Modular\Support\NameParser;
use Modular\Support\Stubs;

/**
* Generic command for creating a class inside a module; the behavior of each command
* (module:make-controller, etc.) comes from GeneratorDefinition.
*/
class MakeClassCommand extends Command
{
    use InteractsWithModules;

    public function __construct(protected GeneratorDefinition $generator)
    {
        $this->signature = $generator->signature();
        $this->description = $generator->description;

        parent::__construct();
    }

    public function handle(Filesystem $files, ModuleManager $manager): int
    {
        $module = $this->resolveModuleOrFail($manager, $this->argument('module'));

        if ($module === null) {
            return self::FAILURE;
        }

        $parsed = NameParser::parse((string) $this->argument('name'));

        if ($parsed === null) {
            $this->error('The name is invalid.');
            $this->line('Each segment must start with a letter and contain only letters, numbers, or underscores; for a subdirectory use /, e.g. Admin/Post.');

            return self::FAILURE;
        }

        $g = $this->generator;
        $variant = $this->activeVariant();
        $stub = $variant['stub'] ?? $g->stub;
        $dir = $variant['dir'] ?? $g->dir;
        $namespace = $variant['namespace'] ?? $g->namespace;

        $dirs = $parsed['dirs'];
        $class = $parsed['class'];

        if ($g->suffix !== '' && ! str_ends_with($class, $g->suffix)) {
            $class .= $g->suffix;
        }

        $relativeDir = trim($dir . '/' . implode('/', $dirs), '/');
        $target = $module->path . '/' . $relativeDir . '/' . $class . '.php';

        if ($files->exists($target) && ! $this->option('force')) {
                $this->error("{$class} already exists. Use --force to overwrite it.");

            return self::FAILURE;
        }

        $moduleNamespace = 'Modules\\' . $module->namespacePath();
        $fullNamespace = $moduleNamespace
            . ($namespace !== '' ? '\\' . $namespace : '')
            . ($dirs !== [] ? '\\' . implode('\\', $dirs) : '');

        $base = $g->suffix !== '' ? Str::beforeLast($class, $g->suffix) : $class;
        $base = $base === '' ? $class : $base;
        $model = ($this->input->hasOption('model') && $this->option('model')) ? (string) $this->option('model') : $base;

        $extraPath = null;
        $view = '';

        if ($g->extra !== null) {
            $pathToken = implode('/', array_map(fn (string $s) => Str::kebab($s), [...$dirs, $class]));
            $extraPath = str_replace('{path}', $pathToken, $g->extra['path']);

            $inner = Str::between($extraPath, 'resources/views/', '.blade.php');
            $view = $module->alias() . '::' . str_replace('/', '.', $inner);
        }

        $command = ($this->input->hasOption('command') && $this->option('command'))
            ? (string) $this->option('command')
            : $module->alias() . ':' . Str::kebab($class);

        $replacements = [
            'namespace' => $fullNamespace,
            'class' => $class,
            'model' => $model,
            'modelVariable' => lcfirst($model),
            'moduleNamespace' => $moduleNamespace,
            'module' => $module->shortName(),
            'alias' => $module->alias(),
            'command' => $command,
            'view' => $view,
        ];

        $files->ensureDirectoryExists(dirname($target));
        $files->put($target, Stubs::render(Stubs::get($files, $stub), $replacements));

        $this->info("{$class} was created: {$target}");

        if ($extraPath !== null) {
            $extraTarget = $module->path . '/' . $extraPath;

            if (! $files->exists($extraTarget) || $this->option('force')) {
                $files->ensureDirectoryExists(dirname($extraTarget));
                $files->put($extraTarget, Stubs::render(Stubs::get($files, $g->extra['stub']), $replacements));
                $this->info("The view file was created: {$extraTarget}");
            }
        }

        if ($g->hint !== '') {
            $this->line($g->hint);
        }

        return self::SUCCESS;
    }

    /**
     * @return array{stub?: string, dir?: string, namespace?: string}
     */
    protected function activeVariant(): array
    {
        foreach ($this->generator->variants as $option => $override) {
            if ($this->input->hasOption($option) && $this->option($option)) {
                return $override;
            }
        }

        return [];
    }
}
