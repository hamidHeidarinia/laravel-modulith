<?php

namespace Modulith\Tests\Feature\Generators;

use Illuminate\Support\Facades\Artisan;
use Modulith\Tests\TestCase;

class MakeRepositoryCommandTest extends TestCase
{
    private function assertValidPhp(string $file): string
    {
        $this->assertFileExists($file);
        $code = file_get_contents($file);
        $this->assertDoesNotMatchRegularExpression('/\{\{ ?[A-Za-z]+ ?\}\}/', $code);
        token_get_all($code, TOKEN_PARSE);
        $this->addToAssertionCount(1);

        return $code;
    }

    public function test_it_creates_interface_and_implementation(): void
    {
        $this->createBareModule('Order');

        $exit = Artisan::call('module:make-repository', ['module' => 'Order', 'name' => 'Order']);

        $this->assertSame(0, $exit, Artisan::output());

        $interface = $this->assertValidPhp($this->modulePath('Order/app/Repositories/Contracts/OrderRepositoryInterface.php'));
        $this->assertStringContainsString('namespace Modules\\Order\\Repositories\\Contracts;', $interface);
        $this->assertStringContainsString('interface OrderRepositoryInterface', $interface);
        $this->assertStringContainsString('use Modules\\Order\\Models\\Order;', $interface);

        $concrete = $this->assertValidPhp($this->modulePath('Order/app/Repositories/OrderRepository.php'));
        $this->assertStringContainsString('namespace Modules\\Order\\Repositories;', $concrete);
        $this->assertStringContainsString('use Modules\\Order\\Repositories\\Contracts\\OrderRepositoryInterface;', $concrete);
        $this->assertStringContainsString('class OrderRepository implements OrderRepositoryInterface', $concrete);
        $this->assertStringContainsString('protected Order $model', $concrete);
    }

    public function test_repository_suffix_in_name_is_not_duplicated(): void
    {
        $this->createBareModule('Order');

        Artisan::call('module:make-repository', ['module' => 'Order', 'name' => 'OrderRepository']);

        $this->assertFileExists($this->modulePath('Order/app/Repositories/OrderRepository.php'));
        $this->assertFileDoesNotExist($this->modulePath('Order/app/Repositories/OrderRepositoryRepository.php'));
    }

    public function test_model_option_overrides_the_model(): void
    {
        $this->createBareModule('Order');

        Artisan::call('module:make-repository', ['module' => 'Order', 'name' => 'Invoice', '--model' => 'Bill']);

        $concrete = file_get_contents($this->modulePath('Order/app/Repositories/InvoiceRepository.php'));
        $this->assertStringContainsString('use Modules\\Order\\Models\\Bill;', $concrete);
        $this->assertStringContainsString('protected Bill $model', $concrete);
    }

    public function test_sub_directories_apply_to_both_interface_and_implementation(): void
    {
        $this->createBareModule('Order');

        Artisan::call('module:make-repository', ['module' => 'Order', 'name' => 'Admin/Report']);

        $interface = $this->assertValidPhp($this->modulePath('Order/app/Repositories/Contracts/Admin/ReportRepositoryInterface.php'));
        $this->assertStringContainsString('namespace Modules\\Order\\Repositories\\Contracts\\Admin;', $interface);

        $concrete = $this->assertValidPhp($this->modulePath('Order/app/Repositories/Admin/ReportRepository.php'));
        $this->assertStringContainsString('namespace Modules\\Order\\Repositories\\Admin;', $concrete);
        $this->assertStringContainsString(
            'use Modules\\Order\\Repositories\\Contracts\\Admin\\ReportRepositoryInterface;',
            $concrete
        );
    }

    public function test_nested_module_namespace(): void
    {
        $this->createBareModule('TaskManager/Hamid');

        Artisan::call('module:make-repository', ['module' => 'TaskManager/Hamid', 'name' => 'Task']);

        $concrete = file_get_contents($this->modulePath('TaskManager/Hamid/app/Repositories/TaskRepository.php'));
        $this->assertStringContainsString('namespace Modules\\TaskManager\\Hamid\\Repositories;', $concrete);
        $this->assertStringContainsString('use Modules\\TaskManager\\Hamid\\Models\\Task;', $concrete);
    }

    public function test_it_refuses_to_overwrite_and_writes_nothing_partially(): void
    {
        $this->createBareModule('Order');
        Artisan::call('module:make-repository', ['module' => 'Order', 'name' => 'Order']);

        unlink($this->modulePath('Order/app/Repositories/OrderRepository.php'));   // only the interface remains
        $interfaceBefore = file_get_contents($this->modulePath('Order/app/Repositories/Contracts/OrderRepositoryInterface.php'));

        $exit = Artisan::call('module:make-repository', ['module' => 'Order', 'name' => 'Order']);

        $this->assertSame(1, $exit);
        $this->assertStringContainsString('already exists', Artisan::output());
        $this->assertFileDoesNotExist($this->modulePath('Order/app/Repositories/OrderRepository.php'));
        $this->assertSame(
            $interfaceBefore,
            file_get_contents($this->modulePath('Order/app/Repositories/Contracts/OrderRepositoryInterface.php'))
        );
    }

    public function test_force_overwrites_both_files(): void
    {
        $this->createBareModule('Order');
        Artisan::call('module:make-repository', ['module' => 'Order', 'name' => 'Order']);
        file_put_contents($this->modulePath('Order/app/Repositories/OrderRepository.php'), 'garbage');

        $exit = Artisan::call('module:make-repository', ['module' => 'Order', 'name' => 'Order', '--force' => true]);

        $this->assertSame(0, $exit);
        $this->assertStringContainsString('class OrderRepository', file_get_contents($this->modulePath('Order/app/Repositories/OrderRepository.php')));
    }

    public function test_unknown_module_and_invalid_name_fail(): void
    {
        $this->createBareModule('Order');

        $this->assertSame(1, Artisan::call('module:make-repository', ['module' => 'Ghost', 'name' => 'Order']));
        $this->assertSame(1, Artisan::call('module:make-repository', ['module' => 'Order', 'name' => '1Bad']));
        $this->assertDirectoryDoesNotExist($this->modulePath('Order/app/Repositories'));
    }

    public function test_service_with_repository_option_injects_the_interface(): void
    {
        $this->createBareModule('Order');

        Artisan::call('module:make-service', ['module' => 'Order', 'name' => 'Order', '--repository' => true]);

        $service = $this->assertValidPhp($this->modulePath('Order/app/Services/OrderService.php'));
        $this->assertStringContainsString('namespace Modules\\Order\\Services;', $service);
        $this->assertStringContainsString('use Modules\\Order\\Repositories\\Contracts\\OrderRepositoryInterface;', $service);
        $this->assertStringContainsString('protected OrderRepositoryInterface $repository', $service);
    }

    public function test_plain_service_has_no_repository(): void
    {
        $this->createBareModule('Order');

        Artisan::call('module:make-service', ['module' => 'Order', 'name' => 'OrderService']);

        $service = $this->assertValidPhp($this->modulePath('Order/app/Services/OrderService.php'));
        $this->assertStringNotContainsString('Repository', $service);
    }
}
