<?php

use Illuminate\Support\Facades\Route;

Route::middleware('api')->prefix('api/{{module-route}}')->group(function () {
    // Route::get('/', ...);
});
