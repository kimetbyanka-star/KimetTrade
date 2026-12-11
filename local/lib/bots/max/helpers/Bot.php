<?php

namespace Kimet\Trade\Bots\Max\Helpers;

use Bitrix\Highloadblock\HighloadBlockTable;
use Bitrix\Main\Entity;
use Bitrix\Main\Loader;
use Kimet\Trade\Application;
use Bitrix\Main\UserTable;
use Bitrix\Main\UserGroupTable;

class Bot
{

    static $chatData = null;
    static $messageData = null;

    static public function getUserId() {

        return self::$chatData ? self::$chatData["UF_USER_ID"] : null;
    }

    static public function initChat(\BushlanovDev\MaxMessengerBot\Models\Updates\MessageCreatedUpdate $request) {

        if(!self::$chatData) {

            $chatId = $request->message->recipient->chatId;

            self::$chatData = \Kimet\Trade\Entities\Max\MaxChatsTable::getList([
                'select' => ['ID', 'UF_USER_ID'],
                'filter' => [
                    '=UF_CHAT_ID' => $chatId,
                ],
            ])->fetch();

            if (!self::$chatData) {

                $id = \Kimet\Trade\Entities\Max\MaxChatsTable::add([
                    'UF_CHAT_ID' => $chatId,
                    'UF_USERNAME' => $request->sender->username,
                    'UF_FIRSTNAME' => $request->sender->firstName,
                    'UF_LASTNAME' => $request->sender->lastName
                ]);

                if ($id) self::$chatData = ["ID" => $id, "UF_USER_ID" => null];
            }
        }

        return self::$chatData;
    }

    static public function initCallbackChat(\BushlanovDev\MaxMessengerBot\Models\Updates\MessageCallbackUpdate $request) {

        if(!self::$chatData) {

            $chatId = $request->message->recipient->chatId;

            self::$chatData = \Kimet\Trade\Entities\Max\MaxChatsTable::getList([
                'select' => ['ID', 'UF_USER_ID'],
                'filter' => [
                    '=UF_CHAT_ID' => $chatId,
                ],
            ])->fetch();

            if (!self::$chatData) {

                $id = \Kimet\Trade\Entities\Max\MaxChatsTable::add([
                    'UF_CHAT_ID' => $chatId,
                    'UF_USERNAME' => $request->sender->username,
                    'UF_FIRSTNAME' => $request->sender->firstName,
                    'UF_LASTNAME' => $request->sender->lastName
                ]);

                if ($id) self::$chatData = ["ID" => $id, "UF_USER_ID" => null];
            }
        }

        return self::$chatData;
    }

    static public function getMessageData(\BushlanovDev\MaxMessengerBot\Models\Updates\MessageCreatedUpdate $request) {

        if (!self::$messageData && self::initChat($request)) {

            self::$messageData = \Kimet\Trade\Entities\Max\MaxChatMessagesTable::getList([
                'select' => ['*'],
                'filter' => [
                    '=UF_CHAT_ID' => $request->message->recipient->chatId,
                    'UF_ENDPOINT' => 'command'
                ],
                'order' => ['ID' => 'DESC']
            ])->fetch();

        }

        return self::$messageData;
    }

    static public function beforeStartedRequest(\BushlanovDev\MaxMessengerBot\Api $bot, \BushlanovDev\MaxMessengerBot\Models\Updates\BotStartedUpdate $request) {

        self::$chatData = \Kimet\Trade\Entities\Max\MaxChatsTable::getList([
            'select' => ['ID', 'UF_USER_ID'],
            'filter' => [
                '=UF_CHAT_ID' => $request->chatId,
            ],
        ])->fetch();

        if (!self::$chatData) {

            $id = \Kimet\Trade\Entities\Max\MaxChatsTable::add([
                'UF_CHAT_ID' => $request->chatId,
                'UF_USERNAME' => $request->user->username,
                'UF_FIRSTNAME' => $request->user->firstName,
                'UF_LASTNAME' => $request->user->lastName
            ]);

            if ($id) self::$chatData = ["ID" => $id, "UF_USER_ID" => null];
        }

        return self::$chatData;
    }

    static public function beforeMessageCreatedRequest(\BushlanovDev\MaxMessengerBot\Api $bot, \BushlanovDev\MaxMessengerBot\Models\Updates\MessageCreatedUpdate $request, $endpoint) {

        if(self::initChat($request)) {

            $chatId = $request->message->recipient->chatId;

            \Kimet\Trade\Entities\Max\MaxChatMessagesTable::add([
                'UF_CHAT_ID' => $chatId,
                'UF_MESSAGE_ID' => $request->message->body->mid,
                'UF_MESSAGE' => $request->message->body->text,
                'UF_DATETIME' => new \Bitrix\Main\Type\DateTime(),
                'UF_ENDPOINT' => $endpoint,
                'UF_REQUEST' => json_encode($request, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
            ]);
        }
    }

    static public function beforeMessageCallbackRequest(\BushlanovDev\MaxMessengerBot\Api $bot, \BushlanovDev\MaxMessengerBot\Models\Updates\MessageCallbackUpdate $request, $endpoint) {

        $chatId = $request->message->recipient->chatId;

        \Kimet\Trade\Entities\Max\MaxChatMessagesTable::add([
            'UF_CHAT_ID' => $chatId,
            'UF_MESSAGE_ID' => $request->message->body->mid,
            'UF_MESSAGE' => $request->message->body->text,
            'UF_DATETIME' => new \Bitrix\Main\Type\DateTime(),
            'UF_ENDPOINT' => $endpoint,
            'UF_REQUEST' => json_encode($request, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        ]);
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

    static public function isManagerChat(): bool {

        $userId = self::getUserId();

        if($userId) {

            $arManagerIds = self::getManageUserIds();

            if(in_array($userId, $arManagerIds)) return true;
        }

        return false;
    }

    static function getChatId($userId)
    {
        if($data = \Kimet\Trade\Entities\Max\MaxChatsTable::getList([
                'select' => ['ID', 'UF_CHAT_ID'],
                'filter' => [
                    '=UF_USER_ID' => $userId,
                ],
        ])->fetch()) {

            return  $data["UF_CHAT_ID"];
        }

        return false;
    }
}