# Laravel Modulith

A **modular-monolith (modulith)** toolkit for Laravel 12 and 13. Split your application into self-contained modules, generate code inside them with module-aware Artisan commands, and keep a single deployable application.

- **Module scaffolding** — `module:make` creates a complete module (provider, routes, views, config, migrations, factory, seeder, test).
- **Nested modules** — `TaskManager/Task` is supported everywhere (namespace, alias, route prefix).
- **53 Artisan commands** — 39 generators, module-aware `migrate`, `seed`, `route:list`, `test` and `publish`, plus enable, disable and delete.
- **Repository pattern out of the box** — `--repository` creates a repository, its interface and the container binding.
- **Customisable stubs** — override any generator template from your project.

## Requirements

| Component | Version |
|---|---|
| PHP | 8.2 or higher |
| Laravel | 12.x or 13.x |

## Installation

```bash
composer require hamidheidarinia/laravel-modulith
```

The service provider and the `Module` facade are discovered automatically. Optionally publish the configuration and the generator stubs:

```bash
php artisan vendor:publish --tag=modulith-config
php artisan vendor:publish --tag=modulith-stubs
```

## Quick start

```bash
# 1. Create a module (add --repository for a repository + interface)
php artisan module:make Order --repository

# 2. Generate code inside it
php artisan module:make-model Order Order --migration --factory
php artisan module:make-request Order StoreOrder
php artisan module:make-service Order Order --repository

# 3. Run, inspect and test it
php artisan module:migrate Order
php artisan module:route-list Order
php artisan module:test Order

# 4. Manage it
php artisan module:list
php artisan module:disable Order
php artisan module:delete Order --force
```

## Module structure

```
Modules/Order/
├── module.json
├── composer.json
├── app/
│   ├── Http/Controllers/OrderController.php
│   ├── Models/Order.php
│   ├── Providers/OrderServiceProvider.php
│   └── Repositories/                      # with --repository
│       ├── Contracts/OrderRepositoryInterface.php
│       └── OrderRepository.php
├── config/config.php
├── database/{factories,seeders,migrations}/
├── resources/{views,lang}/
├── routes/{web,api}.php
└── tests/Feature/OrderTest.php
```

Every module is autoloaded through PSR-4 mappings that `module:make` adds to your root `composer.json` (and `module:delete` removes again).

## Commands

| Group | Commands |
|---|---|
| Management | `module:make`, `module:list`, `module:enable`, `module:disable`, `module:delete` |
| Generators | `module:make-controller`, `make-model`, `make-migration`, `make-repository`, `make-service`, `make-request`, `make-policy`, ... (39 in total) |
| Migrations | `module:migrate`, `migrate-rollback`, `migrate-reset`, `migrate-refresh`, `migrate-status` |
| Runtime | `module:seed`, `module:route-list`, `module:test`, `module:publish` |

Commands with an optional `{module?}` argument run on **all enabled modules** when no name is given. Module names are matched forgivingly (`blog`, `Blog`, `task-manager/task`) by every command except `enable` and `disable`, which need the exact name.

The complete reference with every argument, option, behaviour and example is in **[docs/COMMANDS.md](docs/COMMANDS.md)**.

## Configuration

`config/modulith.php`:

| Key | Default | Description |
|---|---|---|
| `modules_path` | `Modules` (env `MODULES_PATH`) | Modules directory relative to the project root |
| `status_file` | `modules_statuses.json` | File that stores disabled modules |
| `namespace` | `Modules` | Base namespace of modules |

## Customising stubs

```bash
php artisan vendor:publish --tag=modulith-stubs
```

Edit the files in `stubs/modulith/generators/`; a stub with the same name overrides the package default. Placeholders are documented in [docs/COMMANDS.md](docs/COMMANDS.md#9-customising-stubs).

## Testing

```bash
composer install
composer test            # everything
composer test:unit       # Module, ModuleManager, helpers
composer test:feature    # Artisan commands and the service provider
```

The suite uses [Orchestra Testbench](https://github.com/orchestral/testbench) and runs every test inside an isolated temporary directory, so it never touches real project files. To run the tests of nested modules in your own application, add `./Modules/*/*/tests` to the test suite in `phpunit.xml`.

```xml
  <testsuite name="Modules">
      <directory>./Modules/*/tests</directory>
      <directory>./Modules/*/*/tests</directory>
  </testsuite>
  ```
## Documentation

| Document | Audience |
|---|---|
| [docs/COMMANDS.md](docs/COMMANDS.md) | Users — full command reference |
| [docs/DEVELOPER_GUIDE.docx](docs/DEVELOPER_GUIDE.docx) | Contributors — architecture, file-by-file specification and build order |
| [CHANGELOG.md](CHANGELOG.md) | Everyone — release history |

## Contributing

1. Fork the repository and create a feature branch.
2. Add or update tests for every behaviour change.
3. Make sure `composer test` passes.
4. Use [Conventional Commits](https://www.conventionalcommits.org/) for commit messages and open a pull request.

## License

Laravel Modulith is open-source software licensed under the **GNU General Public License v3.0 or later** (GPL-3.0-or-later). See the [LICENSE](LICENSE) file for the full text.
