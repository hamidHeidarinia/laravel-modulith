# Laravel Modulith — Artisan Command Reference

> Complete reference of every `php artisan module:*` command provided by **laravel-modulith**.
> Requires PHP 8.2+ and Laravel 12 or 13.

---

## Table of contents

1. [Concepts](#1-concepts)
2. [Quick reference](#2-quick-reference)
3. [Module management](#3-module-management): `make`, `list`, `enable`, `disable`, `delete`
4. [Code generators (`module:make-*`)](#4-code-generators-modulemake-)
5. [Migrations, views and config files](#5-migrations-views-and-config-files)
6. [Repositories and services](#6-repositories-and-services)
7. [Runtime commands](#7-runtime-commands): `migrate*`, `seed`, `route-list`, `test`, `publish`
8. [Recipes](#8-recipes)
9. [Customising stubs](#9-customising-stubs)
10. [Troubleshooting](#10-troubleshooting)
11. [Appendices](#11-appendices)

---

## 1. Concepts

Laravel Modulith splits an application into **self-contained modules**. Each module is a directory below `Modules/` that owns its controllers, models, routes, views, migrations, config and tests. The `module:*` commands cover the whole life cycle: create a module, generate code inside it, run its migrations and seeders, list its routes, run its tests and finally delete it.

### 1.1 Command syntax

```bash
php artisan module:<command> [arguments] [--options]
```

With Laravel Sail:

```bash
./vendor/bin/sail artisan module:<command> ...
```

### 1.2 Module names

| Form | Example | Result |
|---|---|---|
| Simple | `Blog` | directory `Modules/Blog` |
| Nested | `TaskManager/Hamid` | directory `Modules/TaskManager/Hamid`; the separator is `/` (or `\`) |

- Every segment must start with a **letter** and may contain only letters, numbers, `-` and `_`.
- When a module is created its name is converted to **StudlyCase**: `task-manager/blog_post` becomes `TaskManager/BlogPost`.
- The following values are derived from the name automatically:

| Value | For `TaskManager/Hamid` |
|---|---|
| Namespace | `Modules\TaskManager\Hamid` |
| Alias (view and config key) | `task-manager-hamid` |
| Route prefix | `task-manager/hamid` |
| Route name prefix | `task-manager.hamid` |
| Provider class | `Modules\TaskManager\Hamid\Providers\HamidServiceProvider` |

### 1.3 Name resolution

| Command group | Matching rule |
|---|---|
| `module:make-*`, `migrate*`, `seed`, `route-list`, `test`, `publish`, `delete` | **Forgiving**: case, `-` and `_` are ignored, so `blog`, `Blog` and `task-manager/hamid` all work. |
| `module:enable`, `module:disable` | **Exact**: use the name exactly as shown by `module:list`. |

### 1.4 Enabled and disabled modules

The state of modules is stored in `modules_statuses.json` in the project root (a JSON array with the names of the **disabled** modules). A disabled module's provider is not registered and it is skipped by "all modules" commands.

Rule for commands with an optional `{module?}` argument:

- **Without a module name** the command runs on all **enabled** modules.
- **With a module name** the command runs on that module only, even if it is disabled.

### 1.5 Exit codes

| Code | Meaning |
|---|---|
| `0` | Success (or nothing to do, for example a module without migrations) |
| `1` | Failure: module not found, invalid name, file already exists, aborted, and so on |

These codes are safe to rely on in CI pipelines and scripts.

### 1.6 Configuration

`config/modulith.php` (publish with `php artisan vendor:publish --tag=modulith-config`):

| Key | Default | Description |
|---|---|---|
| `modules_path` | `Modules` (env `MODULES_PATH`) | Modules directory, relative to the project root |
| `status_file` | `modules_statuses.json` | File that stores disabled modules |
| `namespace` | `Modules` | Base namespace of modules |

---

## 2. Quick reference

### Module management

| Command | Purpose |
|---|---|
| `module:make {name}` | Create a module skeleton (`--force`, `--repository`) |
| `module:list` | List modules and their status |
| `module:enable {name}` | Enable a module |
| `module:disable {name}` | Disable a module |
| `module:delete {name}` | Permanently delete a module (`--force`, `--with-nested`) |

### Code generators — format: `module:make-<type> {module} {name}`

| Group | Commands |
|---|---|
| HTTP | `make-controller`, `make-request`, `make-resource`, `make-middleware` |
| Data | `make-model`, `make-migration`, `make-factory`, `make-seeder`, `make-observer`, `make-scope`, `make-cast` |
| Architecture | `make-repository`, `make-service`, `make-interface`, `make-trait`, `make-class`, `make-enum`, `make-provider` |
| Events and queues | `make-event`, `make-listener`, `make-job`, `make-job-middleware`, `make-channel` |
| Communication | `make-mail`, `make-notification` |
| Other classes | `make-command`, `make-component`, `make-exception`, `make-policy`, `make-rule` |
| Files | `make-view`, `make-config`, `make-test` |
| Ready-made tables | `make-cache-table`, `make-queue-table`, `make-queue-batches-table`, `make-queue-failed-table`, `make-notifications-table`, `make-session-table` |

### Runtime commands

| Command | Laravel equivalent |
|---|---|
| `module:migrate` | `migrate` |
| `module:migrate-rollback` | `migrate:rollback` |
| `module:migrate-reset` | `migrate:reset` |
| `module:migrate-refresh` | `migrate:refresh` |
| `module:migrate-status` | `migrate:status` |
| `module:seed` | `db:seed` |
| `module:route-list` | `route:list` |
| `module:test` | `test` |
| `module:publish` | `vendor:publish` |

**53 commands in total:** 5 management commands, 39 `make-*` generators, 5 migration commands, and `seed`, `route-list`, `test` and `publish`.

---

## 3. Module management

### 3.1 `module:make`

Creates the skeleton of a new module.

```bash
php artisan module:make {name} [--force] [--repository]
```

| Input | Type | Description |
|---|---|---|
| `name` | argument | Module name; use `/` for nested modules |
| `--force` | option | Overwrite an existing module |
| `--repository` | option | Also create a repository and its interface (section 6) |

**What it does**

1. Validates and normalises the name.
2. Copies the skeleton from `stubs/module` and replaces every placeholder in file names and contents.
3. Registers three PSR-4 mappings in the project's `composer.json`.
4. Runs `composer dump-autoload`.
5. With `--repository`, creates the repository and its interface.

**Generated structure (module `Order`)**

```
Modules/Order/
├── module.json
├── composer.json
├── README.md
├── app/
│   ├── Http/Controllers/OrderController.php
│   ├── Models/Order.php
│   └── Providers/OrderServiceProvider.php
├── config/config.php
├── database/
│   ├── factories/OrderFactory.php
│   ├── seeders/OrderDatabaseSeeder.php
│   └── migrations/
├── resources/
│   ├── lang/en/messages.php
│   └── views/index.blade.php
├── routes/
│   ├── web.php
│   └── api.php
└── tests/Feature/OrderTest.php
```

**PSR-4 mappings added to the project `composer.json`**

```json
"Modules\\Order\\": "Modules/Order/app/",
"Modules\\Order\\Database\\Factories\\": "Modules/Order/database/factories/",
"Modules\\Order\\Database\\Seeders\\": "Modules/Order/database/seeders/"
```

**Examples**

```bash
php artisan module:make Order                    # simple module
php artisan module:make TaskManager/Hamid        # nested module
php artisan module:make Order --repository       # with repository + interface
php artisan module:make Order --force            # overwrite an existing module
```

**Errors**

| Situation | Behaviour |
|---|---|
| Empty name or only `/` | Error; nothing is created |
| A segment starts with a digit or contains spaces or special characters | Error; nothing is created and `composer.json` is untouched |
| Module already exists | Error; use `--force` to overwrite |

> **Warning:** `--force` overwrites the files of an existing module. Commit your manual changes first.

---

### 3.2 `module:list`

Shows a table of all modules.

```bash
php artisan module:list
```

| Column | Description |
|---|---|
| Name | Module name (nested modules use `/`) |
| Namespace | For example `Modules\TaskManager\Hamid` |
| Status | `Enabled` or `Disabled` |
| Path | Absolute path of the module directory |

When no module exists a warning is printed and the exit code is `0`.

---

### 3.3 `module:enable` and `module:disable`

```bash
php artisan module:enable {name}
php artisan module:disable {name}
```

- The name must match **exactly** what `module:list` shows (for example `TaskManager/Hamid`).
- The operations are idempotent: disabling a disabled module is not an error and never creates duplicate entries in the status file.
- Unknown module: error, exit code `1`, status file untouched.
- The change is stored in `modules_statuses.json` and takes effect on the next application boot.

---

### 3.4 `module:delete`

Permanently deletes a module.

```bash
php artisan module:delete {name} [--force] [--with-nested]
```

| Input | Type | Description |
|---|---|---|
| `name` | argument | Module to delete (forgiving name resolution) |
| `--force` | option | Skip the confirmation prompt |
| `--with-nested` | option | Also delete modules nested inside this module |

**What it does**

1. Resolves the module and refuses to continue when it contains nested modules (unless `--with-nested` is given).
2. Asks for confirmation, unless `--force` is given. A non-interactive run without `--force` aborts and deletes nothing (exit code `1`).
3. Removes the three PSR-4 mappings of the module (and of its nested modules) from the project `composer.json`.
4. Deletes the module directory and removes its entry from `modules_statuses.json`.
5. Removes parent directories that became empty (for example `Modules/TaskManager` after its last nested module was deleted). The modules root is never removed.
6. Runs `composer dump-autoload`.

**Examples**

```bash
php artisan module:delete Blog                       # asks for confirmation
php artisan module:delete Blog --force               # no prompt (scripts, CI)
php artisan module:delete Shop --with-nested --force # Shop and everything below it
```

**Errors**

| Situation | Behaviour |
|---|---|
| Unknown module | Error, exit code `1`, nothing is changed |
| Module has nested modules, no `--with-nested` | Error listing the nested modules, nothing is deleted |
| Confirmation declined or non-interactive without `--force` | `Aborted. Nothing was deleted.`, exit code `1` |

> **Warning:** deletion is permanent and does not touch your database. Roll back the module's migrations first (`module:migrate-reset <module>`) if its tables must be removed, and commit or back up your work.

---

## 4. Code generators (`module:make-*`)

### 4.1 Common syntax

```bash
php artisan module:make-<type> {module} {name} [--force] [type-specific options]
```

| Argument | Description |
|---|---|
| `module` | Module name (forgiving resolution, section 1.3) |
| `name` | Class name; may include sub-directories, for example `Admin/Post` |
| `--force` | Overwrite an existing file |

**Rules shared by all generators**

- **Sub-directories:** `Admin/Reports/Post` creates the file in a sub-directory and the namespace follows it.
- **Automatic suffix:** if the type has a suffix (for example `Controller`) and the name does not end with it, it is added. `Post` and `PostController` both produce `PostController`; the suffix is never duplicated.
- **Existing files:** without `--force` the command fails and writes nothing.
- **Invalid names:** each segment must start with a letter and contain only letters, numbers or `_`.
- **Unknown module:** error with exit code `1`.

### 4.2 Overview of the generators

| Command | Directory (inside the module) | Namespace (after `Modules\X`) | Suffix | Type-specific options |
|---|---|---|---|---|
| `make-cast` | `app/Casts` | `Casts` | — | — |
| `make-channel` | `app/Broadcasting` | `Broadcasting` | — | — |
| `make-class` | `app` | `(module root)` | — | — |
| `make-command` | `app/Console/Commands` | `Console\Commands` | — | `--command=` |
| `make-component` | `app/View/Components` | `View\Components` | — | — |
| `make-controller` | `app/Http/Controllers` | `Http\Controllers` | `Controller` | `--api` `--invokable` `--resource` |
| `make-enum` | `app/Enums` | `Enums` | — | — |
| `make-event` | `app/Events` | `Events` | — | — |
| `make-exception` | `app/Exceptions` | `Exceptions` | — | — |
| `make-factory` | `database/factories` | `Database\Factories` | `Factory` | `--model=` |
| `make-interface` | `app/Interfaces` | `Interfaces` | — | — |
| `make-job` | `app/Jobs` | `Jobs` | — | — |
| `make-job-middleware` | `app/Jobs/Middleware` | `Jobs\Middleware` | — | — |
| `make-listener` | `app/Listeners` | `Listeners` | — | — |
| `make-mail` | `app/Mail` | `Mail` | — | — |
| `make-middleware` | `app/Http/Middleware` | `Http\Middleware` | — | — |
| `make-model` | `app/Models` | `Models` | — | `-m` `-f` `-s` `-c` `-p` `-a` |
| `make-notification` | `app/Notifications` | `Notifications` | — | — |
| `make-observer` | `app/Observers` | `Observers` | `Observer` | `--model=` |
| `make-policy` | `app/Policies` | `Policies` | `Policy` | `--model=` |
| `make-provider` | `app/Providers` | `Providers` | `ServiceProvider` | — |
| `make-request` | `app/Http/Requests` | `Http\Requests` | `Request` | — |
| `make-resource` | `app/Http/Resources` | `Http\Resources` | — | — |
| `make-rule` | `app/Rules` | `Rules` | — | — |
| `make-scope` | `app/Models/Scopes` | `Models\Scopes` | — | — |
| `make-seeder` | `database/seeders` | `Database\Seeders` | `Seeder` | — |
| `make-service` | `app/Services` | `Services` | `Service` | `--repository` |
| `make-test` | `tests/Feature` | `Tests\Feature` | `Test` | `--unit` |
| `make-trait` | `app/Traits` | `Traits` | — | — |

### 4.3 Command entries

Every entry shows what the command generates. All of them accept `--force`.

#### `module:make-cast`

Create a new Eloquent attribute cast.

- **Syntax:** `php artisan module:make-cast {module} {name}`
- **Output:** `app/Casts/Sample.php`
- **Namespace:** `Modules\<Module>\Casts`
- **Notes:** Implements `CastsAttributes` with `get()` and `set()`.
- **Example:** `php artisan module:make-cast Blog Sample`

#### `module:make-channel`

Create a broadcasting channel authorization class.

- **Syntax:** `php artisan module:make-channel {module} {name}`
- **Output:** `app/Broadcasting/Sample.php`
- **Namespace:** `Modules\<Module>\Broadcasting`
- **Notes:** Contains a `join()` method for channel authorization.
- **Example:** `php artisan module:make-channel Blog Sample`

#### `module:make-class`

Create a plain PHP class.

- **Syntax:** `php artisan module:make-class {module} {name}`
- **Output:** `app/Sample.php`
- **Namespace:** `Modules\<Module>`
- **Notes:** Use sub-directories (`Support/Helper`) to organise plain classes.
- **Example:** `php artisan module:make-class Blog Sample`

#### `module:make-command`

Create an Artisan command.

- **Syntax:** `php artisan module:make-command {module} {name}`
- **Output:** `app/Console/Commands/Sample.php`
- **Namespace:** `Modules\<Module>\Console\Commands`
- **Options:** `--command=`
- **Notes:** The default signature is `<module-alias>:<kebab-class-name>`. Commands in this directory are registered automatically by the provider of modules created with `module:make`.
- **Example:** `php artisan module:make-command Blog Sample`

#### `module:make-component`

Create a class-based Blade component together with its view.

- **Syntax:** `php artisan module:make-component {module} {name}`
- **Output:** `app/View/Components/Sample.php`
- **Namespace:** `Modules\<Module>\View\Components`
- **Notes:** Also creates `resources/views/components/{path}.blade.php`; the view name is `<alias>::components.{path}`.
- **Example:** `php artisan module:make-component Blog Sample`

#### `module:make-controller`

Create a controller.

- **Syntax:** `php artisan module:make-controller {module} {name}`
- **Output:** `app/Http/Controllers/SampleController.php`
- **Namespace:** `Modules\<Module>\Http\Controllers`
- **Options:** `--api` `--invokable` `--resource`
- **Notes:** See the variants table below.
- **Example:** `php artisan module:make-controller Blog Sample`

#### `module:make-enum`

Create a backed enum.

- **Syntax:** `php artisan module:make-enum {module} {name}`
- **Output:** `app/Enums/Sample.php`
- **Namespace:** `Modules\<Module>\Enums`
- **Notes:** Generated as a string-backed enum.
- **Example:** `php artisan module:make-enum Blog Sample`

#### `module:make-event`

Create an event class.

- **Syntax:** `php artisan module:make-event {module} {name}`
- **Output:** `app/Events/Sample.php`
- **Namespace:** `Modules\<Module>\Events`
- **Notes:** Uses `Dispatchable`, `InteractsWithSockets` and `SerializesModels`.
- **Example:** `php artisan module:make-event Blog Sample`

#### `module:make-exception`

Create a custom exception class.

- **Syntax:** `php artisan module:make-exception {module} {name}`
- **Output:** `app/Exceptions/Sample.php`
- **Namespace:** `Modules\<Module>\Exceptions`
- **Notes:** Extends `Exception`.
- **Example:** `php artisan module:make-exception Blog Sample`

#### `module:make-factory`

Create an Eloquent model factory.

- **Syntax:** `php artisan module:make-factory {module} {name}`
- **Output:** `database/factories/SampleFactory.php`
- **Namespace:** `Modules\<Module>\Database\Factories`
- **Options:** `--model=`
- **Notes:** The model defaults to the class name without the `Factory` suffix and is imported from `Modules\<Module>\Models`.
- **Example:** `php artisan module:make-factory Blog Sample`

#### `module:make-interface`

Create an interface.

- **Syntax:** `php artisan module:make-interface {module} {name}`
- **Output:** `app/Interfaces/Sample.php`
- **Namespace:** `Modules\<Module>\Interfaces`
- **Notes:** Empty interface.
- **Example:** `php artisan module:make-interface Blog Sample`

#### `module:make-job`

Create a queued job.

- **Syntax:** `php artisan module:make-job {module} {name}`
- **Output:** `app/Jobs/Sample.php`
- **Namespace:** `Modules\<Module>\Jobs`
- **Notes:** Implements `ShouldQueue`.
- **Example:** `php artisan module:make-job Blog Sample`

#### `module:make-job-middleware`

Create a job middleware.

- **Syntax:** `php artisan module:make-job-middleware {module} {name}`
- **Output:** `app/Jobs/Middleware/Sample.php`
- **Namespace:** `Modules\<Module>\Jobs\Middleware`
- **Notes:** Provides a `handle($job, Closure $next)` method.
- **Example:** `php artisan module:make-job-middleware Blog Sample`

#### `module:make-listener`

Create an event listener.

- **Syntax:** `php artisan module:make-listener {module} {name}`
- **Output:** `app/Listeners/Sample.php`
- **Namespace:** `Modules\<Module>\Listeners`
- **Notes:** Provides a `handle(object $event)` method.
- **Example:** `php artisan module:make-listener Blog Sample`

#### `module:make-mail`

Create a mailable together with its view.

- **Syntax:** `php artisan module:make-mail {module} {name}`
- **Output:** `app/Mail/Sample.php`
- **Namespace:** `Modules\<Module>\Mail`
- **Notes:** Also creates `resources/views/mail/{path}.blade.php`; the view name is `<alias>::mail.{path}`.
- **Example:** `php artisan module:make-mail Blog Sample`

#### `module:make-middleware`

Create an HTTP middleware.

- **Syntax:** `php artisan module:make-middleware {module} {name}`
- **Output:** `app/Http/Middleware/Sample.php`
- **Namespace:** `Modules\<Module>\Http\Middleware`
- **Notes:** Not registered automatically; register it in the module provider or in `bootstrap/app.php`.
- **Example:** `php artisan module:make-middleware Blog Sample`

#### `module:make-model`

Create an Eloquent model, optionally with related files.

- **Syntax:** `php artisan module:make-model {module} {name}`
- **Output:** `app/Models/Sample.php`
- **Namespace:** `Modules\<Module>\Models`
- **Options:** `-m` `-f` `-s` `-c` `-p` `-a`
- **Notes:** See the model flags table below.
- **Example:** `php artisan module:make-model Blog Sample`

#### `module:make-notification`

Create a notification class.

- **Syntax:** `php artisan module:make-notification {module} {name}`
- **Output:** `app/Notifications/Sample.php`
- **Namespace:** `Modules\<Module>\Notifications`
- **Notes:** Sends through the `mail` channel by default.
- **Example:** `php artisan module:make-notification Blog Sample`

#### `module:make-observer`

Create a model observer.

- **Syntax:** `php artisan module:make-observer {module} {name}`
- **Output:** `app/Observers/SampleObserver.php`
- **Namespace:** `Modules\<Module>\Observers`
- **Options:** `--model=`
- **Notes:** Contains `created`, `updated`, `deleted`, `restored` and `forceDeleted` hooks.
- **Example:** `php artisan module:make-observer Blog Sample`

#### `module:make-policy`

Create an authorization policy.

- **Syntax:** `php artisan module:make-policy {module} {name}`
- **Output:** `app/Policies/SamplePolicy.php`
- **Namespace:** `Modules\<Module>\Policies`
- **Options:** `--model=`
- **Notes:** With `--model` the policy contains `viewAny`, `view`, `create`, `update` and `delete`.
- **Example:** `php artisan module:make-policy Blog Sample`

#### `module:make-provider`

Create an additional service provider.

- **Syntax:** `php artisan module:make-provider {module} {name}`
- **Output:** `app/Providers/SampleServiceProvider.php`
- **Namespace:** `Modules\<Module>\Providers`
- **Notes:** Not registered automatically; register it from the main module provider.
- **Example:** `php artisan module:make-provider Blog Sample`

#### `module:make-request`

Create a form request.

- **Syntax:** `php artisan module:make-request {module} {name}`
- **Output:** `app/Http/Requests/SampleRequest.php`
- **Namespace:** `Modules\<Module>\Http\Requests`
- **Notes:** Contains `authorize()` and `rules()`.
- **Example:** `php artisan module:make-request Blog Sample`

#### `module:make-resource`

Create an API resource.

- **Syntax:** `php artisan module:make-resource {module} {name}`
- **Output:** `app/Http/Resources/Sample.php`
- **Namespace:** `Modules\<Module>\Http\Resources`
- **Notes:** Extends `JsonResource`.
- **Example:** `php artisan module:make-resource Blog Sample`

#### `module:make-rule`

Create a validation rule.

- **Syntax:** `php artisan module:make-rule {module} {name}`
- **Output:** `app/Rules/Sample.php`
- **Namespace:** `Modules\<Module>\Rules`
- **Notes:** Implements `ValidationRule`.
- **Example:** `php artisan module:make-rule Blog Sample`

#### `module:make-scope`

Create a global scope.

- **Syntax:** `php artisan module:make-scope {module} {name}`
- **Output:** `app/Models/Scopes/Sample.php`
- **Namespace:** `Modules\<Module>\Models\Scopes`
- **Notes:** Implements `Scope`.
- **Example:** `php artisan module:make-scope Blog Sample`

#### `module:make-seeder`

Create a database seeder.

- **Syntax:** `php artisan module:make-seeder {module} {name}`
- **Output:** `database/seeders/SampleSeeder.php`
- **Namespace:** `Modules\<Module>\Database\Seeders`
- **Notes:** Seeders are autoloaded through the `Database\Seeders` PSR-4 mapping.
- **Example:** `php artisan module:make-seeder Blog Sample`

#### `module:make-service`

Create a service class.

- **Syntax:** `php artisan module:make-service {module} {name}`
- **Output:** `app/Services/SampleService.php`
- **Namespace:** `Modules\<Module>\Services`
- **Options:** `--repository`
- **Notes:** With `--repository` the repository interface is injected (see section 6).
- **Example:** `php artisan module:make-service Blog Sample`

#### `module:make-test`

Create a test class.

- **Syntax:** `php artisan module:make-test {module} {name}`
- **Output:** `tests/Feature/SampleTest.php`
- **Namespace:** `Modules\<Module>\Tests\Feature`
- **Options:** `--unit`
- **Notes:** `--unit` writes to `tests/Unit` and extends `PHPUnit\Framework\TestCase`.
- **Example:** `php artisan module:make-test Blog Sample`

#### `module:make-trait`

Create a trait.

- **Syntax:** `php artisan module:make-trait {module} {name}`
- **Output:** `app/Traits/Sample.php`
- **Namespace:** `Modules\<Module>\Traits`
- **Notes:** Empty trait.
- **Example:** `php artisan module:make-trait Blog Sample`

### 4.4 Behaviour details

#### Controller variants

| Option | Result |
|---|---|
| (none) | Empty controller |
| `--invokable` | Single-action controller with `__invoke` |
| `--api` | `index`, `store`, `show`, `update`, `destroy` |
| `--resource` | All methods including `create` and `edit` |

Priority when several options are combined: `--invokable`, then `--api`, then `--resource`.

```bash
php artisan module:make-controller Blog Post --api
php artisan module:make-controller Blog Admin/Report --resource
```

#### Model flags

| Option | Shortcut | Extra output |
|---|---|---|
| `--migration` | `-m` | Migration named `create_<plural_snake>_table` |
| `--factory` | `-f` | Model factory |
| `--seeder` | `-s` | Model seeder |
| `--controller` | `-c` | Resource controller |
| `--policy` | `-p` | Model policy |
| `--all` | `-a` | All of the above |

```bash
php artisan module:make-model Blog Post -mf          # model + migration + factory
php artisan module:make-model Blog BlogPost --all    # create_blog_posts_table and the rest
```

- If creating the model itself fails, no related files are created.
- Related files assume the model lives in the root of `Models`. For a model in a sub-directory, fix the `use` statements of the generated factory and policy by hand.

#### Factory, observer and policy

The model is guessed from the class name (`PostFactory` becomes `Post`). Override it with `--model=`:

```bash
php artisan module:make-policy Blog Post --model=Article
```

#### Command

```bash
php artisan module:make-command TaskManager/Hamid SendEmails
# default signature: task-manager-hamid:send-emails
php artisan module:make-command Blog Cleanup --command=blog:cleanup
```

#### Component and mail

| Command | Companion view |
|---|---|
| `make-component Blog Admin/AlertBox` | `resources/views/components/admin/alert-box.blade.php` (view name `blog::components.admin.alert-box`) |
| `make-mail Blog WelcomeMail` | `resources/views/mail/welcome-mail.blade.php` (view name `blog::mail.welcome-mail`) |

#### Test

```bash
php artisan module:make-test Blog Post             # tests/Feature/PostTest.php
php artisan module:make-test Blog Slug --unit      # tests/Unit/SlugTest.php
```

Feature tests extend `Tests\TestCase`; unit tests extend `PHPUnit\Framework\TestCase`.

---

## 5. Migrations, views and config files

### 5.1 `module:make-migration`

```bash
php artisan module:make-migration {module} {name} [--create=] [--table=]
```

The file is created in the module's `database/migrations` directory and named `YYYY_MM_DD_HHMMSS_<name>.php`.

**Automatic detection from the name**

| Migration name | Table | Type |
|---|---|---|
| `create_posts_table` or `create_posts` | `posts` | Create table (`Schema::create`) |
| `add_votes_to_users_table`, `remove_votes_from_users` | `users` | Modify table (`Schema::table`) |
| anything else | — | Blank migration |

`--create=articles` forces a create-table migration and `--table=articles` forces a modify-table migration.

| Situation | Behaviour |
|---|---|
| A migration with the same name exists | Error; no duplicate is created |
| Name contains spaces or special characters | Error |

### 5.2 Ready-made table migrations

Format: `module:make-<name> {module}`

| Command | Table(s) | File name |
|---|---|---|
| `make-cache-table` | `cache`, `cache_locks` | `create_cache_table` |
| `make-queue-table` | `jobs` | `create_jobs_table` |
| `make-queue-batches-table` | `job_batches` | `create_job_batches_table` |
| `make-queue-failed-table` | `failed_jobs` | `create_failed_jobs_table` |
| `make-notifications-table` | `notifications` | `create_notifications_table` |
| `make-session-table` | `sessions` | `create_sessions_table` |

Running the same command twice for one module fails because the migration already exists.

### 5.3 `module:make-view`

```bash
php artisan module:make-view {module} {name} [--force]
```

```bash
php artisan module:make-view Blog posts.index        # resources/views/posts/index.blade.php
php artisan module:make-view Blog admin/dashboard    # resources/views/admin/dashboard.blade.php
```

- Allowed separators: `.` or `/`.
- The usable view name is printed, for example `blog::posts.index`.
- Invalid names: spaces, `..`, a leading or trailing dot.

### 5.4 `module:make-config`

```bash
php artisan module:make-config {module} {name} [--force]
```

```bash
php artisan module:make-config TaskManager/Hamid services
# output: config/services.php
# usage:  config('task-manager-hamid.services')
```

Additional `config/*.php` files are merged automatically under the key `{alias}.{file name}` (for modules created with the current stub). `config.php` itself is registered under `{alias}`.

---

## 6. Repositories and services

### 6.1 `module:make-repository`

```bash
php artisan module:make-repository {module} {name} [--model=] [--force]
```

Creates two files:

```
app/Repositories/Contracts/OrderRepositoryInterface.php
app/Repositories/OrderRepository.php
```

| Feature | Description |
|---|---|
| Methods | `all`, `find`, `create`, `update`, `delete` |
| Naming | `Order` and `OrderRepository` give the same result |
| `--model=Bill` | Use another model instead of the one matching the name |
| Sub-directories | `Admin/Report` places both the interface and the implementation in sub-directories |
| Existing files | If either file exists **neither** is written (unless `--force`) |

**Automatic binding:** the module provider binds every `XRepositoryInterface` found in `Contracts` (including sub-directories) to the matching `XRepository`. No provider edits are needed.

```php
class OrderController extends Controller
{
    public function __construct(private OrderRepositoryInterface $orders) {}
}
```

### 6.2 `module:make-service`

```bash
php artisan module:make-service {module} {name} [--repository] [--force]
```

| Mode | Result |
|---|---|
| no option | Empty service |
| `--repository` | A service that injects `{Name}RepositoryInterface` and delegates `all/find/create/update/delete` to it |

For `--repository` the repository must already exist (create it with `module:make-repository`).

```bash
php artisan module:make Order --repository
php artisan module:make-service Order Order --repository
```

---

## 7. Runtime commands

### 7.1 Migration commands

Each command runs the matching Laravel command **only on the `database/migrations` directory of the selected module(s)**. Without a module name all enabled modules are targeted and the command runs once with all paths, so the chronological order of migrations is preserved.

If the selected module(s) have no migration directory a warning is printed and the exit code is `0`.

| Command | Options |
|---|---|
| `module:migrate {module?}` | `--database=` `--force` `--pretend` `--seed` `--step` |
| `module:migrate-rollback {module?}` | `--database=` `--force` `--pretend` `--step=` `--batch=` |
| `module:migrate-reset {module?}` | `--database=` `--force` `--pretend` |
| `module:migrate-refresh {module?}` | `--database=` `--force` `--seed` `--seeder=` `--step=` |
| `module:migrate-status {module?}` | `--database=` `--pending` |

| Option | Meaning |
|---|---|
| `--database=` | Database connection name |
| `--force` | Run in production without confirmation |
| `--pretend` | Only display the SQL statements |
| `--seed` | Run the seeder after migrating or refreshing |
| `--seeder=` | Seeder class used by refresh |
| `--step` | Run each migration in its own batch (migrate) |
| `--step=N` | Number of migrations to roll back |
| `--batch=N` | Roll back a specific batch |
| `--pending` | Only list migrations that have not been run |

```bash
php artisan module:migrate Blog                    # migrations of Blog only
php artisan module:migrate                         # all enabled modules
php artisan module:migrate-rollback Blog --step=1  # latest migration
php artisan module:migrate-reset Shop              # every migration of Shop
php artisan module:migrate-refresh Blog --seed     # rollback + migrate + seed
php artisan module:migrate-status Blog --pending
```

> **Note:** rollback and reset only revert the migrations of the selected module and never touch the tables of other modules.

### 7.2 `module:seed`

```bash
php artisan module:seed {module?} [--class=] [--database=] [--force]
```

- **Default seeder:** `Modules\<Module>\Database\Seeders\<ShortName>DatabaseSeeder` (for example `OrderDatabaseSeeder` for module `Order`).
- **`--class`:** a short name (inside the module's `Database\Seeders` namespace) or a fully qualified class name.
- `--class` without a module name is not allowed.

| Situation | Behaviour |
|---|---|
| Named module has no seeder class | Error showing the full class name, exit code `1` |
| No module name and a module has no seeder | Warning, that module is skipped, exit code `0` |
| Seeder class not found | Error |

```bash
php artisan module:seed                                  # default seeder of every enabled module
php artisan module:seed Blog                             # BlogDatabaseSeeder
php artisan module:seed Blog --class=PostSeeder
php artisan module:seed Blog --class="Modules\Blog\Database\Seeders\PostSeeder"
```

### 7.3 `module:route-list`

```bash
php artisan module:route-list {module?}
```

Prints a table with the columns **Module, Method, URI, Name, Action**.

**Route ownership:** a route belongs to the module whose namespace matches its controller (`Modules\X\...`) or whose route-name prefix (`x.`) matches its name. If several modules match (for example `Shop` and `Shop/Orders`) the **deepest module** owns the route, so a parent module never claims the routes of a nested module.

If no route is found a warning is printed (exit code `0`).

> **Tip:** closures without a name can only be attributed to a module through the name prefix. Always name your routes (`->name('blog.posts.index')`).

### 7.4 `module:test`

```bash
php artisan module:test {module?} [--filter=] [--stop-on-failure]
```

Runs the `tests` directory of each module separately with `vendor/bin/phpunit`.

| Option | Description |
|---|---|
| `--filter=` | Only run tests matching this pattern |
| `--stop-on-failure` | Stop after the first failing module |

- Modules without a `tests` directory are skipped; if no module has tests a warning is printed.
- The exit code is `1` when any module fails, which makes the command suitable for CI.

```bash
php artisan module:test Blog
php artisan module:test --filter=PostTest
php artisan module:test --stop-on-failure
```

> To run tests of nested modules, `phpunit.xml` of the project must contain `./Modules/*/*/tests` as well.

### 7.5 `module:publish`

```bash
php artisan module:publish {module} [--tag=*] [--force]
```

Publishes module files into the project so you can customise them.

| Tag | Destination |
|---|---|
| `config` | `config/<alias>.php` |
| `views` | `resources/views/modules/<alias>` |
| `lang` | `lang/modules/<alias>` |

- Without `--tag` all three are published. Several tags: `--tag=config --tag=lang`.
- Invalid tag: error, nothing is published.
- `--force` overwrites existing files at the destination.

---

## 8. Recipes

### 8.1 New module with a layered architecture

```bash
php artisan module:make Order --repository
php artisan module:make-service Order Order --repository
php artisan module:make-request Order StoreOrder
php artisan module:make-migration Order create_orders_table
php artisan module:migrate Order
php artisan module:seed Order
php artisan module:test Order
```

### 8.2 Add an entity to an existing module

```bash
php artisan module:make-model Blog Post --all           # model, migration, factory, seeder, controller, policy
php artisan module:make-repository Blog Post
php artisan module:make-request Blog StorePost
php artisan module:migrate Blog
```

### 8.3 Queue infrastructure for a module

```bash
php artisan module:make-queue-table Notifications
php artisan module:make-queue-failed-table Notifications
php artisan module:make-job Notifications SendDigest
php artisan module:migrate Notifications
```

### 8.4 Managing modules per environment

```bash
php artisan module:list
php artisan module:disable Experiments         # switch an experimental module off in production
php artisan module:migrate --force             # enabled modules only
```

### 8.5 Removing a module

```bash
php artisan module:migrate-reset Blog          # drop its tables first
php artisan module:delete Blog --force
```

### 8.6 Continuous integration

```yaml
- run: composer install --no-interaction --prefer-dist
- run: php artisan module:migrate --force
- run: php artisan module:test --stop-on-failure
```

Every command returns exit code `1` on failure, so the pipeline fails correctly.

---

## 9. Customising stubs

The generator templates live in `stubs/generators/*.stub` inside the package. To change them in your project:

```bash
php artisan vendor:publish --tag=modulith-stubs
```

Then edit the file in `stubs/modulith/generators/`. A file with the same name there takes precedence over the package version; every other stub keeps its default.

### Important stubs

| Stub | Used by |
|---|---|
| `controller.plain` / `.api` / `.invokable` / `.resource` | `make-controller` |
| `policy` / `policy.model` | `make-policy` |
| `service` / `service.repository` | `make-service` |
| `repository` / `repository.interface` | `make-repository` |
| `test.feature` / `test.unit` | `make-test` |
| `migration.create` / `.update` / `.blank` | `make-migration` |
| `migration.cache`, `.jobs`, `.sessions`, ... | ready-made table migrations |
| `component` + `component.view`, `mail` + `mail.view` | class and companion view |

### Placeholders available in stubs

| Placeholder | Example value |
|---|---|
| `{{ namespace }}` | `Modules\Blog\Http\Controllers\Admin` |
| `{{ class }}` | `PostController` |
| `{{ model }}` / `{{ modelVariable }}` | `Post` / `post` |
| `{{ moduleNamespace }}` | `Modules\Blog` |
| `{{ module }}` | short module name: `Blog` |
| `{{ alias }}` | `blog` or `task-manager-hamid` |
| `{{ command }}` | command signature (`make-command`) |
| `{{ view }}` | view name (`make-component`, `make-mail`) |
| `{{ table }}` | table name (`make-migration`) |
| `{{ name }}` | view name (`make-view`) |
| `{{ interface }}` / `{{ interfaceNamespace }}` | repository stubs only |

> **Rule:** always write placeholders with spaces: `{{ class }}`, not `{{class}}`.

---

## 10. Troubleshooting

| Problem | Cause | Fix |
|---|---|---|
| `Module X was not found` | Wrong name, or the module was not scanned yet | Check the exact name with `module:list`; `enable`/`disable` need the exact name |
| `Class "Modules\X\..." not found` after creation | Autoload is stale | Run `composer dump-autoload` and make sure the module's PSR-4 mapping is in `composer.json` |
| `composer dump-autoload` is not executed by `module:make` or `module:delete` | Composer is unavailable (for example inside a container) | Run it manually; with Sail: `./vendor/bin/sail composer dump-autoload` |
| Created files have the wrong owner (Sail) | Files are created inside the container as the sail user | `sudo chown -R $USER:$USER Modules/` |
| `module:migrate` says "No migration directory was found" | The module has no `database/migrations` directory | Run `module:make-migration` or create the directory |
| `module:seed` says "Seeder class not found" | Wrong seeder name or namespace | Pass `--class` with a short or full name; run `composer dump-autoload` |
| `module:route-list` does not show the routes of a module | Routes are unnamed or the module is disabled | Name your routes; enable the module |
| `module:test` does not run tests of a nested module | The path is missing in `phpunit.xml` | Add `./Modules/*/*/tests` |
| A command made with `make-command` is not registered | The module was created with an old stub | Update the module provider from the current stub, or recreate the module with `--force` |
| Automatic repository binding does not work | The module provider is outdated | Update the provider from the current stub |
| `module:delete` refuses to delete | The module contains nested modules | Delete them first or pass `--with-nested` |

---

## 11. Appendices

### 11.1 `module.json`

```json
{
    "name": "Hamid",
    "alias": "task-manager-hamid",
    "description": "",
    "priority": 0
}
```

| Key | Description |
|---|---|
| `name` | Short module name |
| `alias` | View and config key of the module |
| `description` | Free-form description |
| `priority` | Load order; lower numbers load first (default `0`, negative values are allowed) |

### 11.2 `modules_statuses.json`

An array with the names of the **disabled** modules:

```json
["Blog", "TaskManager/Hamid"]
```

A module that is not listed is enabled.

### 11.3 Alphabetical command list

**Management and runtime:** `module:delete`, `module:disable`, `module:enable`, `module:list`, `module:make`, `module:migrate`, `module:migrate-refresh`, `module:migrate-reset`, `module:migrate-rollback`, `module:migrate-status`, `module:publish`, `module:route-list`, `module:seed`, `module:test`

**Generators:** `module:make-cache-table`, `module:make-cast`, `module:make-channel`, `module:make-class`, `module:make-command`, `module:make-component`, `module:make-config`, `module:make-controller`, `module:make-enum`, `module:make-event`, `module:make-exception`, `module:make-factory`, `module:make-interface`, `module:make-job`, `module:make-job-middleware`, `module:make-listener`, `module:make-mail`, `module:make-middleware`, `module:make-migration`, `module:make-model`, `module:make-notification`, `module:make-notifications-table`, `module:make-observer`, `module:make-policy`, `module:make-provider`, `module:make-queue-batches-table`, `module:make-queue-failed-table`, `module:make-queue-table`, `module:make-repository`, `module:make-request`, `module:make-resource`, `module:make-rule`, `module:make-scope`, `module:make-seeder`, `module:make-service`, `module:make-session-table`, `module:make-test`, `module:make-trait`, `module:make-view`

### 11.4 Generic Laravel commands

Commands that are not module-specific (`serve`, `cache:*`, `queue:*`, `schedule:*`, `config:cache`, `route:cache`, `optimize`, `storage:link`, `key:generate`, `tinker` and so on) work as usual. `route:cache` and `config:cache` include enabled modules because module providers are registered normally. `model:show`, `model:prune` and `event:list` work directly with module classes.
