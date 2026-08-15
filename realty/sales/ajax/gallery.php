<?php

use Kimet\Trade\Entities\Content\RealtyObjectsPhotosTable;

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$ID = intval($_REQUEST["ID"]);
$FID = intval($_REQUEST["FID"]);

$response = [
    'success' => false,
    'data' => []
];

if($ID > 0) {

    $photosCollection = RealtyObjectsPhotosTable::getList([
        "filter" => ["UF_OBJECT_ID" => $ID]
    ])->fetchCollection();

    if (count($photosCollection)) $response["success"] = true;

    if (!$USER->IsAdmin()) \Kimet\Trade\Repository\Realty\ViewsRepository::touch(false, $ID, true, false, false, false, false);

    foreach ($photosCollection as $photo) {

        $image = CFile::GetById($photo->getUfFile())->Fetch();
        $thumb = CFile::ResizeImageGet($photo->getUfFile(), array("width" => 400, "height" => 300), BX_RESIZE_IMAGE_PROPORTIONAL_ALT);

        $response["data"][] = [
            "src" => $image["SRC"],
            "thumb" => $thumb["src"],
            "subHtml" => '<p>Процесс строительства: ' . $photo->getUfPeriod() . '</p>'
        ];
    }

} else if($FID > 0) {

    $flatObject = \Kimet\Trade\Entities\Content\RealtyObjectsFlatsTable::getList([
        "filter" => [
            "ID" => $FID,
        ],
        "runtime" => [
            new \Bitrix\Main\Entity\ReferenceField(
                'PLAN',
                \Bitrix\Iblock\Elements\ElementRealtyObjectPlansTable::class,
                ['=this.UF_PLAN' => 'ref.ID'] // или другое поле связи
            )
        ],
        "select" => ["*", "PLAN.PREVIEW_PICTURE", "PLAN.DETAIL_PICTURE"]
    ])->fetchObject();

    if ($flatObject) $response["success"] = true;

    if (!$USER->IsAdmin()) \Kimet\Trade\Repository\Realty\ViewsRepository::touch(false, $FID, false, false, true, false, false);

    $plan = $flatObject->get("PLAN");

    if($plan && $plan->getPreviewPicture()) {

        $image = CFile::GetById($plan->getPreviewPicture())->Fetch();
        $thumb = CFile::ResizeImageGet($plan->getPreviewPicture(), array("width" => 400, "height" => 300), BX_RESIZE_IMAGE_PROPORTIONAL_ALT);

        $response["data"][] = [
            "src" => $image["SRC"],
            "thumb" => $thumb["src"],
            "subHtml" => '<p>Планировка квартиры</p>'
        ];
    }

    if($plan && $plan->getDetailPicture()) {

        $image = CFile::GetById($plan->getDetailPicture())->Fetch();
        $thumb = CFile::ResizeImageGet($plan->getDetailPicture(), array("width" => 400, "height" => 300), BX_RESIZE_IMAGE_PROPORTIONAL_ALT);

        $response["data"][] = [
            "src" => $image["SRC"],
            "thumb" => $thumb["src"],
            "subHtml" => '<p>Планировка этажа</p>'
        ];
    }
}

header('Content-Type: application/json');
echo json_encode($response);
