<?php

namespace Kimet\Trade\Bots\Telegram\Conversations;

use Kimet\Trade\Application;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Conversations\Conversation;
use Bitrix\Highloadblock\HighloadBlockTable;
use Bitrix\Main\Loader;

class AttachUserConversation extends Conversation {

    protected ?string $step = 'start';

    public function start(Nutgram $bot)
    {
        if(\Kimet\Trade\Bots\Telegram\Helpers\Bot::initChat($bot)) {

            $userId = \Kimet\Trade\Bots\Telegram\Helpers\Bot::getUserId();

            if($userId) {

                $bot->sendMessage(
                    text: 'Вы уже инициализированы в системе.',
                );
                $this->end();

            } else {

                $bot->sendMessage(
                    text: 'Введите UUID для инициализации чата из личного кабинета:',
                );
                $this->next('attach');
            }

        } else {

            $bot->sendMessage(
                text: 'Ошибка инициализации чата. Пожалуйста, попробуйте позже.',
            );
            $this->end();
        }
    }

    public function attach(Nutgram $bot)
    {
        $uuid = trim($bot->message()->text);

        if(strlen($uuid) > 0) {

            $arFilter = ["UF_TELEGRAM_UUID" => $uuid];
            $arParams["SELECT"] = array("ID", "UF_TELEGRAM_UUID");
            $existUser = \CUser::GetList($by = "ID", $desc = "ASC", $arFilter, $arParams);
            if ($arUser = $existUser->Fetch()) {

                if(Loader::includeModule('highloadblock')) {

                    $chatId = $bot->chatId();

                    $hlblockChats = HighloadBlockTable::getById(Application::getEnvConfigParam('telegram-bot.hlblocks.chats'))->fetch();
                    if ($hlblockChats) {

                        $entityChats = HighloadBlockTable::compileEntity($hlblockChats);
                        $entityChatsDataClass = $entityChats->getDataClass();

                        $existChat = $entityChatsDataClass::getList([
                            'select' => ['ID'],
                            'filter' => [
                                '=UF_CHAT_ID' => $chatId,
                            ],
                        ])->fetch();

                        if($existChat) {

                            $entityChatsDataClass::update($existChat['ID'], [
                                'UF_USER_ID' => $arUser['ID']
                            ]);

                            $bot->sendMessage("Пользователь успешно инициализирован!");
                        }
                    }
                }

            } else {

                $bot->sendMessage("Пользователь не найден. Проверьте правильность введенных данных.");
            }

        } else {

            $bot->sendMessage("UUID не введен!");
        }

        $this->end();
    }
}