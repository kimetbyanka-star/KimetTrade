<?php

if(empty($PERIOD)) die();

use Kimet\Trade\Application;
use \Kimet\Trade\Connectors\TBankHttpConnector;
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
    'filter' => ['ACTIVE' => 'Y', 'IBLOCK_SECTION_ID' => 4, 'VISIBLE.ITEM.XML_ID' => 'Y', 'PERIODS.ITEM.XML_ID' => $PERIOD],
])->fetchCollection();

$encoders = [new JsonEncoder()];
$classMetadataFactory = new ClassMetadataFactory(new AttributeLoader());
$nameConverter = new MetadataAwareNameConverter($classMetadataFactory);
$normalizers = [new ObjectNormalizer($classMetadataFactory, $nameConverter)];
$serializer = new Serializer($normalizers, $encoders);

$connector = \Kimet\Trade\Connectors\TBankHttpConnector::getInstance();
$connector->setToken(Application::getEnvConfigParam('tbank.token'));

$pathHistory = $_SERVER["DOCUMENT_ROOT"].'/data/moex/history/60frames/';

foreach($tickers as $ticker) {

    $periods = $ticker->getPeriods();
    foreach($periods as $period) {

        $periodCode = $period->getItem()->getXmlId();

        if($periodCode !== $PERIOD) continue;

        $tbankPeriod = $connector->innerPeriodCode2OExternal($periodCode);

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
                'M' => 60 * 60 * 24 * 30
            };

        echo date('Y-m-d H:i:s', $startTime) . ' - ' . date('Y-m-d H:i:s', $endTime) . ' ' . $ticker->getCode() . ' ' . $periodCode . '<br />';

        $data = $connector->getWideCandles($ticker->getCode()."_TQBR", $tbankPeriod, $startTime, $endTime);
        if (count($data) > 0) file_put_contents($pathHistory . $ticker->getCode() . '.' . $periodCode . '.json', $serializer->serialize($data, 'json'));
    }
}