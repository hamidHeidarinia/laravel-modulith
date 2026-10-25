<?php

namespace Modular\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static array all()
 * @method static array enabled()
 * @method static array disabled()
 * @method static \Modular\Modules\Module|null find(string $name)
 * @method static bool has(string $name)
 * @method static void enable(string $name)
 * @method static void disable(string $name)
 * @method static string modulesPath(?string $append = null)
 */
class Module extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'modular';
    }
}
