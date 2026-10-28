# {{ModuleName}} module

This module has exactly the same directory layout as the root of a Laravel project; in other words it is a small, self-contained Laravel application of its own.
Full namespace of this module: `Modules\{{ModuleNamespace}}`

## Structure
```
{{ModuleName}}/
├── module.json                   # Module metadata (name, alias, description, priority)
├── composer.json                 # Reference / stand-alone publishing only (the main autoload is registered in the project's root composer.json)
├── app/
│   ├── Http/Controllers/
│   ├── Models/
│   └── Providers/
│       └── {{ModuleName}}ServiceProvider.php
├── config/
│   └── config.php
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
├── resources/
│   ├── views/
│   └── lang/
├── routes/
│   ├── web.php
│   └── api.php
└── tests/
    └── Feature/
```

## Usage with Sail
```bash
./vendor/bin/sail artisan module:list
./vendor/bin/sail artisan module:migrate {{ModuleName}}
./vendor/bin/sail artisan module:test {{ModuleName}}
```

## Route URL of this module
```
/{{module-route}}
```
