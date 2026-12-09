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

class IdeaVotesTable extends DataManager
{
    /**
     * Returns DB table name for entity.
     *
     * @return string
     */
    public static function getTableName()
    {
        return 'i_idea_votes';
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
                'UF_IDEA_ID',
                [
                    'title' => "ID сущности",
                ]
            ),
            new DatetimeField(
                'UF_DATETIME',
                [
                    'title' => "Дата и время комментария",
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
                    'title' => "Рейтинг",
                ]
            )
        ];
    }

    /**
     * Событие после добавления записи
     * Обновляем количество голосов у идеи
     */
    public static function onAfterAdd(Event $event)
    {
        $data = $event->getParameter("fields");
        $elementId = (int)($data['UF_IDEA_ID'] ?? 0);

        if ($elementId > 0) {

            $objectIdea = \Bitrix\Iblock\Elements\ElementIdeasTable::getList([
                'select' => ['ID', 'VOTES'],
                'filter' => [
                    '=ID' => $elementId
                ],
                'limit' => 1
            ])->fetchObject();

            $objectIdea->save();
        }
    }
}