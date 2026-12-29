# Changelog

All notable changes to this project are documented in this file.
The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project adheres to [Semantic Versioning](https://semver.org/).

## [Unreleased]

### Changed
- `--seed` of `module:migrate` and `module:migrate-refresh` now runs `module:seed` for the selected module(s) after a successful migration instead of passing `--seed` to Laravel, which executed the application `DatabaseSeeder` (for example creating the default test user twice). `module:migrate` gained `--seeder=`; the option requires a module name. `--pretend` skips seeding.

### Fixed
- `module:test` no longer lets the test process inherit the variables of `.env`. The parent artisan process has loaded `.env` into its environment; PHPUnit ignores the `<env>` entries of `phpunit.xml` for variables that already exist, and `artisan test` cannot clear variables it inherited. As a result POST, PUT and DELETE requests failed with 419 (CSRF checks only skip in the `testing` environment) and tests could run against the real database. The runner now starts `php artisan test <path>` with the variables loaded from `.env` removed from the child environment (real overrides with a different value are kept) and `vlucas/phpdotenv` is a declared requirement.

## [1.0.0]

### Added
- Module core: `Module`, `ModuleManager`, service provider, `Module` facade and `config/modulith.php`.
- Nested modules (for example `TaskManager/Task`) with automatic namespace, alias and route prefix derivation.
- Module management commands: `module:make`, `module:list`, `module:enable`, `module:disable` and `module:delete`.
- `module:make --repository` to scaffold a repository, its interface and automatic container binding.
- Generators: 29 class generators plus `make-repository`, `make-migration`, `make-view`, `make-config` and six ready-made table migrations (39 `module:make-*` commands in total).
- Module-aware runtime commands: `module:migrate`, `module:migrate-rollback`, `module:migrate-reset`, `module:migrate-refresh`, `module:migrate-status`, `module:seed`, `module:route-list`, `module:test` and `module:publish`.
- Customisable generator stubs through `vendor:publish --tag=modulith-stubs`.
- Test suite based on Orchestra Testbench and a GitHub Actions matrix for Laravel 12 and 13.

### Requirements
- PHP 8.2 or higher and Laravel 12 or 13.

### License
- Released under GPL-3.0-or-later.
