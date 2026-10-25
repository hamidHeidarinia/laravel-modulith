<?php

namespace Modules\{{ModuleNamespace}}\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class {{ModuleName}} extends Model
{
    use HasFactory;

    protected $guarded = [];

    /**
    * To use the module's factory (database/factories) instead of the default path app/database/factories
    */
    protected static function newFactory()
    {
        return \Modules\{{ModuleNamespace}}\Database\Factories\{{ModuleName}}Factory::new();
    }
}
