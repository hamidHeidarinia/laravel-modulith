<?php

namespace Modulith\Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Modulith\Support\PhpunitRunner;
use Modulith\Tests\TestCase;

class ModuleTestCommandTest extends TestCase
{
    private object $runner;

    protected function setUp(): void
    {
        parent::setUp();

        $this->runner = new class extends PhpunitRunner {
            public array $calls = [];
            public int $exit = 0;

            public function run(string $path, array $options = []): int
            {
                $this->calls[] = [$path, $options];

                return $this->exit;
            }
        };

        $this->app->instance(PhpunitRunner::class, $this->runner);
    }

    private function moduleWithTests(string $name): void
    {
        $this->createBareModule($name);
        mkdir($this->modulePath("{$name}/tests"), 0777, true);
    }

    public function test_runs_tests_of_the_given_module(): void
    {
        $this->moduleWithTests('Blog');
        $this->moduleWithTests('Shop');

        $exit = Artisan::call('module:test', ['module' => 'Blog', '--filter' => 'PostTest']);

        $this->assertSame(0, $exit);
        $this->assertCount(1, $this->runner->calls);
        $this->assertSame($this->modulePath('Blog/tests'), $this->runner->calls[0][0]);
        $this->assertSame('PostTest', $this->runner->calls[0][1]['--filter']);
    }

    public function test_without_argument_runs_all_enabled_modules_with_tests(): void
    {
        $this->moduleWithTests('Blog');
        $this->moduleWithTests('Shop');
        $this->createBareModule('NoTests');
        $this->manager()->disable('Shop');

        Artisan::call('module:test');

        $this->assertSame([$this->modulePath('Blog/tests')], array_column($this->runner->calls, 0));
    }

    public function test_failure_exit_code_is_propagated(): void
    {
        $this->moduleWithTests('Blog');
        $this->runner->exit = 1;

        $this->assertSame(1, Artisan::call('module:test', ['module' => 'Blog']));
    }

    public function test_stop_on_failure_stops_after_first_failing_module(): void
    {
        $this->moduleWithTests('Blog');
        $this->moduleWithTests('Shop');
        $this->runner->exit = 1;

        Artisan::call('module:test', ['--stop-on-failure' => true]);

        $this->assertCount(1, $this->runner->calls);
        $this->assertTrue($this->runner->calls[0][1]['--stop-on-failure']);
    }

    public function test_warns_when_no_tests_directory_exists(): void
    {
        $this->createBareModule('Blog');

        $exit = Artisan::call('module:test', ['module' => 'Blog']);

        $this->assertSame(0, $exit);
        $this->assertSame([], $this->runner->calls);
        $this->assertStringContainsString('No tests directory', Artisan::output());
    }

    public function test_unknown_module_fails(): void
    {
        $this->assertSame(1, Artisan::call('module:test', ['module' => 'Ghost']));
    }
}
