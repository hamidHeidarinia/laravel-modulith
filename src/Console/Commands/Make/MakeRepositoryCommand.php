<?php

namespace Modulith\Console\Commands\Make;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;
use Modulith\Console\Concerns\InteractsWithModules;
use Modulith\Modules\ModuleManager;
use Modulith\Support\NameParser;
use Modulith\Support\Stubs;

/**
 * Creates a repository interface and its implementation:
 *   app/Repositories/Contracts/{Name}RepositoryInterface.php
 *   app/Repositories/{Name}Repository.php
 *
 * The interface is bound to the implementation automatically by the module provider.
 */
class MakeRepositoryCommand extends Command
{
    use InteractsWithModules;

    protected $signature = 'module:make-repository {module : Module name, e.g. Order}
                            {name : Entity name, e.g. Order (may include sub-directories, e.g. Admin/Report)}
                            {--model= : Model name (default: the entity name)}
                            {--force : Overwrite if it already exists}';

    protected $description = 'Create a repository and its interface in a module';

    public function handle(Filesystem $files, ModuleManager $manager): int
    {
        $module = $this->resolveModuleOrFail($manager, $this->argument('module'));

        if ($module === null) {
            return self::FAILURE;
        }

        $parsed = NameParser::parse((string) $this->argument('name'));

        if ($parsed === null) {
            $this->error('Invalid name; each segment must start with a letter and contain only letters, numbers or underscores.');

            return self::FAILURE;
        }

        $dirs = $parsed['dirs'];
        $class = $parsed['class'];

        $entity = str_ends_with($class, 'Repository') ? Str::beforeLast($class, 'Repository') : $class;
        $entity = $entity === '' ? $class : $entity;
        $model = (string) ($this->option('model') ?: $entity);

        $interface = $entity . 'RepositoryInterface';
        $concrete = $entity . 'Repository';

        $subPath = $dirs === [] ? '' : '/' . implode('/', $dirs);
        $subNamespace = $dirs === [] ? '' : '\\' . implode('\\', $dirs);

        $interfaceTarget = $module->path . '/app/Repositories/Contracts' . $subPath . '/' . $interface . '.php';
        $concreteTarget = $module->path . '/app/Repositories' . $subPath . '/' . $concrete . '.php';

        if (! $this->option('force')) {
            foreach ([$interfaceTarget, $concreteTarget] as $target) {
                if ($files->exists($target)) {
                    $this->error(basename($target, '.php') . ' already exists. Use --force to overwrite it.');

                    return self::FAILURE;
                }
            }
        }

        $moduleNamespace = 'Modules\\' . $module->namespacePath();
        $interfaceNamespace = $moduleNamespace . '\\Repositories\\Contracts' . $subNamespace;

        $replacements = [
            'moduleNamespace' => $moduleNamespace,
            'interfaceNamespace' => $interfaceNamespace,
            'namespace' => $moduleNamespace . '\\Repositories' . $subNamespace,
            'interface' => $interface,
            'class' => $concrete,
            'model' => $model,
            'modelVariable' => lcfirst($model),
        ];

        foreach ([
            [$interfaceTarget, 'repository.interface', $interface],
            [$concreteTarget, 'repository', $concrete],
        ] as [$target, $stub, $label]) {
            $files->ensureDirectoryExists(dirname($target));
            $files->put($target, Stubs::render(Stubs::get($files, $stub), $replacements));
            $this->info("{$label} created: {$target}");
        }

        $this->line('The module provider binds the interface to the repository automatically.');

        return self::SUCCESS;
    }
}
