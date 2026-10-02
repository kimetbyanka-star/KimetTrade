<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$productId = trim($_REQUEST["id"]);

$response = \Kimet\Trade\Data\System\Response::fromArray([]);

$productObject = \Bitrix\Iblock\Elements\ElementProductsTable::getList([
    'select' => ['ID', 'CODE', 'NAME', 'MULTIPLICITY', 'INFLATION_MM', 'INFLATION_SUMY', 'UNIT.ITEM'],
    'filter' => [
        '=ACTIVE' => 'Y',
        'ID' => $productId
    ],
    'order' => [
        'SORT' => 'ASC'
    ],
])->fetchObject();

if($productObject) {

    $multiplicity = $productObject->getMultiplicity()->getValue();

    $dateStart = new \Bitrix\Main\Type\DateTime();
    $dateStart->add("-12 months");
    $dateFinish = new \Bitrix\Main\Type\DateTime();

    $estimations = \Kimet\Trade\Entities\Content\ProductPricesHistoryTable::getList([
        'select' => ['ID', 'UF_MULTIPLICITY', 'UF_PRICE', 'UF_DATETIME'],
        'filter' => [
            'UF_PRODUCT' => $productObject->getId(),
            '>UF_DATETIME' => $dateStart
        ],
        'order' => ['UF_DATETIME' => 'ASC']
    ])->fetchCollection()->getAll();

    $currentEstimation = $nextEstimation = current($estimations);

    $pricesData = [];
    $multiplicityData = [];
    while (($dateFinish->getTimestamp() - $dateStart->getTimestamp()) / 24 >= 0) {

        while (($nextEstimation != false) && ($nextEstimation->getUfDatetime()->getTimestamp() <= $dateStart->getTimestamp())) {
            $currentEstimation = $nextEstimation;
            $tmpEstimation = next($estimations);
            if ($tmpEstimation) $nextEstimation = $tmpEstimation;
            else break;
        }

        if ($currentEstimation) {

            if($currentEstimation->getUfMultiplicity() !== $multiplicity) $price = round(($currentEstimation->getUfPrice() / $currentEstimation->getUfMultiplicity()) * $multiplicity, 2);
            else $price = $currentEstimation->getUfPrice();

            $pricesData[] = [ ($dateStart->getTimestamp() * 1000), $price ];
            $multiplicityData[] = [ ($dateStart->getTimestamp() * 1000), $currentEstimation->getUfMultiplicity() ];
        }
        $dateStart->add("1 day");
    }

    $response->setParam("pricesData", $pricesData);
    $response->setParam("multiplicityData", $multiplicityData);
    $response->setParam("price", $price);
    $response->setParam("unit", $productObject->getUnit()->getItem()->getValue());
    $response->setParam("inflationMM", $productObject->getInflationMM()->getValue());
    $response->setParam("inflationSumy", $productObject->getInflationSumy()->getValue());
    $response->setParam("title", $productObject->getName());
    $response->setSuccess(true);
}

$response->output();