<?php

namespace Kimet\Trade\Data\Market;

use Kimet\Trade\Data\Collection;
use Kimet\Trade\Data\Data;
use Kimet\Trade\Data\Market\Point;

class PointsCollection extends Collection
{

    /**
     * @param Points[] $items
     */
    public function __construct(array $items = [])
    {
        parent::__construct($items);
    }

    public static function fromArray(array $data, $dataClass = \Kimet\Trade\Data\Market\Point::class): self
    {
        return parent::fromArray($data, $dataClass);
    }

    public static function fromFile(string $pathToFile, $dataClass = \Kimet\Trade\Data\Market\Point::class): self
    {
        return parent::fromFile($pathToFile, $dataClass);
    }

    public function getByDate(\Bitrix\Main\Type\DateTime $datetime): ?object
    {
        $index = $datetime->format("Y-m-d");
        return self::get($index);
    }
}