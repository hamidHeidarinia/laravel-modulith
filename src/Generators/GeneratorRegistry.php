<?php

namespace Modular\Generators;

use Illuminate\Console\Command;
use Modular\Console\Commands\Make\MakeClassCommand;
use Modular\Console\Commands\Make\MakeConfigCommand;
use Modular\Console\Commands\Make\MakeMigrationCommand;
use Modular\Console\Commands\Make\MakeModelCommand;
use Modular\Console\Commands\Make\MakeRepositoryCommand;
use Modular\Console\Commands\Make\MakeTableMigrationCommand;
use Modular\Console\Commands\Make\MakeViewCommand;

/**
* The list of all module:make-* commands (equivalent to Laravel's own make:* commands, but inside a module).
*/
final class GeneratorRegistry
{
    /** @return GeneratorDefinition[] */
    public static function definitions(): array
    {
        $model = '{--model= : Name of the related model (default: guessed from the class name)}';

        return [
            new GeneratorDefinition('cast', 'Create a new Cast in the module', 'cast', 'app/Casts', 'Casts'),
            new GeneratorDefinition('channel', 'Create a Channel class for broadcasting', 'channel', 'app/Broadcasting', 'Broadcasting'),
            new GeneratorDefinition('class', 'Create a simple class in the module', 'class', 'app'),
            new GeneratorDefinition(
                'command', 'Create an artisan command in the module', 'command', 'app/Console/Commands', 'Console\\Commands',
                options: ['{--command= : Name of the artisan command (default: module-alias:class-name)}'],
                hint: 'Commands in this directory are registered automatically by the provider of modules created with module:make.',
            ),
            new GeneratorDefinition(
                'component', 'Create a class-based Component along with its view', 'component', 'app/View/Components', 'View\\Components',
                extra: ['stub' => 'component.view', 'path' => 'resources/views/components/{path}.blade.php'],
            ),
            new GeneratorDefinition(
                'controller', 'Create a controller in the module', 'controller.plain', 'app/Http/Controllers', 'Http\\Controllers', 'Controller',
                options: [
                    '{--api : API controller (without create/edit)}',
                    '{--invokable : Single-method controller with __invoke}',
                    '{--resource : Resource controller with all methods}',
                ],
                variants: [
                    'invokable' => ['stub' => 'controller.invokable'],
                    'api' => ['stub' => 'controller.api'],
                    'resource' => ['stub' => 'controller.resource'],
                ],
            ),
            new GeneratorDefinition('enum', 'Create a new Enum in the module', 'enum', 'app/Enums', 'Enums'),
            new GeneratorDefinition('event', 'Create a new Event in the module', 'event', 'app/Events', 'Events'),
            new GeneratorDefinition('exception', 'Create an Exception class in the module', 'exception', 'app/Exceptions', 'Exceptions'),
            new GeneratorDefinition(
                'factory', 'Create a model Factory in the module', 'factory', 'database/factories', 'Database\\Factories', 'Factory',
                options: [$model],
            ),
            new GeneratorDefinition('interface', 'Create an Interface in the module', 'interface', 'app/Interfaces', 'Interfaces'),
            new GeneratorDefinition('job', 'Create a queue Job in the module', 'job', 'app/Jobs', 'Jobs'),
            new GeneratorDefinition('job-middleware', 'Create a Job Middleware in the module', 'job-middleware', 'app/Jobs/Middleware', 'Jobs\\Middleware'),
            new GeneratorDefinition('listener', 'Create a Listener in the module', 'listener', 'app/Listeners', 'Listeners'),
            new GeneratorDefinition(
                'mail', 'Create a Mailable along with its view', 'mail', 'app/Mail', 'Mail',
                extra: ['stub' => 'mail.view', 'path' => 'resources/views/mail/{path}.blade.php'],
            ),
            new GeneratorDefinition(
                'middleware', 'Create a Middleware in the module', 'middleware', 'app/Http/Middleware', 'Http\\Middleware',
                hint: 'To use it, register the middleware in the module provider or in bootstrap/app.php.',
            ),
            new GeneratorDefinition('model', 'Create an Eloquent model in the module', 'model', 'app/Models', 'Models', options: [
                '{--m|migration : Create the model migration}',
                '{--f|factory : Create the model factory}',
                '{--s|seeder : Create the model seeder}',
                '{--c|controller : Create the model resource controller}',
                '{--p|policy : Create the model policy}',
                '{--a|all : Create the migration, factory, seeder, controller and policy}',
            ]),
            new GeneratorDefinition('notification', 'Create a Notification in the module', 'notification', 'app/Notifications', 'Notifications'),
            new GeneratorDefinition('observer', 'Create a model Observer in the module', 'observer', 'app/Observers', 'Observers', 'Observer', options: [$model]),
            new GeneratorDefinition(
                'policy', 'Create a Policy in the module', 'policy', 'app/Policies', 'Policies', 'Policy',
                options: [$model],
                variants: ['model' => ['stub' => 'policy.model']],
            ),
            new GeneratorDefinition(
                'provider', 'Create an additional Service Provider in the module', 'provider', 'app/Providers', 'Providers', 'ServiceProvider',
                hint: 'This provider is not registered automatically; register it in register() or boot() of the module\'s main provider.',
            ),
            new GeneratorDefinition('request', 'Create a Form Request in the module', 'request', 'app/Http/Requests', 'Http\\Requests', 'Request'),
            new GeneratorDefinition('resource', 'Create an API Resource in the module', 'resource', 'app/Http/Resources', 'Http\\Resources'),
            new GeneratorDefinition('rule', 'Create a Validation Rule in the module', 'rule', 'app/Rules', 'Rules'),
            new GeneratorDefinition('scope', 'Create a Global Scope in the module', 'scope', 'app/Models/Scopes', 'Models\\Scopes'),
            new GeneratorDefinition(
                'service', 'Create a Service in the module', 'service', 'app/Services', 'Services', 'Service',
                options: ['{--repository : Inject the module\'s Repository Interface (must have been created beforehand with module:make-repository)}'],
                variants: ['repository' => ['stub' => 'service.repository']],
            ),
            new GeneratorDefinition('seeder', 'Create a Seeder in the module', 'seeder', 'database/seeders', 'Database\\Seeders', 'Seeder'),
            new GeneratorDefinition(
                'test', 'Create a test class in the module', 'test.feature', 'tests/Feature', 'Tests\\Feature', 'Test',
                options: ['{--unit : Create a Unit test instead of a Feature test}'],
                variants: ['unit' => ['stub' => 'test.unit', 'dir' => 'tests/Unit', 'namespace' => 'Tests\\Unit']],
            ),
            new GeneratorDefinition('trait', 'Create a Trait in the module', 'trait', 'app/Traits', 'Traits'),
        ];
    }

    /**
     * Ready-made migrations (equivalent to Laravel's make:*-table).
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
     * All generator commands (as instances, since the signature is built from data).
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