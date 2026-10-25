<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Modules Directory Path
    |--------------------------------------------------------------------------
    | Relative to the project's base_path. In a Sail setup, this is usually the
    | project root that gets mounted as a volume inside the container, so no
    | additional configuration is needed.
    */
    'modules_path' => env('MODULES_PATH', 'Modules'),

    /*
    |--------------------------------------------------------------------------
    | Module Enabled/Disabled Status File
    |--------------------------------------------------------------------------
    */
    'status_file' => 'modules_statuses.json',

    /*
    |--------------------------------------------------------------------------
    | Default Modules Namespace
    |--------------------------------------------------------------------------
    */
    'namespace' => 'Modules',

    /*
    |--------------------------------------------------------------------------
    | Sail-Specific Settings
    |--------------------------------------------------------------------------
    | Since the project is bind-mounted inside the container in Sail, files
    | created by artisan inside the container are created with the UID of the
    | sail user (usually 1000). If you run into permission issues on the host,
    | run the following command on the host:
    | sudo chown -R $USER:$USER Modules/
    */
    'sail' => [
        // Automatically run artisan inside the container when running module:make commands
        'auto_wrap_sail' => env('MODULAR_AUTO_SAIL', false),
    ],

];