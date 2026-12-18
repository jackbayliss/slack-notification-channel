<?php

namespace Illuminate\Notifications\Slack\BlockKit\Blocks;

use Illuminate\Notifications\Slack\Contracts\BlockContract;

class MarkdownBlock implements BlockContract
{
    /**
     * The standard markdown-formatted text for the block.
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
        return [
            'type' => 'markdown',
            'text' => $this->text,
        ];
    }
}
