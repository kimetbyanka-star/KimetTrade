<?php

if(empty($PERIOD)) die();

use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Mapping\Factory\ClassMetadataFactory;
use Symfony\Component\Serializer\Mapping\Loader\AttributeLoader;
use Symfony\Component\Serializer\NameConverter\MetadataAwareNameConverter;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Symfony\Component\Serializer\Serializer;

$_SERVER["DOCUMENT_ROOT"] = realpath(__DIR__ . '/../..');
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$tickers = \Bitrix\Iblock\Elements\ElementTickersTable::getList([
    'select' => ['ID', 'CODE', 'NAME', 'PERIODS.ITEM'],
    'filter' => [/*'ID' => 2037, */'ACTIVE' => 'Y', 'IBLOCK_SECTION_ID' => 9, 'VISIBLE.ITEM.XML_ID' => 'Y', 'PERIODS.ITEM.XML_ID' => $PERIOD],
    'order' => ['SORT' => 'ASC']
])->fetchCollection();

$encoders = [new JsonEncoder()];
$classMetadataFactory = new ClassMetadataFactory(new AttributeLoader());
$nameConverter = new MetadataAwareNameConverter($classMetadataFactory);
$normalizers = [new ObjectNormalizer($classMetadataFactory, $nameConverter)];
$serializer = new Serializer($normalizers, $encoders);

$connector = new \Kimet\Trade\Connectors\ExmoHttpConnector();
$pathHistory = $_SERVER["DOCUMENT_ROOT"].'/data/exmo/history/60frames/';
$pathPoints = $_SERVER["DOCUMENT_ROOT"].'/data/exmo/points/';
$pathGrids = $_SERVER["DOCUMENT_ROOT"].'/data/exmo/grids/';

$grid = new \Kimet\Trade\Data\Exmo\CandlesGrid();
foreach($tickers as $ticker) {

    $periods = $ticker->getPeriods();
    foreach($periods as $period) {

        $periodCode = $period->getItem()->getXmlId();

        if($periodCode !== $PERIOD) continue;

        $endTime = time();
        $startTime = $endTime - 3000 * match ($periodCode) {
                'M1' => 60,
                'M5' => 60 * 5,
                'M15' => 60 * 15,
                'M30' => 60 * 30,
                'M60' => 60 * 60,
                'M120' => 60 * 60 * 2,
                'M240' => 60 * 60 * 4,
                'D' => 60 * 60 * 24,
                'W' => 60 * 60 * 24 * 7,
                'M' => 60 * 60 * 24 * 30,
                default => 60 * 60
            };

        $exmoPeriod = $periodCode;
        if (preg_match('/^M[0-9]+$/iu', $periodCode)) $exmoPeriod = mb_substr($periodCode, 1);

        echo $startTime."<br />";
        echo date('Y-m-d H:i:s', $startTime) . ' - ' . date('Y-m-d H:i:s', $endTime) . ' ' . $ticker->getCode() . ' ' . $periodCode . '<br />';

        $data = $connector->getWideCandles($ticker->getCode(), $exmoPeriod, $startTime, $endTime);

        if(count($data) > 0) {

            file_put_contents($pathHistory . $ticker->getCode(). '.' . $periodCode . '.json', $serializer->serialize($data, 'json'));

            $importantPoints = [];
            $filePoints = $pathPoints . $ticker->getCode(). '.' . $periodCode . '.json';
            if(file_exists($filePoints)) $importantPoints = json_decode(file_get_contents($filePoints), true);

            $data->recalcExtremums(15);
            $data->calculateImportantPoints();

            /*if($ticker->getCode() == "SHIB_USDT") {

                foreach($data as $candle) {

                    if($candle->getExtremum() !== 0 && $candle->getImportant()) {
                        echo $candle->getTimestamp()." - ".date("d.m.Y H:i:s", $candle->getTimestamp())."\n";
                    }
                }

                exit;
            }*/

            $bUpdate = false;
            $updateImportantPoints = $serializer->normalize($data->getImportantPoints());
            $timestamps = array_column($importantPoints, "t");

            foreach($updateImportantPoints as $point) {

                if(!in_array($point["t"], $timestamps)) {

                    $importantPoints[] = $point;
                    $bUpdate = true;
                }
            }

            if($bUpdate) file_put_contents($filePoints, json_encode($importantPoints));

            $gridItem = $data->get2Points($data->count() - 2);
            $gridItem->setTickerCode($ticker->getCode());

            $grid->add($gridItem);
        }
    }
}

$fileGrids = $pathGrids . 'index.' . $PERIOD . '.json';
$grid->toFile($fileGrids);