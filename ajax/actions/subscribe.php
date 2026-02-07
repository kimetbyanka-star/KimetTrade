<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$response = [
    'success' => false,
    'message' => ''
];

if($USER->IsAuthorized()) {

    $typeCode = trim($_REQUEST["type"]);
    $id = intval($_REQUEST["id"]);
    $checked = ($_REQUEST["checked"] == "Y" ? true : false);
    $currentUser = \Bitrix\Main\Engine\CurrentUser::get();

    $app = \Kimet\Trade\Application::getInstance();
    $bot = $app->getNutgramInstance();
    $user = Kimet\Trade\Helpers\System\User::get($currentUser->getId());

    $chat = \Kimet\Trade\Entities\Telegram\TelegramChatsTable::getList([
        "filter" => [
            "UF_USER_ID" => $currentUser->getId()
        ]
    ])->fetchObject();

    $variant = \Bitrix\Iblock\Elements\ElementIndicatorVariantsTable::getList(
        [
            'filter' => ['=ID' => $id],
            'select' => ['ID', 'NAME', 'CODE', 'INDICATOR.ELEMENT', 'TICKER.ELEMENT', 'PARAMS', 'UPDATE_PERIOD', 'UPDATED_DATATIME']
        ]
    )->fetchObject();

    $typeId = \Kimet\Trade\Entities\Telegram\TelegramSubscriptionsTable::typeIdByCode($typeCode);

    if($chat && $variant && $typeId > 0) {

        $subscription = \Kimet\Trade\Entities\Telegram\TelegramSubscriptionsTable::getList([
            "filter" => [
                "UF_TYPE" => $typeId,
                "UF_ENTITY_ID" => $id,
                "UF_CHAT" => $chat->getId(),
                "UF_USER" => $currentUser->getId()
            ]
        ])->fetchObject();

        if($checked) {

            if(!$subscription) {

                $subscription = \Kimet\Trade\Entities\Telegram\TelegramSubscriptionsTable::createObject();
                $subscription->setUfType($typeId);
                $subscription->setUfEntityId($id);
                $subscription->setUfChat($chat->getId());
                $subscription->setUfUser($currentUser->getId());
                $subscription->setUfTicker($variant->getTicker()->getElement()->getId());
                $subscription->setUfIndicator($variant->getIndicator()->getElement()->getId());
                $subscription->setUfIndicatorVariant($variant->getId());
                $subscription->setUfDatetime(new \Bitrix\Main\Type\DateTime());
                $subscription->save();
                $bot->sendMessage(
                    text: "Вы подписались на уведомления \"".$variant->getName()."\"",
                    chat_id: $chat->getUfChatId()
                );
            }

        } else if($subscription) {

            $subscription->delete();
            $bot->sendMessage(
                text: "Вы отписались от уведомлений \"".$variant->getName()."\"",
                chat_id: $chat->getUfChatId()
            );
        }

        $response['success'] = true;
    }

} else $response['message'] = 'Пользователь не авторизован';

header('Content-Type: application/json');
echo json_encode($response);