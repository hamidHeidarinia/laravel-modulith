<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Modules directory
    |--------------------------------------------------------------------------
    | Relative to the project's base_path. With Laravel Sail this is usually
    | the project root that is mounted as a volume inside the container, so no
    | extra configuration is needed.
    */
    'modules_path' => env('MODULES_PATH', 'Modules'),

    /*
    |--------------------------------------------------------------------------
    | Module status file
    |--------------------------------------------------------------------------
    | JSON file that stores the names of disabled modules.
    */
    'status_file' => 'modules_statuses.json',

    /*
    |--------------------------------------------------------------------------
    | Default module namespace
    |--------------------------------------------------------------------------
    */
    'namespace' => 'Modules',

    /*
    |--------------------------------------------------------------------------
    | Laravel Sail settings
    |--------------------------------------------------------------------------
    | With Sail the project is bind-mounted into the container, so files that
    | artisan creates inside the container are owned by the sail user (UID 1000
    | by default). If you run into permission problems on the host, run the
    | following command on the host:
    |   sudo chown -R $USER:$USER Modules/
    */
    'sail' => [
        // Automatically run artisan inside the container for module:make commands
        'auto_wrap_sail' => env('MODULITH_AUTO_SAIL', false),
    ],

];
