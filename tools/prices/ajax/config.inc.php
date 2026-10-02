<?php

use Kimet\Trade\Application;

$step = trim($_REQUEST["step"]);
$tasks = [];

$productObjects = \Bitrix\Iblock\Elements\ElementProductsTable::getList([
    'select' => ['ID', 'CODE', 'NAME', 'URL'],
    'filter' => [
        '=ACTIVE' => 'Y',
        [
            'LOGIC' => 'OR',
            'DATE_UPDATED.VALUE' => false,
            '!DATE_UPDATED.VALUE' => (new \Bitrix\Main\Type\DateTime())->format('Y-m-d'),
        ]
    ],
    'order' => [
        'DATE_UPDATED.VALUE' => 'ASC'
    ],
    'limit' => 2
])->fetchCollection();

foreach($productObjects as $productObject) {

    $tasks[] = [
        'code' => 'products-' . $productObject->getId(),
        'name' => 'Загрузка продукта: ' . $productObject->getName(),
        'url' => $productObject->getUrl()->getValue(),
        'method' => 'get',
        'class' => \Kimet\Trade\Tasks\Realty\Import\ImportObjectsTask::class,
        'done' => false,
        'step' => 'magnit',
        'rawData' => true,
        'params' => [
            'id' => $productObject->getId()
        ]
    ];
}