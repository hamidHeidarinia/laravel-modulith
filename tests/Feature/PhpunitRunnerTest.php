<?php

namespace Modulith\Tests\Feature;

use Modulith\Support\PhpunitRunner;
use Modulith\Tests\TestCase;

/**
 * Real test of PhpunitRunner using a fake "artisan" script that records its arguments and exits with a chosen exit code.
 */
class PhpunitRunnerTest extends TestCase
{
    private function fakeArtisan(int $exitCode): string
    {
        $argvFile = $this->workspace . '/argv.json';

        file_put_contents(
            $this->workspace . '/artisan',
            "<?php\nfile_put_contents(" . var_export($argvFile, true) . ", json_encode(array_slice(\$argv, 1)));\nexit({$exitCode});\n"
        );

        return $argvFile;
    }

    public function test_it_runs_artisan_test_with_the_path_and_options_and_returns_zero_on_success(): void
    {
        $argvFile = $this->fakeArtisan(0);

        $exit = (new PhpunitRunner())->run('/some/module/tests', [
            '--filter' => 'PostTest',
            '--stop-on-failure' => true,
            '--ignored-flag' => false,
            '--empty' => '',
            '--nothing' => null,
        ]);

        $this->assertSame(0, $exit);
        $this->assertSame(
            ['test', '/some/module/tests', '--filter=PostTest', '--stop-on-failure'],
            json_decode(file_get_contents($argvFile), true)
        );
    }

    public function test_it_returns_the_exit_code_of_the_test_command(): void
    {
        $this->fakeArtisan(3);

        $this->assertSame(3, (new PhpunitRunner())->run('/some/module/tests'));
    }

    public function test_it_runs_with_project_root_as_working_directory(): void
    {
        file_put_contents(
            $this->workspace . '/artisan',
            "<?php\nfile_put_contents(" . var_export($this->workspace . '/cwd.txt', true) . ", getcwd());\n"
        );

        (new PhpunitRunner())->run('/x');

        $this->assertSame(realpath($this->workspace), realpath(file_get_contents($this->workspace . '/cwd.txt')));
    }

    public function test_child_environment_drops_variables_loaded_from_dotenv_but_keeps_real_overrides(): void
    {
        file_put_contents($this->workspace . '/.env', "MODULITH_FROM_DOTENV=file-value\nMODULITH_OVERRIDDEN=file-value\n");

        // what the parent artisan process looks like after Laravel loaded .env, plus one real override
        putenv('MODULITH_FROM_DOTENV=file-value');
        putenv('MODULITH_OVERRIDDEN=real-value');
        putenv('MODULITH_UNRELATED=kept');

        try {
            file_put_contents(
                $this->workspace . '/artisan',
                "<?php\nfile_put_contents(" . var_export($this->workspace . '/env.json', true)
                . ", json_encode(['dotenv' => getenv('MODULITH_FROM_DOTENV'), 'overridden' => getenv('MODULITH_OVERRIDDEN'), 'unrelated' => getenv('MODULITH_UNRELATED')]));\n"
            );

            (new PhpunitRunner())->run('/x');

            $seen = json_decode(file_get_contents($this->workspace . '/env.json'), true);
        } finally {
            putenv('MODULITH_FROM_DOTENV');
            putenv('MODULITH_OVERRIDDEN');
            putenv('MODULITH_UNRELATED');
        }

        $this->assertFalse($seen['dotenv'], 'a variable loaded from .env must not leak into the test process');
        $this->assertSame('real-value', $seen['overridden'], 'a real override of an .env variable must be kept');
        $this->assertSame('kept', $seen['unrelated']);
    }

    public function test_it_works_without_a_dotenv_file(): void
    {
        $this->fakeArtisan(0);

        $this->assertSame(0, (new PhpunitRunner())->run('/x'));
    }
}
