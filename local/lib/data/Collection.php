<?php

namespace Kimet\Trade\Data;

use Kimet\Trade\Data\Data;

class Collection implements \IteratorAggregate, \Countable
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

    public function get(string $index): ?object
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

    public static function fromArray(array $data, $dataClass): self
    {
        $items = [];
        foreach ($data as $key => $objectData) {
            $objectData["key"] = $key; // Ensure 'code' is set
            $items[$key] = $dataClass::fromArray($objectData);
        }
        return new static($items);
    }

    public static function fromFile(string $pathToFile, $dataClass): self
    {
        if(file_exists($pathToFile)) {

            $data = json_decode(file_get_contents($pathToFile), true);
            //foreach ($data as $key => $item) $data[$key]["key"] = $key;

            return self::fromArray($data, $dataClass);
        }

        return new $dataClass;
    }

    public function reverse(): void
    {
        $this->items = array_reverse($this->items);
    }
}