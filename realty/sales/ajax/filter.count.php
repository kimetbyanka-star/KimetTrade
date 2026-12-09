<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use Kimet\Trade\Application;

$response = \Kimet\Trade\Data\System\Response::fromArray([]);

$cityId = intval($_REQUEST["cityId"]);
$nameObject = trim($_REQUEST["nameObject"]);
$nameDeveloper = trim($_REQUEST["nameDeveloper"]);
$avgPriceMin = intval(preg_replace("/[^\d]+/iu", "", $_REQUEST["avgPriceMin"]));
$avgPriceMax = intval(preg_replace("/[^\d]+/iu", "", $_REQUEST["avgPriceMax"]));
$checkSaleObjects = ($_REQUEST["checkSaleObjects"] == "Y");

$filter = [
    'STATUS.VALUE' => 2056,
    'IBLOCK_SECTION_ID' => $cityId
];

if($nameObject) $filter['%NAME'] = $nameObject;
if($nameDeveloper) $filter['%DEVELOPER.ELEMENT.NAME'] = $nameDeveloper;
if($avgPriceMin > 0) $filter['>=AVG_PRICE.VALUE'] = $avgPriceMin;
if($avgPriceMax > 0) $filter['<=AVG_PRICE.VALUE'] = $avgPriceMax;
if($checkSaleObjects) $filter['>ELEM_LIVING_SALE_CNT.VALUE'] = 0;

$realtyObjectsListUseCase = new \Kimet\UseCase\Realty\RealtyObjectsList($filter, ["SORT" => "ASC"], ['ID', 'CODE', 'NAME', 'PREVIEW_PICTURE', 'XML_ID', 'IBLOCK_SECTION_ID', 'AVG_PRICE', 'SQUARE_LIVING', 'SHORT_ADDR', 'DATE_READY', 'INVEST_MERGE', 'IPOTEKA_MERGE', 'DEVELOPER.ELEMENT', 'TITLE'], 0);

$realtyObjectsList = $realtyObjectsListUseCase->getList();

$response->setParam('count', $realtyObjectsListUseCase->getNav()->getRecordCount());
$response->setSuccess(true);

$response->output();