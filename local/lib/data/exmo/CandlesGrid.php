<?php

namespace Kimet\Trade\Data\Exmo;

//include_once $_SERVER["DOCUMENT_ROOT"] . "/local/lib/data/exmo/CandlesCollection.php";

use Kimet\Trade\Data\Collection;
use Kimet\Trade\Data\Exmo\CandlesChart;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Mapping\Factory\ClassMetadataFactory;
use Symfony\Component\Serializer\Mapping\Loader\AttributeLoader;
use Symfony\Component\Serializer\NameConverter\MetadataAwareNameConverter;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Symfony\Component\Serializer\Serializer;

class CandlesGrid  extends Collection
{
    /**
     * @param CandlesChart[] $items
     */
    public function __construct(array $items = [])
    {
        parent::__construct($items);
    }

    public static function fromArray(array $data, $dataClass = \Kimet\Trade\Data\Exmo\CandlesChart::class): self
    {
        $items = [];
        foreach ($data as $objectData) {

            $item = $dataClass::fromArray($objectData["data"]);
            $item->setTickerCode($objectData["tickerCode"]);
            $items[] = $item;
        }

        return new static($items);
    }

    public static function fromFile(string $pathToFile, $dataClass = \Kimet\Trade\Data\Exmo\CandlesChart::class): self
    {
        global $USER;

        if(file_exists($pathToFile)) {

            $data = json_decode(file_get_contents($pathToFile), true);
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

        $result = [];
        foreach ($this->items as $item) {

            $result[] = [
                'tickerCode' => $item->getTickerCode(),
                'data' => $serializer->normalize($item)
            ];
        }

        return file_put_contents($pathToFile, json_encode($result));
    }
}