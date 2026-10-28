<?php

namespace Modulith\Generators;

/**
 * Describes a `module:make-*` command that generates a PHP class (and optionally a companion file).
 */
final class GeneratorDefinition
{
    /**
     * @param string $name         Short name, e.g. "controller" (command: module:make-controller)
     * @param string $stub         Default stub name in stubs/generators (without .stub)
     * @param string $dir          Path relative to the module root, e.g. "app/Http/Controllers"
     * @param string $namespace    Namespace part after Modules\X, e.g. "Http\Controllers"
     * @param string $suffix       Class name suffix added automatically when missing, e.g. "Controller"
     * @param string[] $options    Signature fragments for extra options
     * @param array<string, array{stub?: string, dir?: string, namespace?: string}> $variants
     *        option name => stub/dir/namespace override applied when that option is set (the first active one wins)
     * @param array{stub: string, path: string}|null $extra companion file (e.g. a view); use {path} inside path.
     */
    public function __construct(
        public readonly string $name,
        public readonly string $description,
        public readonly string $stub,
        public readonly string $dir,
        public readonly string $namespace = '',
        public readonly string $suffix = '',
        public readonly array $options = [],
        public readonly array $variants = [],
        public readonly ?array $extra = null,
        public readonly string $hint = '',
    ) {
    }

    public function commandName(): string
    {
        return 'module:make-' . $this->name;
    }

    public function signature(): string
    {
        $parts = [
            $this->commandName(),
            '{module : Module name, e.g. Blog or TaskManager/Hamid}',
            '{name : Class name (may include sub-directories, e.g. Admin/Post)}',
            '{--force : Overwrite if it already exists}',
            ...$this->options,
        ];

        return implode(' ', $parts);
    }
}
