<?php

namespace Modules\{{ModuleNamespace}}\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\{{ModuleNamespace}}\Models\{{ModuleName}};

class {{ModuleName}}Factory extends Factory
{
    protected $model = {{ModuleName}}::class;

    public function definition(): array
    {
        return [
            'name' => fake()->word(),
        ];
    }
}
