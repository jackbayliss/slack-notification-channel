<?php

namespace Illuminate\Tests\Notifications\Slack\Unit\Blocks;

use Illuminate\Notifications\Slack\BlockKit\Blocks\MarkdownBlock;
use Illuminate\Tests\Notifications\Slack\TestCase;
use InvalidArgumentException;

class MarkdownBlockTest extends TestCase
{
    public function test_the_text_cannot_exceed_12000_characters(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Maximum length for the text field is 12000 characters.');

        $block = new MarkdownBlock(str_repeat('a', 12001));

        $block->toArray();
    }
}
