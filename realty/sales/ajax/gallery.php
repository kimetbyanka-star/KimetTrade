<?php

use Kimet\Trade\Entities\Content\RealtyObjectsPhotosTable;

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$ID = intval($_REQUEST["ID"]);

$response = [
    'success' => false,
    'data' => []
];

$photosCollection = RealtyObjectsPhotosTable::getList([
    "filter" => ["UF_OBJECT_ID" => $ID]
])->fetchCollection();

if(count($photosCollection)) $response["success"] = true;

foreach($photosCollection as $photo) {

    $image = CFile::GetById($photo->getUfFile())->Fetch();
    $thumb = CFile::ResizeImageGet($photo->getUfFile(), Array("width" => 400, "height" => 300), BX_RESIZE_IMAGE_PROPORTIONAL_ALT);

    $response["data"][] = [
        "src" => $image["SRC"],
        "thumb" => $thumb["src"],
        "subHtml" => '<p>Процесс строительства: '.$photo->getUfPeriod().'</p>'
    ];
}

header('Content-Type: application/json');
echo json_encode($response);
