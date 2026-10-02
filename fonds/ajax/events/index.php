<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$code = trim($_REQUEST["code"]);

$response = \Kimet\Trade\Data\System\Response::fromArray([]);

$tickerObject = \Bitrix\Iblock\Elements\ElementTickersTable::getList([
    'select' => ['ID', 'CODE', 'NAME', 'SHORTNAME'],
    'filter' => ['=ACTIVE' => 'Y', 'CODE' => $code],
    'order' => ['SORT' => 'ASC']
])->fetchObject();

if($tickerObject) {

    $eventObjects = \Kimet\Trade\Entities\Content\InterfaxEventsTable::getList([
        "filter" => [
            "UF_TICKER_ID" => $tickerObject->getId(),
            "UF_PROCESSED" => true
        ],
        "limit" => 500,
        "order" => ["UF_DATE" => "DESC", "UF_DATETIME" => "DESC"]
    ]);

    $events = [];
    foreach ($eventObjects->fetchCollection() as $eventObject) {

        $events[] = [
            "id" => $eventObject->getId(),
            "title" => $eventObject->getUfTitle(),
            "date" => $eventObject->getUfDate()->format("d.m.Y"),
            "datetime" => $eventObject->getUfDatetime()->format("d.m.Y H:i:s"),
            "content" => $eventObject->getUfContent(),
            "processed" => $eventObject->getUfProcessed()
        ];
    }

    $response->setParam("events", $events);
}

$response->setSuccess(true);
$response->output();