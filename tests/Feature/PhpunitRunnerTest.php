<?php

namespace Modular\Tests\Feature;

use Modular\Support\PhpunitRunner;
use Modular\Tests\TestCase;

/**
* Real test of PhpunitRunner using a fake "phpunit" executable that records its arguments
* and exits with a specified exit code.
*/
class PhpunitRunnerTest extends TestCase
{
    private function fakePhpunit(int $exitCode): string
    {
        $argvFile = $this->workspace . '/argv.json';

        mkdir($this->workspace . '/vendor/bin', 0777, true);
        file_put_contents(
            $this->workspace . '/vendor/bin/phpunit',
            "<?php\nfile_put_contents(" . var_export($argvFile, true) . ", json_encode(array_slice(\$argv, 1)));\nexit({$exitCode});\n"
        );

        return $argvFile;
    }

    public function test_it_passes_path_and_options_and_returns_zero_on_success(): void
    {
        $argvFile = $this->fakePhpunit(0);

        $exit = (new PhpunitRunner())->run('/some/module/tests', [
            '--filter' => 'PostTest',
            '--stop-on-failure' => true,
            '--ignored-flag' => false,
            '--empty' => '',
            '--nothing' => null,
        ]);

        $this->assertSame(0, $exit);
        $this->assertSame(
            ['/some/module/tests', '--filter=PostTest', '--stop-on-failure'],
            json_decode(file_get_contents($argvFile), true)
        );
    }

    public function test_it_returns_the_exit_code_of_phpunit(): void
    {
        $this->fakePhpunit(3);

        $this->assertSame(3, (new PhpunitRunner())->run('/some/module/tests'));
    }

    public function test_it_runs_with_project_root_as_working_directory(): void
    {
        $this->fakePhpunit(0);
        file_put_contents(
            $this->workspace . '/vendor/bin/phpunit',
            "<?php\nfile_put_contents(" . var_export($this->workspace . '/cwd.txt', true) . ", getcwd());\n"
        );

        (new PhpunitRunner())->run('/x');

        $this->assertSame(realpath($this->workspace), realpath(file_get_contents($this->workspace . '/cwd.txt')));
    }
}
