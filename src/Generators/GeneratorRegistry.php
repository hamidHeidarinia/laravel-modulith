<?php

namespace Modulith\Generators;

use Illuminate\Console\Command;
use Modulith\Console\Commands\Make\MakeClassCommand;
use Modulith\Console\Commands\Make\MakeConfigCommand;
use Modulith\Console\Commands\Make\MakeMigrationCommand;
use Modulith\Console\Commands\Make\MakeModelCommand;
use Modulith\Console\Commands\Make\MakeRepositoryCommand;
use Modulith\Console\Commands\Make\MakeTableMigrationCommand;
use Modulith\Console\Commands\Make\MakeViewCommand;

/**
 * Registry of all module:make-* commands (module-aware equivalents of Laravel's make:* commands).
 */
final class GeneratorRegistry
{
    /** @return GeneratorDefinition[] */
    public static function definitions(): array
    {
        $model = '{--model= : Related model name (default: guessed from the class name)}';

        return [
            new GeneratorDefinition('cast', 'Create a new cast in a module', 'cast', 'app/Casts', 'Casts'),
            new GeneratorDefinition('channel', 'Create a broadcasting channel class in a module', 'channel', 'app/Broadcasting', 'Broadcasting'),
            new GeneratorDefinition('class', 'Create a plain class in a module', 'class', 'app'),
            new GeneratorDefinition(
                'command', 'Create an Artisan command in a module', 'command', 'app/Console/Commands', 'Console\\Commands',
                options: ['{--command= : Artisan command name (default: module-alias:class-name)}'],
                hint: 'Commands in this directory are registered automatically by the provider of modules created with module:make.',
            ),
            new GeneratorDefinition(
                'component', 'Create a class-based component together with its view', 'component', 'app/View/Components', 'View\\Components',
                extra: ['stub' => 'component.view', 'path' => 'resources/views/components/{path}.blade.php'],
            ),
            new GeneratorDefinition(
                'controller', 'Create a controller in a module', 'controller.plain', 'app/Http/Controllers', 'Http\\Controllers', 'Controller',
                options: [
                    '{--api : API controller (without create/edit)}',
                    '{--invokable : Single-action controller with __invoke}',
                    '{--resource : Resource controller with all methods}',
                ],
                variants: [
                    'invokable' => ['stub' => 'controller.invokable'],
                    'api' => ['stub' => 'controller.api'],
                    'resource' => ['stub' => 'controller.resource'],
                ],
            ),
            new GeneratorDefinition('enum', 'Create a new enum in a module', 'enum', 'app/Enums', 'Enums'),
            new GeneratorDefinition('event', 'Create a new event in a module', 'event', 'app/Events', 'Events'),
            new GeneratorDefinition('exception', 'Create an exception class in a module', 'exception', 'app/Exceptions', 'Exceptions'),
            new GeneratorDefinition(
                'factory', 'Create a model factory in a module', 'factory', 'database/factories', 'Database\\Factories', 'Factory',
                options: [$model],
            ),
            new GeneratorDefinition('interface', 'Create an interface in a module', 'interface', 'app/Interfaces', 'Interfaces'),
            new GeneratorDefinition('job', 'Create a queued job in a module', 'job', 'app/Jobs', 'Jobs'),
            new GeneratorDefinition('job-middleware', 'Create a job middleware in a module', 'job-middleware', 'app/Jobs/Middleware', 'Jobs\\Middleware'),
            new GeneratorDefinition('listener', 'Create an event listener in a module', 'listener', 'app/Listeners', 'Listeners'),
            new GeneratorDefinition(
                'mail', 'Create a mailable together with its view', 'mail', 'app/Mail', 'Mail',
                extra: ['stub' => 'mail.view', 'path' => 'resources/views/mail/{path}.blade.php'],
            ),
            new GeneratorDefinition(
                'middleware', 'Create a middleware in a module', 'middleware', 'app/Http/Middleware', 'Http\\Middleware',
                hint: 'To use it, register the middleware in the module provider or in bootstrap/app.php.',
            ),
            new GeneratorDefinition('model', 'Create an Eloquent model in a module', 'model', 'app/Models', 'Models', options: [
                '{--m|migration : Create a migration for the model}',
                '{--f|factory : Create a factory for the model}',
                '{--s|seeder : Create a seeder for the model}',
                '{--c|controller : Create a resource controller for the model}',
                '{--p|policy : Create a policy for the model}',
                '{--a|all : Create a migration, factory, seeder, controller and policy}',
            ]),
            new GeneratorDefinition('notification', 'Create a notification in a module', 'notification', 'app/Notifications', 'Notifications'),
            new GeneratorDefinition('observer', 'Create a model observer in a module', 'observer', 'app/Observers', 'Observers', 'Observer', options: [$model]),
            new GeneratorDefinition(
                'policy', 'Create a policy in a module', 'policy', 'app/Policies', 'Policies', 'Policy',
                options: [$model],
                variants: ['model' => ['stub' => 'policy.model']],
            ),
            new GeneratorDefinition(
                'provider', 'Create an additional service provider in a module', 'provider', 'app/Providers', 'Providers', 'ServiceProvider',
                hint: 'This provider is not registered automatically; register it in register() or boot() of the main module provider.',
            ),
            new GeneratorDefinition('request', 'Create a form request in a module', 'request', 'app/Http/Requests', 'Http\\Requests', 'Request'),
            new GeneratorDefinition('resource', 'Create an API resource in a module', 'resource', 'app/Http/Resources', 'Http\\Resources'),
            new GeneratorDefinition('rule', 'Create a validation rule in a module', 'rule', 'app/Rules', 'Rules'),
            new GeneratorDefinition('scope', 'Create a global scope in a module', 'scope', 'app/Models/Scopes', 'Models\\Scopes'),
            new GeneratorDefinition(
                'service', 'Create a service class in a module', 'service', 'app/Services', 'Services', 'Service',
                options: ['{--repository : Inject the repository interface of the module (create it first with module:make-repository)}'],
                variants: ['repository' => ['stub' => 'service.repository']],
            ),
            new GeneratorDefinition('seeder', 'Create a seeder in a module', 'seeder', 'database/seeders', 'Database\\Seeders', 'Seeder'),
            new GeneratorDefinition(
                'test', 'Create a test class in a module', 'test.feature', 'tests/Feature', 'Tests\\Feature', 'Test',
                options: ['{--unit : Create a Unit test instead of a Feature test}'],
                variants: ['unit' => ['stub' => 'test.unit', 'dir' => 'tests/Unit', 'namespace' => 'Tests\\Unit']],
            ),
            new GeneratorDefinition('trait', 'Create a trait in a module', 'trait', 'app/Traits', 'Traits'),
        ];
    }

    /**
     * Ready-made table migrations (equivalents of Laravel's make:*-table commands).
     *
     * @return array<string, array{description: string, stub: string, migration: string}>
     */
    public static function tableMigrations(): array
    {
        return [
            'cache-table' => ['description' => 'Create the cache table migration', 'stub' => 'migration.cache', 'migration' => 'create_cache_table'],
            'notifications-table' => ['description' => 'Create the notifications table migration', 'stub' => 'migration.notifications', 'migration' => 'create_notifications_table'],
            'queue-table' => ['description' => 'Create the jobs table migration', 'stub' => 'migration.jobs', 'migration' => 'create_jobs_table'],
            'queue-batches-table' => ['description' => 'Create the job_batches table migration', 'stub' => 'migration.job-batches', 'migration' => 'create_job_batches_table'],
            'queue-failed-table' => ['description' => 'Create the failed_jobs table migration', 'stub' => 'migration.failed-jobs', 'migration' => 'create_failed_jobs_table'],
            'session-table' => ['description' => 'Create the sessions table migration', 'stub' => 'migration.sessions', 'migration' => 'create_sessions_table'],
        ];
    }

    /**
     * All generator commands (as instances, because their signature is built from data).
     *
     * @return Command[]
     */
    public static function commands(): array
    {
        $commands = [];

        foreach (self::definitions() as $definition) {
            $commands[] = $definition->name === 'model'
                ? new MakeModelCommand($definition)
                : new MakeClassCommand($definition);
        }

        foreach (self::tableMigrations() as $name => $meta) {
            $commands[] = new MakeTableMigrationCommand(
                'module:make-' . $name,
                $meta['description'],
                $meta['stub'],
                $meta['migration'],
            );
        }

        $commands[] = new MakeRepositoryCommand();
        $commands[] = new MakeMigrationCommand();
        $commands[] = new MakeViewCommand();
        $commands[] = new MakeConfigCommand();

        return $commands;
    }
}
