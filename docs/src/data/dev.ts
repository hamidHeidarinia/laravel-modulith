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
