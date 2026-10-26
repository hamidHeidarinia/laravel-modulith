<?php

namespace Modular\Generators;

/**
* Describes a `module:make-*` command that generates a PHP class (and, if needed, an accompanying file).
*/
final class GeneratorDefinition
{
    /**
    * @param string $name Short name, e.g. "controller" (command: module:make-controller)
    * @param string $stub Default stub name in stubs/generators (without .stub)
    * @param string $dir Path relative to the module root, e.g. "app/Http/Controllers"
    * @param string $namespace The namespace part after Modules\X, e.g. "Http\Controllers"
    * @param string $suffix Automatic class name suffix (if missing), e.g. "Controller"
    * @param string[] $options Signature fragments for additional options
    * @param array<string, array{stub?: string, dir?: string, namespace?: string}> $variants
    * Option name => replacement stub/dir/namespace when that option is enabled (the first enabled one wins)
    * @param array{stub: string, path: string}|null $extra Auxiliary file (e.g. a view). Use {path} in path.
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
            '{name : Class name (may include a subdirectory, e.g. Admin/Post)}',
            '{--force : Overwrite if it already exists}',
            ...$this->options,
        ];

        return implode(' ', $parts);
    }
}