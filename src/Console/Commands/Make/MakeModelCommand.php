<?php

namespace Modulith\Console\Commands\Make;

use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;
use Modulith\Modules\ModuleManager;
use Modulith\Support\NameParser;

class MakeModelCommand extends MakeClassCommand
{
    public function handle(Filesystem $files, ModuleManager $manager): int
    {
        $exit = parent::handle($files, $manager);

        if ($exit !== self::SUCCESS) {
            return $exit;
        }

        $class = NameParser::parse((string) $this->argument('name'))['class'];
        $module = $this->argument('module');
        $all = (bool) $this->option('all');
        $force = (bool) $this->option('force');
        $status = self::SUCCESS;

        $run = function (string $command, array $arguments, bool $supportsForce = true) use ($module, $force, &$status) {
            $arguments = ['module' => $module] + $arguments;

            if ($force && $supportsForce) {
                $arguments['--force'] = true;
            }

            if ($this->call($command, $arguments) !== self::SUCCESS) {
                $status = self::FAILURE;
            }
        };

        if ($all || $this->option('migration')) {
            $run('module:make-migration', ['name' => 'create_' . Str::snake(Str::pluralStudly($class)) . '_table'], false);
        }

        if ($all || $this->option('factory')) {
            $run('module:make-factory', ['name' => $class]);
        }

        if ($all || $this->option('seeder')) {
            $run('module:make-seeder', ['name' => $class]);
        }

        if ($all || $this->option('controller')) {
            $run('module:make-controller', ['name' => $class, '--resource' => true]);
        }

        if ($all || $this->option('policy')) {
            $run('module:make-policy', ['name' => $class, '--model' => $class]);
        }

        return $status;
    }
}
