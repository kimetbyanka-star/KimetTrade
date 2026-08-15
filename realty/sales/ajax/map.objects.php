<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use Kimet\Trade\Application;

$response = [
    'success' => false,
    'data' => []
];

$CID = intval($_REQUEST["CID"]);

if($CID > 0) {

    $response["success"] = true;

    $iblockId = Application::getEnvConfigParam("realty.iblocks.objects");
    $entity = \Bitrix\Iblock\Model\Section::compileEntityByIblock($iblockId);

    $cityObject = $entity::getList([
        "select" => ["*", "UF_IS_CITY", "UF_STATS", "UF_PREV_STATS", 'UF_R_NAME', "UF_URL"],
        "filter" => [
            "IBLOCK_ID" => $iblockId,
            "ID" => $CID
        ],
    ])->fetchObject();

    $realtyObjects = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
        'select' => ['ID', 'CODE', 'NAME', 'PREVIEW_PICTURE', 'XML_ID', 'IBLOCK_SECTION_ID', 'AVG_PRICE', 'SQUARE_LIVING', 'LATITUDE', 'LONGITUDE', 'SHORT_ADDR', 'DATE_READY', 'INVEST_MERGE', 'IPOTEKA_MERGE', 'DEVELOPER.ELEMENT'],
        'filter' => [
            'STATUS.VALUE' => 2056,
            'IBLOCK_SECTION_ID' => $CID
        ],
        "order" => ["SORT" => "ASC"],
    ])->fetchCollection();

    foreach ($realtyObjects as $realtyObject) {

        $renderImage = false;
        if($realtyObject->getPreviewPicture() > 0) {

            $renderImage = CFile::ResizeImageGet($realtyObject->getPreviewPicture(), array("width" => 250, "height" => 200), BX_RESIZE_IMAGE_PROPORTIONAL_ALT);
        }

        $response["data"][] = [
            "name" => $realtyObject->getName(),
            "description" => $realtyObject->getShortAddr()->getValue(),
            "coords" => [
                $realtyObject->getLongitude()->getValue(),
                $realtyObject->getLatitude()->getValue()
            ],
            "price" => number_format(intval($realtyObject->getAvgPrice()->getValue()), 0, ',', ' '),
            "picture" => $renderImage ? $renderImage["src"] : "",
            "url" => $cityObject->getUfUrl()."object/".$realtyObject->getCode()."/",
        ];
    }
}

header('Content-Type: application/json');
echo json_encode($response);
