<?php

namespace Modular\Support;

use Illuminate\Filesystem\Filesystem;

/**
* Reads and renders the generator stubs.
*
* If the project has a `stubs/modular/generators/{name}.stub` file
* (after `vendor:publish --tag=modular-stubs`), it is used instead of the package's default stub.
*/
final class Stubs
{
    public static function packagePath(string $name): string
    {
        return dirname(__DIR__, 2) . '/stubs/generators/' . $name . '.stub';
    }

    public static function get(Filesystem $files, string $name): string
    {
        $custom = base_path('stubs/modular/generators/' . $name . '.stub');

        return $files->get($files->exists($custom) ? $custom : self::packagePath($name));
    }

    /**
    * @param array<string, string> $replacements Key without {{}}, e.g. ['class' => 'Foo']
    */
    public static function render(string $stub, array $replacements): string
    {
        $search = [];
        foreach (array_keys($replacements) as $key) {
            $search[] = '{{ ' . $key . ' }}';
        }

        return str_replace($search, array_values($replacements), $stub);
    }
}