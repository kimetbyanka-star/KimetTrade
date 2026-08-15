<?php

namespace Kimet\Trade\Bots\Max\Conversations;

use Kimet\Trade\Application;
use Bitrix\Main\Loader;
use Kimet\Trade\Bots\Max\Conversations\Conversation;

include_once $_SERVER["DOCUMENT_ROOT"] . "/local/lib/bots/max/conversations/Conversation.php";

class AttachUserConversation extends Conversation {

    protected ?string $command = "attachUser";
    public function start()
    {
        if(\Kimet\Trade\Bots\Max\Helpers\Bot::initChat($this->request)) {

            $userId = \Kimet\Trade\Bots\Telegram\Helpers\Bot::getUserId();

            if($userId) {

                $this->bot->sendMessage(
                    chatId: $this->chatId(),
                    text: 'Вы уже инициализированы в системе.',
                );
                $this->end();

            } else {

                $this->bot->sendMessage(
                    chatId: $this->chatId(),
                    text: 'Введите UUID для инициализации чата из личного кабинета:',
                );
                $this->next('attach');
            }

        } else {

            $this->bot->sendMessage(
                chatId: $this->chatId(),
                text: 'Ошибка инициализации чата. Пожалуйста, попробуйте позже.',
            );
            $this->end();
        }
    }

    public function attach()
    {
        $uuid = trim($this->request->message->body->text);

        if(strlen($uuid) > 0) {

            $chat = \Kimet\Trade\Bots\Max\Helpers\Bot::initChat($this->request);

            $arFilter = ["UF_TELEGRAM_UUID" => $uuid];
            $arParams["SELECT"] = array("ID", "UF_TELEGRAM_UUID");
            $existUser = \CUser::GetList($by = "ID", $desc = "ASC", $arFilter, $arParams);
            if ($arUser = $existUser->Fetch()) {

                \Kimet\Trade\Entities\Max\MaxChatsTable::update($chat['ID'], [
                        'UF_USER_ID' => $arUser['ID']
                    ]);

                    $this->bot->sendMessage(
                        chatId: $this->chatId(),
                        text: "Пользователь успешно инициализирован!"
                    );

            } else {

                $this->bot->sendMessage(
                    chatId: $this->chatId(),
                    text: "Пользователь не найден. Проверьте правильность введенных данных."
                );
            }

        } else {

            $this->bot->sendMessage(
                chatId: $this->chatId(),
                text: "UUID не введен!"
            );
        }

        $this->end();
    }
}