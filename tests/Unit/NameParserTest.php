<?php

namespace Modulith\Tests\Unit;

use Modulith\Support\NameParser;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class NameParserTest extends TestCase
{
    public function test_simple_name(): void
    {
        $this->assertSame(['dirs' => [], 'class' => 'Post'], NameParser::parse('Post'));
    }

    public function test_nested_name_with_slash_or_backslash(): void
    {
        $this->assertSame(['dirs' => ['Admin'], 'class' => 'Post'], NameParser::parse('Admin/Post'));
        $this->assertSame(['dirs' => ['Admin', 'Blog'], 'class' => 'Post'], NameParser::parse('Admin\\Blog\\Post'));
    }

    public function test_parts_are_studly_cased(): void
    {
        $this->assertSame(['dirs' => ['AdminPanel'], 'class' => 'BlogPost'], NameParser::parse('admin_panel/blog_post'));
    }

    public function test_empty_segments_are_ignored(): void
    {
        $this->assertSame(['dirs' => ['Admin'], 'class' => 'Post'], NameParser::parse('/Admin//Post/'));
    }

    #[DataProvider('invalid')]
    public function test_invalid_names_return_null(string $name): void
    {
        $this->assertNull(NameParser::parse($name));
    }

    public static function invalid(): array
    {
        return [['',], ['/'], ['1Post'], ['Po st'], ['Post!'], ['Admin/-Post'], ['Admin/9']];
    }
}
