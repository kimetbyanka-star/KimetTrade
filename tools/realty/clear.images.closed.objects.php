<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("not_show_nav_chain", "Y");
$APPLICATION->SetTitle("НЕДВИЖИМОСТЬ: УДАЛЕНИЕ КАРТИНОК");

$realtyObjects = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
    'select' => ['ID', 'CODE', 'NAME', 'XML_ID'],
    'filter' => [
        '!STATUS.VALUE' => 2056
    ]
])->fetchCollection();

$objectIds = [];
foreach ($realtyObjects as $realtyObject) {

    $objectIds[] = $realtyObject->getId();
}

$files = \Kimet\Trade\Entities\Content\RealtyObjectsPhotosTable::getList([
    'filter' => [
        'UF_OBJECT_ID' => $objectIds
    ]
])->fetchCollection();

foreach ($files as $file) {

    $fileId = $file->getUfFile();
    $fileInfo = \CFile::GetById($fileId);
    \CFile::Delete($fileId);
    $file->delete();
    echo $fileId." ";
}

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");