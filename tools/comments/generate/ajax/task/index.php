<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$permission = \Kimet\Trade\Permissions::get("commentsGenerate");
$response = \Kimet\Trade\Data\System\Response::fromArray([]);

$entityTypes = $_REQUEST["entityTypes"] ?? [];
$generateResponse = ($_REQUEST["generateResponse"] === "Y" ? true : false);

include_once ($_SERVER["DOCUMENT_ROOT"]."/tools/comments/generate/config.inc.php");

$currentEntityTypeConfig = false;
$currentEntityType = $entityTypes[array_rand($entityTypes)];
if($currentEntityType && isset($arConfig['entityTypes'][$currentEntityType])) {
    $currentEntityTypeConfig = $arConfig['entityTypes'][$currentEntityType];
}

if($permission->access() && $currentEntityTypeConfig) {

    $arUsers = [];
    $arFilter = ["ACTIVE" => "Y", "GROUPS_ID" => [11]];
    $arParams["SELECT"] = ["ID", "UF_CBOT_STYLE", "UF_CBOT_STYLE_DESCR"];
    $rsUsers = \CUser::GetList(($by = "ID"), ($order = "ASC"), $arFilter, $arParams);
    while($arUser = $rsUsers->Fetch()) $arUsers[$arUser["ID"]] = $arUser;

    $keyUser = array_rand($arUsers);
    $currentUser = $arUsers[$keyUser];

    $result = \Kimet\Trade\Entities\Content\CommentsTable::getList([
        "select" => ["UF_ENTITY_ID"],
        "filter" => [
            "UF_ENTITY_TYPE" => $currentEntityTypeConfig["entityType"],
            "UF_USER" => $currentUser["ID"],
            "UF_PARENT_ID" => 0
        ]
    ])->fetchAll();
    $existingEntityIds = array_column($result, "UF_ENTITY_ID");

    $class = $currentEntityTypeConfig["class"];
    $filter = $currentEntityTypeConfig["filter"];
    $select = $currentEntityTypeConfig["select"];
    $getUrl = $currentEntityTypeConfig["getUrl"];
    $getContent = $currentEntityTypeConfig["getContent"];
    $getPrompt = $currentEntityTypeConfig["getPrompt"];

    if($existingEntityIds) $filter["!ID"] = $existingEntityIds;

    $item = $class::getList([
        "select" => $select,
        "filter" => $filter,
        'runtime' => [
            new \Bitrix\Main\ORM\Fields\ExpressionField(
                'RAND',
                'RAND()'
            ),
        ],
        "limit" => 1,
        "order" => ["RAND" => "ASC"]
    ])->fetch();

    $response->setParam("item", [
        "id" => $item['ID'],
        "entityType" => $currentEntityTypeConfig["entityType"],
        "entityId" => $item['ID'],
        "name" => $item['NAME'],
        "content" => $getContent($item),
        "url" => "https://mercadoor.ru" . $getUrl($item['ID']),
    ]);

    $response->setParam("user", [
        "id" => $currentUser["ID"],
        "style" => $currentUser["UF_CBOT_STYLE"],
        "styleDescription" => $currentUser["UF_CBOT_STYLE_DESCR"]
    ]);

    $routerObject = \Bitrix\Iblock\Elements\ElementAIChatsTable::getList([
        'select' => ['ID', 'CODE', 'NAME', 'TOKEN', 'CLASS', 'SORT'],
        'filter' => ['ACTIVE' => 'Y'],
        'order' => ['SORT' => 'ASC', 'ID' => 'ASC'],
        'limit' => 1
    ])->fetchObject();

    if($routerObject) {

        $class = $routerObject->getClass()->getValue();
        $openRouter = new $class($routerObject);

        $messages = [
            [
                'role' => 'user',
                'content' => $getPrompt(
                    "https://mercadoor.ru" . $getUrl($item['ID']),
                    $item['NAME'],
                    $getContent($item),
                    $currentUser["UF_CBOT_STYLE"],
                    $currentUser["UF_CBOT_STYLE_DESCR"]
                )
            ]
        ];

        $openRouter->setProxy("127.0.0.1:9050");
        $aiResponse = $openRouter->chat($messages, false);

        if($aiResponse->choices) {

            foreach ($aiResponse->choices as $choice) {

                if ($choice->message && $choice->message->content) {

                    $content = trim($choice->message->content);
                    $reasoning = trim($choice->message->reasoning);

                    $response->setParam("response", [
                        "content" => $content,
                        "reasoning" => $reasoning
                    ]);

                    $response->setSuccess(true);
                    break;
                }
            }
        } else {

            $openRouter->getRouterObject()->setSort($openRouter->getRouterObject()->getSort() + 1);
            $openRouter->getRouterObject()->save();

            $response->setParam("message", "Нет ответа от AI");
        }
    }

} else $response->setParam("message", "Доступ запрещен");

$response->output();