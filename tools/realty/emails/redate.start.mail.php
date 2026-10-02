<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$startDate = new \Bitrix\Main\Type\DateTime("18.08.2026");
$startDateTime = clone $startDate;
$startDateTime->add("8 hours");

$emailsInDay = 15;
$emailsCnt = 0;

$realtyEmails = \Bitrix\Iblock\Elements\ElementRealtyEmailsTable::getList([
    'select' => ['ID', 'DATETIME_SEND'],
    'filter' => [
        'ACTIVE' => 'Y',
        "=SENDED.VALUE" => false,
    ]
])->fetchCollection();

foreach ($realtyEmails as $realtyEmail) {

    $emailsCnt++;

    echo $startDateTime->format("d.m.Y H:i:s")."<br />";

    $realtyEmail->setDatetimeSend($startDateTime->format("Y-m-d H:i:s"));
    $realtyEmail->save();

    if($emailsCnt % $emailsInDay == 0) {

        do {
            $startDate->add("1 day");
            $dayOfWeek = $startDate->format('N');
        } while ($dayOfWeek == 6 || $dayOfWeek == 7);

        $startDateTime = clone $startDate;
        $startDateTime->add("8 hours");

    } else {

        $random = rand(20, 60);
        $startDateTime->add($random." minutes");
    }

}
