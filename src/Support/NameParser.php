<?php

namespace Modulith\Support;

use Illuminate\Support\Str;

final class NameParser
{
    /**
     * "Admin/PostController" -> ['dirs' => ['Admin'], 'class' => 'PostController']
     * Each segment must start with a letter and contain only letters, digits or underscores. The separator is / or \.
     *
     * @return array{dirs: string[], class: string}|null  null means the name is invalid
     */
    public static function parse(string $raw): ?array
    {
        $parts = array_values(array_filter(
            explode('/', str_replace('\\', '/', $raw)),
            fn (string $p) => trim($p) !== ''
        ));

        if ($parts === []) {
            return null;
        }

        foreach ($parts as $part) {
            if (! preg_match('/^[A-Za-z][A-Za-z0-9_]*$/', $part)) {
                return null;
            }
        }

        $parts = array_map(fn (string $p) => Str::studly($p), $parts);

        return [
            'dirs' => array_slice($parts, 0, -1),
            'class' => end($parts),
        ];
    }
}
