# {{ModuleName}} Module

This module has exactly the same directory structure as the root of a Laravel project; in other words, it is itself a small, independent Laravel application.
Full namespace of this module: `Modules\{{ModuleNamespace}}`

## Structure
```
{{ModuleName}}/
├── module.json                   # Module metadata (name, priority, service provider)
├── composer.json                 # For reference / standalone publishing only (the main autoload is registered in the project's root composer.json)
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

## Usage in Sail
```bash
vendor/bin/sail module:list
vendor/bin/sail migrate
vendor/bin/sail test --testsuite=Modules
```

## Route URL of This Module
```
/{{module-route}}
```