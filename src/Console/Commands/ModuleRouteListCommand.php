<?php

namespace Modular\Console\Commands;

use Illuminate\Console\Command;
use Modular\Console\Concerns\InteractsWithModules;
use Modular\Modules\Module;
use Modular\Modules\ModuleManager;

class ModuleRouteListCommand extends Command
{
    use InteractsWithModules;

    protected $signature = 'module:route-list {module? : Module name (default: all enabled modules)}';

    protected $description = 'Display the routes of a module (or of all enabled modules)';

    public function handle(ModuleManager $manager): int
    {
        $selected = $this->targetModules($manager);

        if ($selected === null) {
            return self::FAILURE;
        }

        $selectedNames = array_map(fn (Module $m) => $m->name, $selected);
        $allModules = array_values($manager->all());
        $rows = [];

        foreach ($this->laravel['router']->getRoutes()->getRoutes() as $route) {
            $owner = $this->ownerOf($route, $allModules);

            if ($owner === null || ! in_array($owner->name, $selectedNames, true)) {
                continue;
            }

            $rows[] = [
                $owner->name,
                implode('|', array_diff($route->methods(), ['HEAD'])),
                '/' . ltrim($route->uri(), '/'),
                $route->getName() ?? '',
                $route->getActionName(),
            ];
        }

        if ($rows === []) {
            $this->warn('No routes were found for the module(s).');

            return self::SUCCESS;
        }

        usort($rows, fn (array $a, array $b) => [$a[0], $a[2]] <=> [$b[0], $b[2]]);

        $this->table(['Module', 'Method', 'URI', 'Name', 'Action'], $rows);

        return self::SUCCESS;
    }

    /**
    * A route belongs to the module whose namespace matches its controller's namespace or whose
    * route name prefix matches; if several modules match (e.g. Shop and Shop/Orders), the deepest module wins.
    *
    * @param \Illuminate\Routing\Route $route
    * @param Module[] $modules
    */
    protected function ownerOf($route, array $modules): ?Module
    {
        $action = $route->getActionName();
        $name = $route->getName() ?? '';
        $best = null;
        $bestDepth = 0;

        foreach ($modules as $module) {
            $matches = str_starts_with($action, 'Modules\\' . $module->namespacePath() . '\\')
                || ($name !== '' && str_starts_with($name, $module->routeName() . '.'));

            $depth = count($module->segments());

            if ($matches && $depth > $bestDepth) {
                $best = $module;
                $bestDepth = $depth;
            }
        }

        return $best;
    }
}
