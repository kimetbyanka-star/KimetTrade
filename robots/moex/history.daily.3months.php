<?php
$_SERVER["DOCUMENT_ROOT"] = realpath(__DIR__ . '/../..');
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use Panychek\MoEx\Security;
use Panychek\MoEx\Exception\ExceptionInterface as MoexException;

$tickers = \Bitrix\Iblock\Elements\ElementTickersTable::getList([
    'select' => ['ID', 'CODE', 'NAME'],
    'filter' => ['ACTIVE' => 'Y', 'VISIBLE.ITEM.XML_ID' => 'Y']
])->fetchCollection();

$startDatetime = new \Bitrix\Main\Type\DateTime();
$startDatetime->add("-3 months");
$finishDatetime = new \Bitrix\Main\Type\DateTime();

$pathHistory = $_SERVER["DOCUMENT_ROOT"].'/data/moex/history/3months/';

foreach($tickers as $ticker) {

    //echo $ticker->getCode()."<br />";
    $security = new Security('#'.$ticker->getCode());
    $data = $security->getHistoricalQuotes($startDatetime->format("Y-m-d"), $finishDatetime->format("Y-m-d"));

    file_put_contents($pathHistory.$ticker->getCode().'.json', json_encode($data));
}