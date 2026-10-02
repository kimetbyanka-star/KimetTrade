<?php

namespace Kimet\Trade\Entities\Content;

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\DateField;
use Bitrix\Main\ORM\Fields\DatetimeField;
use Bitrix\Main\ORM\Fields\FloatField;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\TextField;
use Bitrix\Main\ORM\Fields\BooleanField;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\ORM\Query\Join;
use Bitrix\Main\ORM\Event;
use Bitrix\Main\ORM\EventResult;
use Bitrix\Main\DB\SqlExpression;

class InterfaxEventsTable extends DataManager
{
    /**
     * Returns DB table name for entity.
     *
     * @return string
     */
    public static function getTableName()
    {
        return 'i_interfax_events';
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
            new TextField(
                'UF_EVENT_ID',
                [
                    'title' => "ИД события",
                ]
            ),
            new IntegerField(
                'UF_TICKER_ID',
                [
                    'title' => "ID тикера",
                ]
            ),
            new TextField(
                'UF_CONTENT',
                [
                    'title' => "Содержание",
                ]
            ),
            new IntegerField(
                'UF_RATE',
                [
                    'title' => "Оценка",
                ]
            ),
            new DatetimeField(
                'UF_DATETIME',
                [
                    'title' => "Дата и время",
                ]
            ),
            new DateField(
                'UF_DATE',
                [
                    'title' => "Дата",
                ]
            ),
            new TextField(
                'UF_TITLE',
                [
                    'title' => "Заголовок",
                ]
            ),
            new BooleanField(
                'UF_PROCESSED',
                [
                    'title' => "Обработан?",
                ]
            )
        ];
    }
}