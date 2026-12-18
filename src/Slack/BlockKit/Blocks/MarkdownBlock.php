<?php

namespace Illuminate\Notifications\Slack\BlockKit\Blocks;

use Illuminate\Notifications\Slack\Contracts\BlockContract;
use InvalidArgumentException;

class MarkdownBlock implements BlockContract
{
    /**
     * The standard markdown-formatted text for the block.
     *
     * Maximum length for the text in this field is 12000 characters.
     */
    protected string $text;

    /**
     * Create a new markdown block instance.
     */
    public function __construct(string $text)
    {
        $this->text = $text;
    }

    /**
     * Get the instance as an array.
     */
    public function toArray(): array
    {
        if (mb_strlen($this->text) > 12000) {
            throw new InvalidArgumentException('Maximum length for the text field is 12000 characters.');
        }

        return [
            'type' => 'markdown',
            'text' => $this->text,
        ];
    }
}
