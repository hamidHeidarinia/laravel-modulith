export type Group = 'management' | 'generators' | 'runtime';

export interface Cmd {
  /** command name without the "module:" prefix, also the key of the translated description */
  id: string;
  name: string;
  group: Group;
  syntax: string;
  options: string[];
}

function mk(id: string, group: Group, positional: string, options: string[] = []): Cmd {
  const name = `module:${id}`;
  const syntax = ['php artisan', name, positional, ...options.map((o) => `[${o}]`)]
    .filter(Boolean)
    .join(' ');
  return { id, name, group, syntax, options };
}

const F = '--force';
const gen = (id: string, extra: string[] = []) => mk(`make-${id}`, 'generators', '{module} {name}', [F, ...extra]);
const table = (id: string) => mk(`make-${id}`, 'generators', '{module}');

export const commands: Cmd[] = [
  // Management (5)
  mk('make', 'management', '{name}', [F, '--repository']),
  mk('list', 'management', ''),
  mk('enable', 'management', '{name}'),
  mk('disable', 'management', '{name}'),
  mk('delete', 'management', '{name}', [F, '--with-nested']),

  // Generators (39)
  gen('cast'),
  gen('channel'),
  gen('class'),
  gen('command', ['--command=']),
  gen('component'),
  gen('controller', ['--api', '--invokable', '--resource']),
  gen('enum'),
  gen('event'),
  gen('exception'),
  gen('factory', ['--model=']),
  gen('interface'),
  gen('job'),
  gen('job-middleware'),
  gen('listener'),
  gen('mail'),
  gen('middleware'),
  gen('model', ['-m', '-f', '-s', '-c', '-p', '-a']),
  gen('notification'),
  gen('observer', ['--model=']),
  gen('policy', ['--model=']),
  gen('provider'),
  gen('request'),
  gen('resource'),
  gen('rule'),
  gen('scope'),
  gen('seeder'),
  gen('service', ['--repository']),
  gen('test', ['--unit']),
  gen('trait'),
  gen('repository', ['--model=']),
  mk('make-migration', 'generators', '{module} {name}', ['--create=', '--table=']),
  gen('view'),
  gen('config'),
  table('cache-table'),
  table('queue-table'),
  table('queue-batches-table'),
  table('queue-failed-table'),
  table('notifications-table'),
  table('session-table'),

  // Runtime (9)
  mk('migrate', 'runtime', '{module?}', ['--database=', '--force', '--pretend', '--seed', '--step']),
  mk('migrate-rollback', 'runtime', '{module?}', ['--database=', '--force', '--pretend', '--step=', '--batch=']),
  mk('migrate-reset', 'runtime', '{module?}', ['--database=', '--force', '--pretend']),
  mk('migrate-refresh', 'runtime', '{module?}', ['--database=', '--force', '--seed', '--seeder=', '--step=']),
  mk('migrate-status', 'runtime', '{module?}', ['--database=', '--pending']),
  mk('seed', 'runtime', '{module?}', ['--class=', '--database=', '--force']),
  mk('route-list', 'runtime', '{module?}'),
  mk('test', 'runtime', '{module?}', ['--filter=', '--stop-on-failure']),
  mk('publish', 'runtime', '{module}', ['--tag=*', '--force']),
];

if (commands.length !== 53) {
  throw new Error(`Expected 53 commands, found ${commands.length}`);
}

/** Example values for the module `TaskManager/Task` (section 1.2 of COMMANDS.md) */
export const derived = {
  example: 'TaskManager/Task',
  namespace: 'Modules\\TaskManager\\Task',
  alias: 'task-manager-task',
  routePrefix: 'task-manager/task',
  routeName: 'task-manager.task',
  provider: 'Modules\\TaskManager\\Task\\Providers\\TaskServiceProvider',
};

export const recipes = {
  layered: {
    lang: 'bash',
    code: `php artisan module:make Order --repository
php artisan module:make-service Order Order --repository
php artisan module:make-request Order StoreOrder
php artisan module:make-migration Order create_orders_table
php artisan module:migrate Order
php artisan module:seed Order
php artisan module:test Order`,
  },
  entity: {
    lang: 'bash',
    code: `php artisan module:make-model Blog Post --all
php artisan module:make-repository Blog Post
php artisan module:make-request Blog StorePost
php artisan module:migrate Blog`,
  },
  queue: {
    lang: 'bash',
    code: `php artisan module:make-queue-table Notifications
php artisan module:make-queue-failed-table Notifications
php artisan module:make-job Notifications SendDigest
php artisan module:migrate Notifications`,
  },
  env: {
    lang: 'bash',
    code: `php artisan module:list
php artisan module:disable Experiments   # switch an experimental module off in production
php artisan module:migrate --force       # enabled modules only`,
  },
  remove: {
    lang: 'bash',
    code: `php artisan module:migrate-reset Blog
php artisan module:delete Blog --force`,
  },
  ci: {
    lang: 'yaml',
    code: `- run: composer install --no-interaction --prefer-dist
- run: php artisan module:migrate --force
- run: php artisan module:test --stop-on-failure`,
  },
} as const;

export const stubsCode = `php artisan vendor:publish --tag=modulith-stubs
# edit files in stubs/modulith/generators/
# placeholders: {{ namespace }} {{ class }} {{ model }} {{ alias }}`;

/* ───────────── Added from COMMANDS.md ───────────── */

export const syntaxCode = `php artisan module:<command> [arguments] [--options]

# with Laravel Sail
./vendor/bin/sail artisan module:<command> ...`;

export const configRows = [
  { key: 'modules_path', def: "'Modules'  (env MODULES_PATH)" },
  { key: 'status_file', def: "'modules_statuses.json'" },
  { key: 'namespace', def: "'Modules'" },
] as const;

export const configPublish = 'php artisan vendor:publish --tag=modulith-config';

export const moduleJsonCode = `{
    "name": "Task",
    "alias": "task-manager-task",
    "description": "",
    "priority": 0
}`;

export const moduleJsonKeys = ['name', 'alias', 'description', 'priority'] as const;

export const statusJsonCode = `["Blog", "TaskManager/Task"]`;

export const makeTree = `Modules/Order/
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
└── tests/Feature/OrderTest.php`;

export const psr4Code = `"Modules\\\\Order\\\\": "Modules/Order/app/",
"Modules\\\\Order\\\\Database\\\\Factories\\\\": "Modules/Order/database/factories/",
"Modules\\\\Order\\\\Database\\\\Seeders\\\\": "Modules/Order/database/seeders/"`;

export const migrationDetect = [
  { name: 'create_posts_table · create_posts', table: 'posts', type: 'create' },
  { name: 'add_votes_to_users_table · remove_votes_from_users', table: 'users', type: 'update' },
  { name: '…', table: '—', type: 'blank' },
] as const;

export const tableMigrations = [
  { cmd: 'make-cache-table', tables: 'cache, cache_locks', file: 'create_cache_table' },
  { cmd: 'make-queue-table', tables: 'jobs', file: 'create_jobs_table' },
  { cmd: 'make-queue-batches-table', tables: 'job_batches', file: 'create_job_batches_table' },
  { cmd: 'make-queue-failed-table', tables: 'failed_jobs', file: 'create_failed_jobs_table' },
  { cmd: 'make-notifications-table', tables: 'notifications', file: 'create_notifications_table' },
  { cmd: 'make-session-table', tables: 'sessions', file: 'create_sessions_table' },
] as const;

export const migrateOptions = [
  ['--database=', 'database'],
  ['--force', 'force'],
  ['--pretend', 'pretend'],
  ['--seed', 'seed'],
  ['--seeder=', 'seeder'],
  ['--step', 'step'],
  ['--step=N', 'stepN'],
  ['--batch=N', 'batch'],
  ['--pending', 'pending'],
] as const;

export const runtimeKeys = ['migrate', 'seed', 'routes', 'test', 'publish'] as const;

export const runtimeCode: Record<(typeof runtimeKeys)[number], string> = {
  migrate: `php artisan module:migrate Blog                    # migrations of Blog only
php artisan module:migrate                         # all enabled modules
php artisan module:migrate-rollback Blog --step=1  # latest migration
php artisan module:migrate-reset Shop              # every migration of Shop
php artisan module:migrate-refresh Blog --seed     # rollback + migrate + seed
php artisan module:migrate-status Blog --pending`,
  seed: `php artisan module:seed                        # default seeder of every enabled module
php artisan module:seed Blog                   # BlogDatabaseSeeder
php artisan module:seed Blog --class=PostSeeder
php artisan module:seed Blog --class="Modules\\Blog\\Database\\Seeders\\PostSeeder"`,
  routes: `php artisan module:route-list
php artisan module:route-list Blog`,
  test: `php artisan module:test Blog
php artisan module:test --filter=PostTest
php artisan module:test --stop-on-failure`,
  publish: `php artisan module:publish Blog
php artisan module:publish Blog --tag=config --tag=lang --force`,
};

export const publishTags = [
  ['config', 'config/<alias>.php'],
  ['views', 'resources/views/modules/<alias>'],
  ['lang', 'lang/modules/<alias>'],
] as const;

export const stubUsage = [
  ['controller.plain / .api / .invokable / .resource', 'make-controller'],
  ['policy / policy.model', 'make-policy'],
  ['service / service.repository', 'make-service'],
  ['repository / repository.interface', 'make-repository'],
  ['test.feature / test.unit', 'make-test'],
  ['migration.create / .update / .blank', 'make-migration'],
  ['migration.cache, .jobs, .sessions, …', 'make-*-table'],
  ['component + component.view, mail + mail.view', 'make-component, make-mail'],
] as const;

export const placeholderRows = [
  { key: 'namespace', ph: '{{ namespace }}', ex: 'Modules\\Blog\\Http\\Controllers\\Admin' },
  { key: 'class', ph: '{{ class }}', ex: 'PostController' },
  { key: 'model', ph: '{{ model }} / {{ modelVariable }}', ex: 'Post / post' },
  { key: 'moduleNamespace', ph: '{{ moduleNamespace }}', ex: 'Modules\\Blog' },
  { key: 'module', ph: '{{ module }}', ex: 'Blog' },
  { key: 'alias', ph: '{{ alias }}', ex: 'blog · task-manager-task' },
  { key: 'command', ph: '{{ command }}', ex: 'blog:cleanup' },
  { key: 'view', ph: '{{ view }}', ex: 'blog::mail.welcome-mail' },
  { key: 'table', ph: '{{ table }}', ex: 'posts' },
  { key: 'name', ph: '{{ name }}', ex: 'posts.index' },
  { key: 'interface', ph: '{{ interface }} / {{ interfaceNamespace }}', ex: 'OrderRepositoryInterface' },
] as const;
