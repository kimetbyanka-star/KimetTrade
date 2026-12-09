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


    $filter = [
        'STATUS.VALUE' => 2056,
        'IBLOCK_SECTION_ID' => $cityObject->getId()
    ];

    $filterData = [];
    if($_SESSION["realty_sales_filter"] && array_key_exists($cityObject->getId(), $_SESSION["realty_sales_filter"])) {

        $filterData = $_SESSION["realty_sales_filter"][$cityObject->getId()];

        if($filterData["nameObject"]) $filter['%NAME'] = $filterData["nameObject"];
        if($filterData["nameDeveloper"]) $filter['%DEVELOPER.ELEMENT.NAME'] = $filterData["nameDeveloper"];
        if($filterData["avgPriceMin"] > 0) $filter['>=AVG_PRICE.VALUE'] = $filterData["avgPriceMin"];
        if($filterData["avgPriceMax"] > 0) $filter['<=AVG_PRICE.VALUE'] = $filterData["avgPriceMax"];
        if($filterData["checkSaleObjects"]) $filter['>ELEM_LIVING_SALE_CNT.VALUE'] = 0;
    }

    $realtyObjectsListUseCase = new \Kimet\UseCase\Realty\RealtyObjectsList($filter, ["SORT" => "ASC"], ['ID', 'CODE', 'NAME', 'PREVIEW_PICTURE', 'XML_ID', 'IBLOCK_SECTION_ID', 'AVG_PRICE', 'SQUARE_LIVING', 'LATITUDE', 'LONGITUDE', 'SHORT_ADDR', 'DATE_READY', 'INVEST_MERGE', 'IPOTEKA_MERGE', 'DEVELOPER.ELEMENT'], 0);
    $realtyObjectsList = $realtyObjectsListUseCase->getList();

    $realtyObjectsCollection = $realtyObjectsList->fetchCollection();

    foreach ($realtyObjectsCollection as $realtyObject) {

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
