# Changelog

All notable changes to this project are documented in this file.
The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project adheres to [Semantic Versioning](https://semver.org/).

## [Unreleased]

## [0.1.0]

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
