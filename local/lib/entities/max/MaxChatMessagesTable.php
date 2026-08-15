<?php

namespace Kimet\Trade\Entities\Max;

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\DatetimeField;
use Bitrix\Main\ORM\Fields\FloatField;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\TextField;
use Bitrix\Main\ORM\Fields\BooleanField;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\ORM\Query\Join;

class MaxChatMessagesTable extends DataManager
{
    /**
     * Returns DB table name for entity.
     *
     * @return string
     */
    public static function getTableName()
    {
        return 'i_max_chat_messages';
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
                'UF_MESSAGE_ID',
                [
                    'title' => "ID сообщения",
                ]
            ),
            new TextField(
                'UF_MESSAGE',
                [
                    'title' => "Сообщение",
                ]
            ),
            new TextField(
                'UF_ENDPOINT',
                [
                    'title' => "Функция обработки",
                ]
            ),
            new TextField(
                'UF_REQUEST',
                [
                    'title' => "Запрос",
                ]
            ),
            new DatetimeField(
                'UF_DATETIME',
                [
                    'title' => "Дата и время",
                ]
            ),
            new TextField(
                'UF_PARAMS',
                [
                    'title' => "Параметры",
                ]
            ),
        ];
    }
}

?>