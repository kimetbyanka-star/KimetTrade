<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$response = [
    'success' => false,
    'data' => []
];

$ID = intval($_REQUEST["ID"]);

if($ID > 0) {

    $realtyObject = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
        'select' => ['ID', 'CODE', 'NAME', 'LATITUDE', 'LONGITUDE', 'SHORT_ADDR'],
        'filter' => [
            'ID' => $ID
        ]
    ])->fetchObject();

    if(!$USER->IsAdmin()) \Kimet\Trade\Repository\Realty\ViewsRepository::touch(false, $ID, false, false, false, true, false);

    $response["success"] = true;
    $response["data"] = [
        "name" => $realtyObject->getName(),
        "description" => $realtyObject->getShortAddr()->getValue(),
        "coords" => [
            $realtyObject->getLongitude()->getValue(),
            $realtyObject->getLatitude()->getValue()
        ]
    ];
}

header('Content-Type: application/json');
echo json_encode($response);
