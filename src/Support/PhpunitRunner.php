<?php

namespace Modular\Support;

/**
* Runs phpunit on a path. Separated so that it can be replaced in tests.
*/
class PhpunitRunner
{
    /**
     * @param array<string, string|bool> $options e.g. ['--filter' => 'Foo', '--stop-on-failure' => true]
     */
    public function run(string $path, array $options = []): int
    {
        $command = [PHP_BINARY, base_path('vendor/bin/phpunit'), $path];

        foreach ($options as $name => $value) {
            if ($value === true) {
                $command[] = $name;
            } elseif ($value !== false && $value !== null && $value !== '') {
                $command[] = $name . '=' . $value;
            }
        }

        $process = proc_open($command, [0 => STDIN, 1 => STDOUT, 2 => STDERR], $pipes, base_path());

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
}