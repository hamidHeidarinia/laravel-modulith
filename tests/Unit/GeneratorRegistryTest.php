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

}
