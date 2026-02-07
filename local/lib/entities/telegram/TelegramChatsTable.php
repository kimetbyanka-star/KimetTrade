<?php

namespace Kimet\Trade\Entities\Telegram;

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\DatetimeField;
use Bitrix\Main\ORM\Fields\FloatField;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\TextField;
use Bitrix\Main\ORM\Fields\BooleanField;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\ORM\Query\Join;

class TelegramChatsTable extends DataManager
{
    /**
     * Returns DB table name for entity.
     *
     * @return string
     */
    public static function getTableName()
    {
        return 'i_telegram_chats';
    }

    /**
     * Returns entity map definition.
     *
     * @return array
     */
    public static function getMap()
    {
        return [
            new IntegerField(
                'ID',
                [
                    'primary' => true,
                    'autocomplete' => true,
                    'title' => "ID"
                ]
            ),
            new IntegerField(
                'UF_CHAT_ID',
                [
                    'title' => "ID чата",
                ]
            ),
            new TextField(
                'UF_USERNAME',
                [
                    'title' => "Логин",
                ]
            ),
            new TextField(
                'UF_FIRSTNAME',
                [
                    'title' => "Имя",
                ]
            ),
            new TextField(
                'UF_LASTNAME',
                [
                    'title' => "Фамилия",
                ]
            ),
            new IntegerField(
                'UF_USER_ID',
                [
                    'title' => "ID пользователя",
                ]
            )
        ];
    }
}

?>