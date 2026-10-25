<?php

namespace Modular\Tests\Support;

use Modular\Console\Commands\ModuleMakeCommand;

/**
* A test version of the module:make command that, instead of actually running
* `composer dump-autoload` (slow and environment-dependent), only records the number of calls.
*/
class TestableModuleMakeCommand extends ModuleMakeCommand
{
    public static int $dumpAutoloadCalls = 0;

    protected function runComposerDumpAutoload(): void
    {
        static::$dumpAutoloadCalls++;
    }
}
