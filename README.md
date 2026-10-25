# Laravel Modulith

A lightweight package for modularizing Laravel projects. Each part of the application (such as Blog, Shop, User, etc.) lives in the `Modules/` directory as an independent module with its own Service Provider, routes, migrations, views, and config. It is fully compatible with the **Laravel Sail** setup, since all commands run through the regular `artisan` and no changes to `docker-compose.yml` are needed.

## Installation

### From Packagist
```bash
composer require hamidheidarinia/laravel-modulith
```

## Publishing the Config (optional)
```bash
php artisan vendor:publish --all
```

## Artisan Commands

| Command | Purpose |
|---|---|
| `artisan module:make {Name}` | Create the full skeleton of a new module |
| `artisan module:list` | Show all modules and their enabled/disabled status |
| `artisan module:enable {name}` | Enable a module |
| `artisan module:disable {name}` | Disable a module (without deleting its files) |

Run all of these commands like this:
```bash
php artisan module:make Blog
php artisan module:list
```

## Nested Modules

You can create modules inside another module by using `/` in the name:

```bash
php artisan module:make ArticleManagement/Category
```

This command creates a module named `Category` inside the `ArticleManagement` directory:

```
Modules/
└── ArticleManagement/
    └── Category/
        ├── module.json
        ├── app/
        │   ├── Http/Controllers/CategoryController.php
        │   ├── Models/Category.php
        │   └── Providers/CategoryServiceProvider.php
        ├── database/{migrations,factories,seeders}
        ├── resources/{views,lang}
        ├── routes/{web.php,api.php}
        └── tests/Feature/CategoryTest.php
```

The namespace of this module automatically becomes `Modules\ArticleManagement\Category` (exactly matching the directory path), and its routes are registered under `/article-management/Category`. Any level of nesting is supported (for example, `Shop/Orders/Refunds`).

Each segment of the name must start with a letter and contain only letters, numbers, hyphens, or underscores; otherwise the command stops with a clear error message (for example, when a segment is empty or contains an invalid character).

`module:list` also shows the full namespace of each module in a separate column, making nested modules easy to identify.

## Module Structure

Each module has exactly the same structure as the root of a Laravel project (`app/`, `config/`, `database/`, `resources/`, `routes/`, `tests/`); in effect, each module is a small, independent Laravel application inside the main project:

```
Modules/
└── Blog/
    ├── module.json                 # Module metadata (name, load priority, provider)
    ├── composer.json               # For reference only / possible standalone publishing
    ├── app/
    │   ├── Http/Controllers/
    │   │   └── BlogController.php
    │   ├── Models/
    │   │   └── Blog.php
    │   └── Providers/
    │       └── BlogServiceProvider.php
    ├── config/
    │   └── config.php
    ├── database/
    │   ├── migrations/
    │   ├── factories/
    │   │   └── BlogFactory.php
    │   └── seeders/
    │       └── BlogDatabaseSeeder.php
    ├── resources/
    │   ├── views/
    │   │   └── index.blade.php
    │   └── lang/
    │       └── en/messages.php
    ├── routes/
    │   ├── web.php
    │   └── api.php
    └── tests/
        └── Feature/
            └── BlogTest.php
```

The namespace of each part follows Laravel's own conventions exactly:

| Directory | Namespace |
|---|---|
| `app/` | `Modules\Blog\` (equivalent to `App\` in the project root) |
| `app/Http/Controllers/` | `Modules\Blog\Http\Controllers\` |
| `app/Models/` | `Modules\Blog\Models\` |
| `app/Providers/` | `Modules\Blog\Providers\` |
| `database/factories/` | `Modules\Blog\Database\Factories\` |
| `database/seeders/` | `Modules\Blog\Database\Seeders\` |

When you run `module:make`, the package automatically:
1. Builds the skeleton above from stubs.
2. Adds the three `psr-4` mappings above (app, factories, seeders) to the root `composer.json` of the project, exactly like Laravel's default `composer.json`.
3. Runs `composer dump-autoload`.

So there is no need to edit composer.json manually, and the coding experience inside each module is exactly like coding in the root of a regular Laravel project.

## How Are Modules Loaded?

On `boot`, the package's `ModularServiceProvider` scans the `Modules/` directory and registers the Service Provider (for example, `BlogServiceProvider`) of every module that has not been disabled in `modules_statuses.json`. That Service Provider is itself responsible for loading the module's routes, migrations, views, and lang files, just like a small independent application.

## Sail-Specific Notes

- **Permissions**: Since the Sail container creates files with the UID of the `sail` user (default 1000), if you work on a Linux host with a different UID and run into permission problems:
  ```bash
  sudo chown -R $USER:$USER Modules/
  ```
  Alternatively, use the `WWWGROUP`/`WWWUSER` variables in `.env` when starting Sail so that they match the host UID.

- **Container autoreload**: There is no need to run `sail restart` after creating a new module, because only PHP files on the volume change, and PHP-FPM/Artisan reads them on every new request. Only if OPCache is enabled in the image with `opcache.validate_timestamps=0` might you need:
  ```bash
  php artisan optimize:clear
  ```

- **Running module migrations**:
  ```bash
  php artisan migrate
  ```
  Since migrations are registered via `loadMigrationsFrom` in each module's Service Provider, a regular migrate runs all of them.

- **Testing modules**: Each module's tests are located in `Modules/{Name}/tests/Feature` and `tests/Unit` (exactly like the root `tests/` directory of the project). For PHPUnit to find them, add a testsuite to the project's `phpunit.xml`:
  ```xml
  <testsuite name="Modules">
      <directory>./Modules/*/tests</directory>
      <directory>./Modules/*/*/tests</directory>
  </testsuite>
  ```
  (The second line is needed for nested modules such as `Modules/ArticleManagement/Category/tests`; for deeper levels, add another `*/`.)
  Then run:
  ```bash
  php artisan test --testsuite=Modules
  ```

## Repository and Simple Options When Creating a Module

```bash
php artisan module:make Order --repository            # Interface + Repository
php artisan module:make Order 
```

```
Modules/Order/app/
├── Repositories/
│   ├── Contracts/OrderRepositoryInterface.php
│   └── OrderRepository.php
└── Services/OrderService.php
```

The module's provider automatically binds every `XRepositoryInterface` inside `app/Repositories/Contracts` (including subdirectories) to its corresponding `XRepository`; so there is no need to edit the provider. For older modules, you can run `module:make-repository Order Order` later (the provider of older modules needs to be updated once from the new stub).

## Module Artisan Commands

These are equivalents of Laravel's own commands, but module-oriented. The `module` argument can be `Blog`, `ArticleManagement/Category`, or even `article-management/Category`.

**Generators (equivalent to `make:*`)**: format: `php artisan module:make-<type> <module> <name>`

| Command | Output |
|---|---|
| `module:make-controller` (`--api` `--invokable` `--resource`) | `app/Http/Controllers` |
| `module:make-model` (`-m -f -s -c -p` or `--all`) | `app/Models` + related files |
| `module:make-migration` (`--create` `--table`) | `database/migrations` |
| `module:make-factory` / `seeder` / `test` (`--unit`) | `database/factories`, `database/seeders`, `tests` |
| `module:make-request` / `resource` / `rule` / `middleware` / `policy` / `observer` / `scope` / `cast` | Subdirectories of `app/` |
| `module:make-event` / `listener` / `job` / `job-middleware` / `notification` / `mail` / `channel` | Events, queues, notifications, emails |
| `module:make-command` / `provider` / `component` / `exception` / `enum` / `interface` / `trait` / `class` | General classes |
| `module:make-repository` (`--model`) | `app/Repositories/Contracts/XRepositoryInterface.php` + `app/Repositories/XRepository.php` |
| `module:make-service` (`--repository`) | `app/Services` |
| `module:make-view` / `module:make-config` | `resources/views`, `config` |
| `module:make-cache-table` / `queue-table` / `queue-batches-table` / `queue-failed-table` / `notifications-table` / `session-table` | Migrations for the ready-made tables |

The name can include a subdirectory (`Admin/Post`), and suffixes such as `Controller`, `Request`, and `Policy` are added automatically if missing. To customize the templates: `php artisan vendor:publish --tag=modular-stubs` and edit `stubs/modular/generators/*.stub`.

**Execution**

| Command | Equivalent |
|---|---|
| `module:migrate`, `module:migrate-rollback`, `module:migrate-reset`, `module:migrate-refresh`, `module:migrate-status` | `migrate`, `migrate:rollback`, ... only on the module's migrations (without a name: all enabled modules) |
| `module:seed` | `db:seed` with the module's seeder |
| `module:route-list` | `route:list` for module routes only |
| `module:test` | `test` on the module's `tests` directory |
| `module:publish` (`--tag=config\|views\|lang`) | `vendor:publish` for the module |

**General Laravel commands** (`serve`, `cache:*`, `queue:*`, `schedule:*`, `config:cache`, `route:cache`, `optimize`, `storage:link`, `key:generate`, `tinker`, `db:wipe`, and the rest) are not module-specific and work as they are. `model:show`, `model:prune`, and `event:list` also work directly with module classes. Three notes:

- `route:cache` and `config:cache` also include enabled modules, because module providers are registered normally.
- Module migrations also run with the regular `php artisan migrate` (the module provider has `loadMigrationsFrom`).
- Commands inside a module's `app/Console/Commands` (created with the new version of `module:make`) are registered automatically.

## The Package's Own Tests

The package's tests are located in the `tests/` directory (using Orchestra Testbench) and run everything in a temporary directory, so they never touch real files:

```bash
composer install
composer test            # all
composer test:unit       # only Module and ModuleManager
composer test:feature    # artisan commands and ServiceProvider
```

## Disabling a Module
```bash
php artisan module:disable Blog
```
This command only records the module's name in `modules_statuses.json` (next to `artisan`); files are not deleted, and the module can be re-enabled with `module:enable`.

## Using the Facade
```php
use Modular\Facades\Module;

Module::all();
Module::find('Blog');
Module::enabled();
```

## License
GPL-3.0