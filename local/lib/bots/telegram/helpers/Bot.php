<?php

namespace Kimet\Trade\Bots\Telegram\Helpers;

use SergiX44\Nutgram\Nutgram;
use Bitrix\Highloadblock\HighloadBlockTable;
use Bitrix\Main\Entity;
use Bitrix\Main\Loader;
use Kimet\Trade\Application;
use Bitrix\Main\UserTable;
use Bitrix\Main\UserGroupTable;

class Bot
{

    static $chatData = null;

    static public function getUserId() {

        return self::$chatData ? self::$chatData["UF_USER_ID"] : null;
    }

    static public function initChat(Nutgram $bot) {

        if(!self::$chatData) {

            if(Loader::includeModule('highloadblock')) {

                $chatId = $bot->chatId();

                $hlblockChats = HighloadBlockTable::getById(Application::getEnvConfigParam('telegram-bot.hlblocks.chats'))->fetch();
                if ($hlblockChats) {

                    $entityChats = HighloadBlockTable::compileEntity($hlblockChats);
                    $entityChatsDataClass = $entityChats->getDataClass();

                    self::$chatData = $entityChatsDataClass::getList([
                        'select' => ['ID', 'UF_USER_ID'],
                        'filter' => [
                            '=UF_CHAT_ID' => $chatId,
                        ],
                    ])->fetch();

                    if (!self::$chatData) {

                        /*file_put_contents('log.txt', json_encode([
                            'UF_CHAT_ID' => $chatId,
                            'UF_USERNAME' => $bot->user()->username,
                            'UF_FIRSTNAME' => $bot->user()->first_name,
                            'UF_LASTNAME' => $bot->user()->last_name
                        ]));*/

                        $id = $entityChatsDataClass::add([
                            'UF_CHAT_ID' => $chatId,
                            'UF_USERNAME' => $bot->user()->username,
                            'UF_FIRSTNAME' => $bot->user()->first_name,
                            'UF_LASTNAME' => $bot->user()->last_name
                        ]);

                        if($id) self::$chatData = ["ID" => $id, "UF_USER_ID" => null];
                    }
                }
            }
        }

        return self::$chatData;
    }

    static public function beforeRequest(Nutgram $bot, array $request, string $endpoint) {

        if(self::initChat($bot)) {

            $chatId = $bot->chatId();

            $hlblockMessages = HighloadBlockTable::getById(Application::getEnvConfigParam('telegram-bot.hlblocks.messages'))->fetch();

            $entityMessages = HighloadBlockTable::compileEntity($hlblockMessages);
            $entityMessagesDataClass = $entityMessages->getDataClass();
            $entityMessagesDataClass::add([
                'UF_CHAT_ID' => $chatId,
                'UF_MESSAGE_ID' => $bot->message()->message_id,
                'UF_MESSAGE' => $bot->message()->text,
                'UF_DATETIME' => new \Bitrix\Main\Type\DateTime(),
                'UF_ENDPOINT' => $endpoint,
                'UF_REQUEST' => json_encode($request, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
            ]);
        }
    }

    static public function getManageUserIds() {

        $arManagers = UserGroupTable::getList([
            'filter' => [
                '=GROUP_ID' => Application::getEnvConfigParam('groups.managers.bot')
            ],
            'select' => [
                'USER_ID'
            ],
        ])->fetchAll();

        $arManagerIds = array_column(
            $arManagers,
            'USER_ID'
        );

        return $arManagerIds;
    }

    static function getChatId($userId)
    {
        $hlblockChats = HighloadBlockTable::getById(Application::getEnvConfigParam('telegram-bot.hlblocks.chats'))->fetch();
        if ($hlblockChats) {

            $entityChats = HighloadBlockTable::compileEntity($hlblockChats);
            $entityChatsDataClass = $entityChats->getDataClass();

            if($data = $entityChatsDataClass::getList([
                'select' => ['ID', 'UF_CHAT_ID'],
                'filter' => [
                    '=UF_USER_ID' => $userId,
                ],
            ])->fetch()) {

                return  $data["UF_CHAT_ID"];
            }
        }

        return false;
    }
}