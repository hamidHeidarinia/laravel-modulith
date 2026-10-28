<?php

namespace Modulith\Support;

/**
 * Runs `composer dump-autoload` in a given directory.
 *
 * Extracted into its own class so tests can replace it with a fake
 * instead of spawning a real (slow, environment-dependent) process.
 */
class ComposerRunner
{
    public function dumpAutoload(string $workingDirectory): void
    {
        $process = proc_open(
            'composer dump-autoload',
            [1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
            $pipes,
            $workingDirectory
        );

        if (is_resource($process)) {
            fclose($pipes[1]);
            fclose($pipes[2]);
            proc_close($process);
        }
    }
}
