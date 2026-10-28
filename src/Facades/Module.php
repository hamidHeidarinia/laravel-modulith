<?php

namespace Modulith\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static void scan()
 * @method static array all()
 * @method static array enabled()
 * @method static array disabled()
 * @method static \Modulith\Modules\Module|null find(string $name)
 * @method static \Modulith\Modules\Module|null resolve(string $name)
 * @method static bool has(string $name)
 * @method static array nested(\Modulith\Modules\Module $module)
 * @method static void delete(\Modulith\Modules\Module $module)
 * @method static void enable(string $name)
 * @method static void disable(string $name)
 * @method static string modulesPath(?string $append = null)
 */
class Module extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'modulith';
    }
}
