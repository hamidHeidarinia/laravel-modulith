<?php

namespace Modular\Console\Commands;

use Illuminate\Console\Command;
use Modular\Console\Concerns\InteractsWithModules;
use Modular\Modules\ModuleManager;

class ModulePublishCommand extends Command
{
    use InteractsWithModules;

    public const TAGS = ['config', 'views', 'lang'];
    
    protected $signature = 'module:publish {module : Module name}
                                {--tag=* : config, views, or lang (default: all)}
                                {--force : Overwrite existing files}';

    protected $description = 'Publish a module\'s config, views, and lang files into the project (equivalent to vendor:publish)';

    public function handle(ModuleManager $manager): int
    {
        $module = $this->resolveModuleOrFail($manager, $this->argument('module'));

        if ($module === null) {
            return self::FAILURE;
        }

        $tags = $this->option('tag') ?: self::TAGS;

        foreach ($tags as $tag) {
            if (! in_array($tag, self::TAGS, true)) {
                $this->error("Invalid tag: {$tag} (allowed: " . implode(', ', self::TAGS) . ')');

                return self::FAILURE;
            }
        }

        $status = self::SUCCESS;

        foreach ($tags as $tag) {
            $arguments = ['--tag' => [$module->alias() . '-' . $tag]];

            if ($this->option('force')) {
                $arguments['--force'] = true;
            }

            if ($this->call('vendor:publish', $arguments) !== self::SUCCESS) {
                $status = self::FAILURE;
            }
        }

        return $status;
    }
}