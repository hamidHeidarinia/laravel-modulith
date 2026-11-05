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
