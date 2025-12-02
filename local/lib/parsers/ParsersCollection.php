<?php

namespace Kimet\Trade\Parsers;

use Kimet\Trade\Parsers\BaseParser;

class ParsersCollection implements \IteratorAggregate, \Countable
{
    /**
     * @var array
     */
    protected array $items = [];

    public function __construct(array $items = [])
    {
        $this->items = $items;
    }

    public function add(object $item): void
    {
        $this->items[] = $item;
    }

    public function get(int $index): ?object
    {
        return $this->items[$index] ?? null;
    }

    public function all(): array
    {
        return $this->items;
    }

    public function count(): int
    {
        return count($this->items);
    }

    public function getIterator(): \ArrayIterator
    {
        return new \ArrayIterator($this->items);
    }
}