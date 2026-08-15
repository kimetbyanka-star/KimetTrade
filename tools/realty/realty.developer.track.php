<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$id = intval($_REQUEST["id"]);

if($id > 0) {

    $email = \Bitrix\Iblock\Elements\ElementRealtyEmailsTable::getList([
        "select" => ["ID"],
        "filter" => [
            "ID" => $id,
        ]
    ])->fetchObject();

    if ($email) {

        $currentTime = new \Bitrix\Main\Type\DateTime();
        $email->setReaded(2062);
        $email->setReadedDatetime($currentTime->format("Y-m-d H:i:s"));
        $email->save();
    }
}

$transparentGif = base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7');
header('Content-Type: image/gif');
header('Content-Length: ' . strlen($transparentGif));
echo $transparentGif;
