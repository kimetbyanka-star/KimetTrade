<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$id = intval($_REQUEST['id']);
$tickerId = intval($_REQUEST['ticker']);
$type = trim($_REQUEST['type']);
$data = $_REQUEST['data'];

$response = \Kimet\Trade\Data\System\Response::fromArray([]);

if(!empty($data) && $tickerId > 0) {

    if($type == "list") {

        $data = json_decode($_REQUEST['data'], true);

        foreach ($data as $itemData) {

            $eventDate = new \Bitrix\Main\Type\DateTime($itemData["eventDate"], "Y-m-d\TH:i:s");
            $pubDate = new \Bitrix\Main\Type\DateTime($itemData["pubDate"], "Y-m-d\TH:i:s");
            $eventId = $itemData["pseudoGUID"];
            $title = $itemData["eventName"];

            $eventObject = \Kimet\Trade\Entities\Content\InterfaxEventsTable::getList([
                "filter" => [
                    "UF_EVENT_ID" => $eventId
                ]
            ])->fetchObject();
            if (!$eventObject) {

                $eventObject = \Kimet\Trade\Entities\Content\InterfaxEventsTable::createObject();
                $eventObject->setUfEventId($eventId);
                $eventObject->setUfTickerId($tickerId);
                $eventObject->setUfTitle($title);
                $eventObject->setUfDatetime($pubDate);
                $eventObject->setUfDate($eventDate);

                $eventObject->save();
            }
        }

        $response->setSuccess(true);

    } else if($type == "detail") {

        $data = base64_decode($data);
        preg_match('/<div id="cont_wrap">(.*?)<\/div>\s+?<div class="zero_block"/si', $data, $regs);
        $data = trim(strip_tags($regs[1]));

        if(empty($data)) {

            $response->setParam("message", "Данные не получены");

        } else {

            $routerObject = \Bitrix\Iblock\Elements\ElementAIChatsTable::getList([
                'select' => ['ID', 'CODE', 'NAME', 'TOKEN', 'CLASS', 'SORT'],
                'filter' => ['ACTIVE' => 'Y'],
                'order' => ['SORT' => 'ASC', 'ID' => 'ASC'],
                'limit' => 1
            ])->fetchObject();

            if ($routerObject) {

                $class = $routerObject->getClass()->getValue();
                $openRouter = new $class($routerObject);

                $messages = [
                    [
                        'role' => 'user',
                        'content' => $data . "\n\n\n" .
                            "Сформируй кратко информацию по событию, желательно не более 2-3 предложений.\n"
                    ]
                ];

                $openRouter->setProxy("127.0.0.1:9050");
                $aiResponse = $openRouter->chat($messages, false);

                if ($aiResponse->choices) {

                    foreach ($aiResponse->choices as $choice) {

                        if ($choice->message && $choice->message->content) {

                            $content = trim($choice->message->content);
                            $reasoning = trim($choice->message->reasoning);

                            $eventObject = \Kimet\Trade\Entities\Content\InterfaxEventsTable::getById($id)->fetchObject();
                            $eventObject->setUfContent($content);
                            $eventObject->setUfProcessed(true);
                            $eventObject->save();

                            $response->setSuccess(true);
                            break;
                        }
                    }

                } else {

                    $response->setParam("message", $aiResponse ? $aiResponse->error->message : "Нет ответа от нейросети");
                    $openRouter->getRouterObject()->setSort($openRouter->getRouterObject()->getSort() + 1);
                    $openRouter->getRouterObject()->save();
                }
            }
        }
    }
}

$response->output();