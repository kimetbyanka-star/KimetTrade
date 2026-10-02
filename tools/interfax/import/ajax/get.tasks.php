<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$type = trim($_REQUEST["type"]);
if(empty($type)) $type = "all";

$tasks = [];

if($type == "list" || $type == "all") {
//if(false) {

    $tickers = \Bitrix\Iblock\Elements\ElementTickersTable::getList([
        'select' => ['ID', 'CODE', 'NAME', 'INTERFAX_COMPANY_ID'],
        'filter' => ['=ACTIVE' => 'Y', '!INTERFAX_COMPANY_ID.VALUE' => false],
        'order' => ['SORT' => 'ASC']
    ])->fetchCollection();
    foreach ($tickers as $ticker) {

        $urlJson = 'https://www.e-disclosure.ru/api/events/page?companyId=' . $ticker->getInterfaxCompanyId()->getValue() . '&year=' . date("Y");
        $tasks[] = [
            "id" => 0,
            "ticker" => $ticker->getId(),
            "url" => $urlJson,
            "name" => $ticker->getName(),
            "datetime" => date("d.m.Y H:i:s"),
            "type" => "list"
        ];
    }
}

if($type == "detail" || $type == "all") {

    $eventObjects = \Kimet\Trade\Entities\Content\InterfaxEventsTable::getList([
        "filter" => [
            "UF_PROCESSED" => false,
            ">=UF_DATE" => "16.09.2026"//date("d.m.Y"),
        ],
        "limit" => 10,
        "order" => ["UF_DATETIME" => "DESC"]
    ])->fetchCollection();

    foreach ($eventObjects as $eventObject) {

        $urlJson = 'https://www.e-disclosure.ru/portal/event.aspx?EventId=' . $eventObject->getUfEventId();
        $tasks[] = [
            "id" => $eventObject->getId(),
            "ticker" => $eventObject->getUfTickerId(),
            "url" => $urlJson,
            "name" => $eventObject->getUfTitle(),
            "datetime" => $eventObject->getUfDatetime()->format("d.m.Y H:i:s"),
            "type" => "detail"
        ];
    }
}

header('Content-Type: application/json');
echo json_encode([
    "tasks" => $tasks
]);