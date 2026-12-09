<?php

namespace Kimet\Trade\Data;

use Kimet\Trade\Data\Data;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Mapping\Factory\ClassMetadataFactory;
use Symfony\Component\Serializer\Mapping\Loader\AttributeLoader;
use Symfony\Component\Serializer\NameConverter\MetadataAwareNameConverter;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Symfony\Component\Serializer\Serializer;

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

    public function add(object $item, string $key = null): void
    {
        if ($key !== null) $this->items[$key] = $item;
        else $this->items[] = $item;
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

    public function end(): ?object
    {
        if($this->items) $item = end($this->items);
        return $item ?? null;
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

    public function getSubCollection(int $offset, $length = null): self {

        return new static(array_slice($this->items, $offset, $length));
    }

    public static function fromFile(string $pathToFile, $dataClass): self
    {
        if(file_exists($pathToFile)) {

            $data = json_decode(file_get_contents($pathToFile), true);
            //foreach ($data as $key => $item) $data[$key]["key"] = $key;

            if(!$data) $data = [];

            return self::fromArray($data, $dataClass);
        }

        return new $dataClass;
    }

    public function toFile(string $pathToFile): int
    {
        $encoders = [new JsonEncoder()];
        $classMetadataFactory = new ClassMetadataFactory(new AttributeLoader());
        $nameConverter = new MetadataAwareNameConverter($classMetadataFactory);
        $normalizers = [new ObjectNormalizer($classMetadataFactory, $nameConverter)];
        $serializer = new Serializer($normalizers, $encoders);

        return file_put_contents($pathToFile, $serializer->serialize($this, 'json'));
    }

    public function reverse(): void
    {
        $this->items = array_reverse($this->items);
    }
}