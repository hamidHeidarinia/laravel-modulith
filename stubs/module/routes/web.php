<?php

use Illuminate\Support\Facades\Route;
use Modules\{{ModuleNamespace}}\Http\Controllers\{{ModuleName}}Controller;

Route::middleware('web')->prefix('{{module-route}}')->group(function () {
    Route::get('/', [{{ModuleName}}Controller::class, 'index'])->name('{{module-route-name}}.index');
});
