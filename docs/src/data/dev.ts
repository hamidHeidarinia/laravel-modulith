export const layers = [
  { id: 'presentation', classes: 'src/Console/Commands' },
  { id: 'application', classes: 'InteractsWithModules · Stubs · NameParser · GeneratorRegistry' },
  { id: 'domain', classes: 'Module · ModuleManager' },
  { id: 'infrastructure', classes: 'Filesystem · composer.json · modules_statuses.json · stubs' },
  { id: 'integration', classes: 'ModulithServiceProvider · Module facade · module provider' },
] as const;

export const flowIds = ['create', 'generate', 'runtime', 'delete'] as const;
export const flowCommands: Record<(typeof flowIds)[number], string> = {
  create: 'module:make',
  generate: 'module:make-*',
  runtime: 'module:migrate · seed · test',
  delete: 'module:delete',
};

export const tree = `laravel-modulith/
├── composer.json
├── config/modulith.php
├── docs/
├── src/
│   ├── ModulithServiceProvider.php
│   ├── Facades/Module.php
│   ├── Modules/{Module, ModuleManager}.php
│   ├── Support/{Stubs, NameParser, ComposerRunner, PhpunitRunner}.php
│   ├── Generators/{GeneratorDefinition, GeneratorRegistry}.php
│   └── Console/
│       ├── Concerns/InteractsWithModules.php
│       └── Commands/{Make, Migrate}/ …
├── stubs/
│   ├── module/
│   └── generators/*.stub (50)
└── tests/
    ├── Unit/ (4)
    └── Feature/ (17)`;

export const dirRows = [
  { path: 'src/Modules', key: 'modules', freq: 'rare' },
  { path: 'src/Console/Commands', key: 'commands', freq: 'often' },
  { path: 'src/Generators', key: 'generators', freq: 'often' },
  { path: 'src/Support', key: 'support', freq: 'rare' },
  { path: 'stubs/module', key: 'skeleton', freq: 'sometimes' },
  { path: 'stubs/generators', key: 'stubs', freq: 'often' },
  { path: 'tests', key: 'tests', freq: 'always' },
] as const;

export const extendCode = {
  generator: {
    lang: 'php',
    code: `new GeneratorDefinition(
    'action', 'Create an action class in a module', 'action',
    'app/Actions', 'Actions', 'Action',
    options: ['{--invokable : Use __invoke}'],
    variants: ['invokable' => ['stub' => 'action.invokable']],
),`,
  },
  command: {
    lang: 'php',
    code: `class ModuleExampleCommandTest extends TestCase
{
    public function test_it_does_the_work(): void
    {
        $this->createBareModule('Blog');

        $exit = Artisan::call('module:example', ['module' => 'Blog']);

        $this->assertSame(0, $exit, Artisan::output());
    }

    public function test_unknown_module_fails_without_side_effects(): void
    {
        $this->assertSame(1, Artisan::call('module:example', ['module' => 'Ghost']));
    }
}`,
  },
  skeleton: {
    lang: 'text',
    code: `stubs/module   →  {{ModuleName}}  {{ModuleNamespace}}  {{module-name}}  {{module-route}}
stubs/generators  →  {{ class }}  {{ namespace }}  {{ alias }}`,
  },
  variant: {
    lang: 'php',
    code: `variants: [
    'api'       => ['stub' => 'controller.api'],
    'invokable' => ['stub' => 'controller.invokable'],
    'unit'      => ['stub' => 'test.unit', 'dir' => 'tests/Unit', 'namespace' => 'Tests\\\\Unit'],
],`,
  },
} as const;

export const roadmap = [
  {
    id: 'foundation',
    commits: [
      'chore: initialize package skeleton',
      'test: add phpunit config and testbench base test case',
      'feat(core): add Module value object',
      'feat(core): add ModuleManager with scan, priority and enable/disable',
      'feat(core): add service provider, facade and default config',
    ],
  },
  {
    id: 'lifecycle',
    commits: [
      'feat(stubs): add base module skeleton',
      'feat(support): add ComposerRunner seam',
      'feat(cli): add module:make',
      'feat(cli): add module:list, module:enable and module:disable',
      'feat(core): resolve module names loosely',
      'feat(cli): add module:delete',
    ],
  },
  {
    id: 'generators',
    commits: [
      'feat(support): add Stubs and NameParser helpers',
      'feat(generators): add data-driven module:make-* commands',
      'feat(generators): add module:make-model with relation flags',
      'feat(generators): add migration generators and ready-made tables',
      'feat(generators): add module:make-view and module:make-config',
    ],
  },
  {
    id: 'runtime',
    commits: [
      'feat(migrate): add module:migrate, rollback, reset, refresh and status',
      'feat(seed): add module:seed',
      'feat(routes): add module:route-list',
      'feat(test): add module:test with replaceable phpunit runner',
      'feat(publish): add module:publish and lang publish tag',
    ],
  },
  {
    id: 'release',
    commits: [
      'feat(stubs): merge extra config files and auto-register module commands',
      'feat(repository): add repository and service generators',
      'feat(provider): auto-bind repository interfaces',
      'feat(make): add --repository option to module:make',
      'docs: add command reference, README and developer guide',
      'ci: add github actions test matrix',
      'chore: add changelog and prepare v0.1.0',
    ],
  },
] as const;

/* ───────────── Added from DEVELOPER_GUIDE.docx ───────────── */

export const stackRows = [
  { key: 'php', component: 'PHP', version: '8.2+' },
  { key: 'laravel', component: 'Laravel', version: '12.x · 13.x' },
  { key: 'testbench', component: 'Orchestra Testbench', version: '10.x (Laravel 12) · 11.x (Laravel 13)' },
  { key: 'phpunit', component: 'PHPUnit', version: '11.5 · 12' },
  { key: 'ci', component: 'GitHub Actions', version: '—' },
] as const;

export const glossaryKeys = [
  'module', 'nested', 'alias', 'status', 'stub', 'generator', 'definition', 'seam', 'host',
] as const;
export const glossaryTerms: Record<(typeof glossaryKeys)[number], string> = {
  module: 'Module',
  nested: 'Nested module',
  alias: 'Alias',
  status: 'Status file',
  stub: 'Stub',
  generator: 'Generator',
  definition: 'GeneratorDefinition',
  seam: 'Seam',
  host: 'Host project',
};

export const moduleMethods = [
  { m: 'segments()', k: 'segments', ex: "['TaskManager', 'Task']" },
  { m: 'shortName()', k: 'shortName', ex: 'Task' },
  { m: 'namespacePath()', k: 'namespacePath', ex: 'TaskManager\\Task' },
  { m: 'alias()', k: 'alias', ex: 'task-manager-task' },
  { m: 'routePrefix()', k: 'routePrefix', ex: 'task-manager/task' },
  { m: 'routeName()', k: 'routeName', ex: 'task-manager.task' },
  { m: 'serviceProviderClass()', k: 'provider', ex: 'Modules\\TaskManager\\Task\\Providers\\TaskServiceProvider' },
  { m: 'jsonPath()', k: 'jsonPath', ex: '<path>/module.json' },
  { m: 'toArray()', k: 'toArray', ex: '[name, path, enabled]' },
] as const;

export const managerMethods = [
  { m: 'scan()', k: 'scan' },
  { m: 'all() · enabled() · disabled()', k: 'lists' },
  { m: 'find($name)', k: 'find' },
  { m: 'has($name)', k: 'has' },
  { m: 'resolve($name)', k: 'resolve' },
  { m: 'nested($module)', k: 'nested' },
  { m: 'enable($name) · disable($name)', k: 'toggle' },
  { m: 'delete($module)', k: 'delete' },
  { m: 'modulesPath($append)', k: 'path' },
] as const;

export const scanCode = `scan():
    modules = []
    if modulesPath is not a directory: return
    disabled = read status file (JSON array) or []

    for each dir in findModuleDirectories(modulesPath):   // recursive, any depth
        name = dir relative to modulesPath, using "/"
        modules[name] = new Module(name, dir, enabled = name not in disabled)

    stable-sort modules by module.json "priority" (default 0)

findModuleDirectories(dir):
    result = [dir] if dir/module.json exists else []
    for each subdirectory: result += findModuleDirectories(subdirectory)`;

export const validators = [
  { k: 'module', rule: '^[A-Za-z][A-Za-z0-9_-]*$', used: 'module:make' },
  { k: 'class', rule: '^[A-Za-z][A-Za-z0-9_]*$  (separator / or \\)', used: 'NameParser::parse' },
  { k: 'migration', rule: '^[a-z][a-z0-9_]*$  (after Str::snake)', used: 'module:make-migration' },
  { k: 'view', rule: '[A-Za-z0-9_-]  (joined by . or /)', used: 'module:make-view' },
  { k: 'config', rule: '^[A-Za-z0-9_-]+$', used: 'module:make-config' },
] as const;

export const providerConfigRows = [
  { key: 'modules_path', def: "'Modules'  (env MODULES_PATH)" },
  { key: 'status_file', def: "'modules_statuses.json'" },
  { key: 'namespace', def: "'Modules'" },
  { key: 'sail.auto_wrap_sail', def: 'false  (env MODULITH_AUTO_SAIL)' },
] as const;

export const traitMethods = [
  'resolveModuleOrFail($manager, ?string $name): ?Module',
  'targetModules($manager): ?array',
  'writeMigration($module, $files, $name, $stub, $replacements): ?string',
] as const;

export const definitionFields = [
  { f: 'name', ex: 'controller' },
  { f: 'description', ex: 'Create a controller in a module' },
  { f: 'stub', ex: 'controller.plain' },
  { f: 'dir', ex: 'app/Http/Controllers' },
  { f: 'namespace', ex: 'Http\\Controllers' },
  { f: 'suffix', ex: 'Controller' },
  { f: 'options', ex: '{--api : ...}' },
  { f: 'variants', ex: "api → controller.api" },
  { f: 'extra', ex: 'component.view · mail.view' },
  { f: 'hint', ex: '—' },
] as const;

export const keyMessages = [
  { k: 'unknown', msg: 'Module <name> was not found.' },
  { k: 'exists', msg: '<Class> already exists. Use --force to overwrite it.' },
  { k: 'none', msg: 'No modules found. Create one with module:make.' },
  { k: 'empty', msg: 'The module name cannot be empty.' },
  { k: 'toggled', msg: 'Module <name> has been enabled. / has been disabled.' },
  { k: 'deleted', msg: 'Module <name> was deleted.' },
  { k: 'declined', msg: 'Aborted. Nothing was deleted.' },
  { k: 'nomig', msg: 'No migration directory was found for the selected module(s).' },
  { k: 'noroutes', msg: 'No routes were found ... / No tests directory was found ...' },
  { k: 'seeder', msg: 'Module <name>: seeder not found (<class>), skipped.' },
  { k: 'dupmig', msg: 'A migration named <name> already exists.' },
  { k: 'tag', msg: 'Invalid tag: <tag> (allowed: config, views, lang)' },
] as const;

export const skeletonPlaceholders = [
  { k: 'ModuleName', ph: '{{ModuleName}}', ex: 'Task' },
  { k: 'ModuleNamespace', ph: '{{ModuleNamespace}}', ex: 'TaskManager\\Task' },
  { k: 'ModuleNamespaceJson', ph: '{{ModuleNamespaceJson}}', ex: 'TaskManager\\\\Task' },
  { k: 'moduleName', ph: '{{module-name}}', ex: 'task-manager-task' },
  { k: 'moduleRoute', ph: '{{module-route}}', ex: 'task-manager/task' },
  { k: 'moduleRouteName', ph: '{{module-route-name}}', ex: 'task-manager.task' },
] as const;

export const testInventory = [
  ['Feature/EnableDisableCommandTest.php', 6],
  ['Feature/Generators/MakeClassCommandsTest.php', 16],
  ['Feature/Generators/MakeMigrationCommandsTest.php', 10],
  ['Feature/Generators/MakeModelCommandTest.php', 4],
  ['Feature/Generators/MakeRepositoryCommandTest.php', 10],
  ['Feature/Generators/MakeViewAndConfigCommandsTest.php', 5],
  ['Feature/ModuleDeleteCommandTest.php', 15],
  ['Feature/ModuleListCommandTest.php', 3],
  ['Feature/ModuleMakeCommandTest.php', 24],
  ['Feature/ModuleMigrateCommandsTest.php', 9],
  ['Feature/ModuleProviderStubTest.php', 8],
  ['Feature/ModulePublishCommandTest.php', 3],
  ['Feature/ModuleRouteListCommandTest.php', 5],
  ['Feature/ModuleSeedCommandTest.php', 6],
  ['Feature/ModuleTestCommandTest.php', 6],
  ['Feature/ModulithServiceProviderTest.php', 6],
  ['Feature/PhpunitRunnerTest.php', 3],
  ['Unit/GeneratorRegistryTest.php', 4],
  ['Unit/ModuleManagerTest.php', 21],
  ['Unit/ModuleTest.php', 7],
  ['Unit/NameParserTest.php', 5],
] as const;

if (testInventory.reduce((n, [, c]) => n + c, 0) !== 176) {
  throw new Error('Test inventory must add up to 176 methods');
}

export const commandCatalogue = [
  ['module:make · list · enable · disable · delete', 'ModuleMake/List/Enable/Disable/DeleteCommand', 'class'],
  ['module:migrate · migrate-rollback · migrate-reset · migrate-refresh · migrate-status', 'Migrate\\ModuleMigrate*Command', 'class'],
  ['module:seed · route-list · test · publish', 'ModuleSeed/RouteList/Test/PublishCommand', 'class'],
  ['module:make-<type>  (29 class generators, model included)', 'Make\\MakeClassCommand  (MakeModelCommand for model)', 'instance'],
  ['module:make-repository', 'Make\\MakeRepositoryCommand', 'instance'],
  ['module:make-migration', 'Make\\MakeMigrationCommand', 'instance'],
  ['module:make-view · make-config', 'Make\\MakeViewCommand · MakeConfigCommand', 'instance'],
  ['module:make-*-table  (6 commands)', 'Make\\MakeTableMigrationCommand', 'instance'],
] as const;

export const snippetsCode = `// Get the manager
$manager = app(\\Modulith\\Modules\\ModuleManager::class);   // or the Module facade

// Iterate enabled modules
foreach ($manager->enabled() as $name => $module) {
    echo $module->namespacePath(), ' ', $module->alias(), PHP_EOL;
}

// Resolve what the user typed
$module = $manager->resolve('task-manager/task');`;
