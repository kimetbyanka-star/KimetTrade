<?php

namespace Kimet\Trade\Data\Moex;

include_once $_SERVER["DOCUMENT_ROOT"] . "/local/lib/data/exmo/Candle.php";
include_once $_SERVER["DOCUMENT_ROOT"] . "/local/lib/data/market/PointsCollection.php";

use Kimet\Trade\Data\Collection;
use Kimet\Trade\Data\Market\PointsCollection;
use Kimet\Trade\Data\Moex\Candle;

class CandlesCollection extends PointsCollection
{

    /**
     * @param Candle[] $items
     */
    public function __construct(array $items = [])
    {
        parent::__construct($items);
    }

    public static function fromArray(array $data, $dataClass = \Kimet\Trade\Data\Moex\Candle::class): self
    {
        $dataByTime = [];
        foreach($data as $item) $dataByTime[$item["time"]] = $item;
        return parent::fromArray($dataByTime, $dataClass);
    }

    public static function fromFile(string $pathToFile, $dataClass = \Kimet\Trade\Data\Moex\Candle::class): self
    {
        return parent::fromFile($pathToFile, $dataClass);
    }

    public function getByDate(\Bitrix\Main\Type\DateTime $datetime): ?object
    {
        $index = $datetime->format("Y-m-d");
        return self::get($index);
    }
}