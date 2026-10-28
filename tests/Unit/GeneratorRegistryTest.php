<?php

namespace Modulith\Tests\Unit;

use Modulith\Generators\GeneratorRegistry;
use Modulith\Support\Stubs;
use PHPUnit\Framework\TestCase;

class GeneratorRegistryTest extends TestCase
{
    public function test_every_definition_has_existing_stubs(): void
    {
        foreach (GeneratorRegistry::definitions() as $definition) {
            $names = [$definition->stub];

            foreach ($definition->variants as $variant) {
                if (isset($variant['stub'])) {
                    $names[] = $variant['stub'];
                }
            }

            if ($definition->extra !== null) {
                $names[] = $definition->extra['stub'];
            }

            foreach ($names as $name) {
                $this->assertFileExists(Stubs::packagePath($name), "stub {$name} for {$definition->name} does not exist");
            }
        }
    }

    public function test_table_migration_stubs_and_other_stubs_exist(): void
    {
        foreach (GeneratorRegistry::tableMigrations() as $name => $meta) {
            $this->assertFileExists(Stubs::packagePath($meta['stub']), $name);
        }

        foreach (['migration.create', 'migration.update', 'migration.blank', 'view', 'config'] as $stub) {
            $this->assertFileExists(Stubs::packagePath($stub), $stub);
        }
    }

    public function test_command_names_are_unique_and_prefixed(): void
    {
        $names = array_map(fn ($c) => $c->getName(), GeneratorRegistry::commands());

        $this->assertSame($names, array_values(array_unique($names)));

        foreach ($names as $name) {
            $this->assertStringStartsWith('module:make-', $name);
        }
    }

    public function test_it_covers_all_laravel_make_commands_that_make_sense_in_a_module(): void
    {
        $expected = [
            'cache-table', 'cast', 'channel', 'class', 'command', 'component', 'config', 'controller', 'enum',
            'event', 'exception', 'factory', 'interface', 'job', 'job-middleware', 'listener', 'mail', 'middleware',
            'migration', 'model', 'notification', 'notifications-table', 'observer', 'policy', 'provider',
            'queue-batches-table', 'queue-failed-table', 'queue-table', 'request', 'resource', 'rule', 'scope',
            'seeder', 'service', 'repository', 'session-table', 'test', 'trait', 'view',
        ];

        $actual = array_map(fn ($c) => substr($c->getName(), strlen('module:make-')), GeneratorRegistry::commands());

        $this->assertEqualsCanonicalizing($expected, $actual);
    }
}
