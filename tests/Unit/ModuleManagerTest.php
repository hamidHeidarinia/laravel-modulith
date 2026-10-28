<?php

namespace Modulith\Tests\Unit;

use Illuminate\Filesystem\Filesystem;
use Modulith\Modules\Module;
use Modulith\Modules\ModuleManager;
use PHPUnit\Framework\TestCase;

class ModuleManagerTest extends TestCase
{
    private string $root;
    private Filesystem $files;

    protected function setUp(): void
    {
        parent::setUp();

        $this->files = new Filesystem();
        $this->root = sys_get_temp_dir() . '/modulith-manager-' . uniqid('', true);
        mkdir($this->root . '/Modules', 0777, true);
    }

    protected function tearDown(): void
    {
        $this->files->deleteDirectory($this->root);

        parent::tearDown();
    }

    private function manager(?string $modulesPath = null): ModuleManager
    {
        return new ModuleManager(
            $this->files,
            $modulesPath ?? $this->root . '/Modules',
            $this->root . '/modules_statuses.json',
        );
    }

    private function makeModule(string $name, array $meta = ['priority' => 0]): void
    {
        $dir = $this->root . '/Modules/' . $name;
        mkdir($dir, 0777, true);
        file_put_contents($dir . '/module.json', json_encode($meta));
    }

    public function test_empty_when_modules_directory_is_missing(): void
    {
        $manager = $this->manager($this->root . '/does-not-exist');

        $this->assertSame([], $manager->all());
        $this->assertSame([], $manager->enabled());
    }

    public function test_empty_when_modules_directory_has_no_modules(): void
    {
        $this->assertSame([], $this->manager()->all());
    }

    public function test_discovers_modules_that_have_module_json(): void
    {
        $this->makeModule('Blog');
        $this->makeModule('Shop');
        mkdir($this->root . '/Modules/NotAModule');   // without module.json

        $manager = $this->manager();

        $this->assertEqualsCanonicalizing(['Blog', 'Shop'], array_keys($manager->all()));
        $this->assertContainsOnlyInstancesOf(Module::class, $manager->all());
    }

    public function test_discovers_nested_modules_with_relative_slash_name(): void
    {
        $this->makeModule('TaskManager/Hamid');
        $this->makeModule('Shop/Orders/Refunds');

        $manager = $this->manager();

        $this->assertTrue($manager->has('TaskManager/Hamid'));
        $this->assertTrue($manager->has('Shop/Orders/Refunds'));
        // the intermediate directory has no module.json, so it is not a module
        $this->assertFalse($manager->has('TaskManager'));
        $this->assertFalse($manager->has('Shop'));
    }

    public function test_module_containing_nested_module_is_listed_too(): void
    {
        $this->makeModule('Shop');
        $this->makeModule('Shop/Orders');

        $this->assertEqualsCanonicalizing(['Shop', 'Shop/Orders'], array_keys($this->manager()->all()));
    }

    public function test_find_and_has(): void
    {
        $this->makeModule('Blog');
        $manager = $this->manager();

        $this->assertTrue($manager->has('Blog'));
        $this->assertSame('Blog', $manager->find('Blog')->name);
        $this->assertSame($this->root . '/Modules/Blog', $manager->find('Blog')->path);

        $this->assertFalse($manager->has('Nope'));
        $this->assertNull($manager->find('Nope'));
    }

    public function test_modules_are_sorted_by_priority(): void
    {
        $this->makeModule('Late', ['priority' => 10]);
        $this->makeModule('Default', []);               // default: 0
        $this->makeModule('Early', ['priority' => -5]);

        $this->assertSame(['Early', 'Default', 'Late'], array_keys($this->manager()->all()));
    }

    public function test_invalid_module_json_does_not_break_scan(): void
    {
        $dir = $this->root . '/Modules/Broken';
        mkdir($dir, 0777, true);
        file_put_contents($dir . '/module.json', '{ not valid json');

        $manager = $this->manager();

        $this->assertTrue($manager->has('Broken'));
        $this->assertTrue($manager->find('Broken')->enabled);
    }

    public function test_disable_marks_module_disabled_and_persists_to_status_file(): void
    {
        $this->makeModule('Blog');
        $this->makeModule('Shop');
        $manager = $this->manager();

        $manager->disable('Blog');

        $this->assertFalse($manager->find('Blog')->enabled);
        $this->assertTrue($manager->find('Shop')->enabled);
        $this->assertSame(['Shop'], array_keys($manager->enabled()));
        $this->assertSame(['Blog'], array_keys($manager->disabled()));
        $this->assertSame(['Blog'], json_decode(file_get_contents($this->root . '/modules_statuses.json'), true));
    }

    public function test_disabled_state_survives_a_new_manager_instance(): void
    {
        $this->makeModule('Blog');
        $this->manager()->disable('Blog');

        $this->assertFalse($this->manager()->find('Blog')->enabled);
    }

    public function test_disable_is_idempotent(): void
    {
        $this->makeModule('Blog');
        $manager = $this->manager();

        $manager->disable('Blog');
        $manager->disable('Blog');

        $this->assertSame(['Blog'], json_decode(file_get_contents($this->root . '/modules_statuses.json'), true));
    }

    public function test_enable_reverts_disable(): void
    {
        $this->makeModule('Blog');
        $this->makeModule('Shop');
        $manager = $this->manager();

        $manager->disable('Blog');
        $manager->disable('Shop');
        $manager->enable('Blog');

        $this->assertTrue($manager->find('Blog')->enabled);
        $this->assertFalse($manager->find('Shop')->enabled);
        $this->assertSame(['Shop'], json_decode(file_get_contents($this->root . '/modules_statuses.json'), true));
    }

    public function test_enable_on_an_already_enabled_module_is_harmless(): void
    {
        $this->makeModule('Blog');
        $manager = $this->manager();

        $manager->enable('Blog');

        $this->assertTrue($manager->find('Blog')->enabled);
    }

    public function test_nested_module_can_be_disabled_by_its_full_name(): void
    {
        $this->makeModule('TaskManager/Hamid');
        $manager = $this->manager();

        $manager->disable('TaskManager/Hamid');

        $this->assertFalse($manager->find('TaskManager/Hamid')->enabled);
    }

    public function test_modules_path_helper(): void
    {
        $manager = $this->manager();

        $this->assertSame($this->root . '/Modules', $manager->modulesPath());
        $this->assertSame($this->root . '/Modules/Blog', $manager->modulesPath('Blog'));
        $this->assertSame($this->root . '/Modules/Blog', $manager->modulesPath('/Blog'));
    }

    public function test_resolve_matches_exact_and_loose_names(): void
    {
        $this->makeModule('Blog');
        $this->makeModule('TaskManager/Hamid');
        $manager = $this->manager();

        $this->assertSame('Blog', $manager->resolve('Blog')->name);
        $this->assertSame('Blog', $manager->resolve('blog')->name);
        $this->assertSame('TaskManager/Hamid', $manager->resolve('task-manager/hamid')->name);
        $this->assertSame('TaskManager/Hamid', $manager->resolve('task_manager\\HAMID')->name);
        $this->assertSame('TaskManager/Hamid', $manager->resolve('/TaskManager/Hamid/')->name);
    }

    public function test_resolve_returns_null_for_unknown_or_empty_names(): void
    {
        $this->makeModule('Blog');
        $manager = $this->manager();

        $this->assertNull($manager->resolve('Nope'));
        $this->assertNull($manager->resolve(''));
        $this->assertNull($manager->resolve('/'));
    }

    public function test_nested_returns_modules_at_any_depth_below_the_given_module(): void
    {
        $this->makeModule('Shop');
        $this->makeModule('Shop/Orders');
        $this->makeModule('Shop/Orders/Refunds');
        $this->makeModule('ShopExtra');

        $manager = $this->manager();
        $nested = array_map(fn ($m) => $m->name, $manager->nested($manager->find('Shop')));

        $this->assertEqualsCanonicalizing(['Shop/Orders', 'Shop/Orders/Refunds'], $nested);
        $this->assertSame([], $manager->nested($manager->find('ShopExtra')));
    }

    public function test_delete_removes_directory_status_entry_and_rescans(): void
    {
        $this->makeModule('Blog');
        $this->makeModule('Shop');
        $manager = $this->manager();
        $manager->disable('Blog');

        $manager->delete($manager->find('Blog'));

        $this->assertDirectoryDoesNotExist($this->root . '/Modules/Blog');
        $this->assertFalse($manager->has('Blog'));
        $this->assertTrue($manager->has('Shop'));
        $this->assertSame([], json_decode(file_get_contents($this->root . '/modules_statuses.json'), true));
    }

    public function test_delete_prunes_empty_parents_but_never_the_modules_root(): void
    {
        $this->makeModule('Group/Only');
        $manager = $this->manager();

        $manager->delete($manager->find('Group/Only'));

        $this->assertDirectoryDoesNotExist($this->root . '/Modules/Group');
        $this->assertDirectoryExists($this->root . '/Modules');
    }

    public function test_delete_keeps_parent_that_still_has_content(): void
    {
        $this->makeModule('Group/One');
        $this->makeModule('Group/Two');
        $manager = $this->manager();

        $manager->delete($manager->find('Group/One'));

        $this->assertDirectoryExists($this->root . '/Modules/Group/Two');
    }
}
