<?php

namespace Modulith\Tests\Support;

use Modulith\Support\ComposerRunner;

/**
 * Counts `composer dump-autoload` calls instead of running a real process.
 */
class FakeComposerRunner extends ComposerRunner
{
    public int $calls = 0;

    public function dumpAutoload(string $workingDirectory): void
    {
        $this->calls++;
    }
}
