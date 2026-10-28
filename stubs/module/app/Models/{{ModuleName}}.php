<?php

namespace Modules\{{ModuleNamespace}}\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class {{ModuleName}} extends Model
{
    use HasFactory;

    protected $guarded = [];

    /**
     * Use the module's factory (database/factories) instead of the default app/database/factories path
     */
    protected static function newFactory()
    {
        return \Modules\{{ModuleNamespace}}\Database\Factories\{{ModuleName}}Factory::new();
    }
}
