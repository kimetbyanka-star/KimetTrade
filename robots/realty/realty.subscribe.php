<?php

$_SERVER["DOCUMENT_ROOT"] = realpath(__DIR__ . '/../..');
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$emails = \Bitrix\Iblock\Elements\ElementRealtyEmailsTable::getList([
    "select" => ["ID", "NAME", "CODE", "PREVIEW_TEXT", "TEMPLATE", "CONTACT", "EMAIL"],
    "filter" => [
        "ACTIVE" => "Y",
        "=SENDED.VALUE" => false,
        [
            'LOGIC' => 'OR',
            ["=DATETIME_SEND.VALUE" => false],
            ["<DATETIME_SEND.VALUE" => date("Y-m-d H:i:s")],
        ]
    ],
    "limit" => 3
])->fetchCollection();
foreach ($emails as $email) {

    $arEventFields = [
        "ID"  => $email->getId(),
        "NAME" => $email->getName(),
        "CODE" => $email->getCode(),
        "CONTACT" => $email->getContact()->getValue(),
        //"EMAIL" => "promo@byanka.ru"
        "EMAIL" => $email->getEmail()->getValue()
    ];

    $params = json_decode($email->getPreviewText(), true);
    if(count($params) > 0) {
        foreach ($params as $key => $value) {
            $arEventFields[$key] = $value;
        }
    }

    $siteId = "s1";
    CEvent::Send($email->getTemplate()->getValue(), $siteId, $arEventFields);

    $email->setSended(2061);
    $email->setSendedDatetime(new \Bitrix\Main\Type\DateTime());
    $email->save();
}
