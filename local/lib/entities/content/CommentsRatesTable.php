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

class CommentsRatesTable extends DataManager
{
    /**
     * Returns DB table name for entity.
     *
     * @return string
     */
    public static function getTableName()
    {
        return 'i_comments_rates';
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
                'UF_ENTITY_TYPE',
                [
                    'title' => "Тип сущности",
                ]
            ),
            new IntegerField(
                'UF_ENTITY_ID',
                [
                    'title' => "ID сущности",
                ]
            ),
            new IntegerField(
                'UF_COMMENT_ID',
                [
                    'title' => "ID комментария",
                ]
            ),
            new IntegerField(
                'UF_USER_ID',
                [
                    'title' => "ID пользователя",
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
            )
        ];
    }
}