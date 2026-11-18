<?php

namespace Modulith\Support;

use Dotenv\Dotenv;

/**
 * Runs the tests of one path. Kept separate so tests can replace it.
 *
 * The tests are started through `php artisan test`, and the child process gets a cleaned environment.
 *
 * Why both are needed: the artisan process that runs `module:test` has already loaded the variables of `.env`
 * (APP_ENV=local, SESSION_DRIVER=file, DB_*, ...) into its own environment, and a child process inherits them.
 *  - PHPUnit never overrides an existing variable with the <env> entries of phpunit.xml, so the tests would
 *    run with APP_ENV=local. CSRF checks are only skipped in the "testing" environment, so every POST, PUT and
 *    DELETE request fails with 419, and the real database would be used.
 *  - `artisan test` clears the variables of `.env` before it starts PHPUnit, but it cannot clear variables that
 *    it inherited from a parent process: for it they are "externally defined" and protected from deletion.
 *
 * So the variables that were loaded from `.env` are removed from the child environment. Variables whose value
 * differs from `.env` (real environment overrides, for example from Docker) are kept, exactly like a direct
 * `php artisan test` keeps them.
 */
class PhpunitRunner
{
    /**
     * @param array<string, string|bool> $options e.g. ['--filter' => 'Foo', '--stop-on-failure' => true]
     */
    public function run(string $path, array $options = []): int
    {
        $command = [PHP_BINARY, base_path('artisan'), 'test', $path];

        foreach ($options as $name => $value) {
            if ($value === true) {
                $command[] = $name;
            } elseif ($value !== false && $value !== null && $value !== '') {
                $command[] = $name . '=' . $value;
            }
        }

        $process = proc_open(
            $command,
            [0 => STDIN, 1 => STDOUT, 2 => STDERR],
            $pipes,
            base_path(),
            $this->childEnvironment()
        );

        if (! is_resource($process)) {
            return 1;
        }

        do {
            $status = proc_get_status($process);
            if ($status['running']) {
                usleep(50_000);
            }
        } while ($status['running']);

        proc_close($process);

        return $status['exitcode'];
    }

    /**
     * The current environment without the variables that were loaded from the `.env` file.
     *
     * @return array<string, string>
     */
    protected function childEnvironment(): array
    {
        $environment = getenv();
        $file = base_path('.env');

        if (! is_file($file)) {
            return $environment;
        }

        try {
            $defined = Dotenv::parse((string) file_get_contents($file));
        } catch (\Throwable) {
            return $environment;
        }

        foreach ($defined as $name => $value) {
            if (array_key_exists($name, $environment) && $environment[$name] === (string) $value) {
                unset($environment[$name]);
            }
        }

        return $environment;
    }
}
