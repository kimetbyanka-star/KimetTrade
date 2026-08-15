<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$realtyEmails = \Bitrix\Iblock\Elements\ElementRealtyEmailsTable::getList([
    'select' => ['ID', 'DATETIME_SEND'],
    'filter' => [
        'ACTIVE' => 'Y',
        "=SENDED.VALUE" => false,
    ]
])->fetchCollection();

foreach ($realtyEmails as $realtyEmail) {

    $date = ($realtyEmail->getDatetimeSend()->getValue());
    $dayOfWeek = date('N', strtotime($date));
    var_dump($dayOfWeek);
    exit;
}
