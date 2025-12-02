<?php

namespace Kimet\Trade\Entities\Content;

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\DatetimeField;
use Bitrix\Main\ORM\Fields\FloatField;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\TextField;
use Bitrix\Main\ORM\Fields\BooleanField;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\ORM\Query\Join;

class AiEstimationNewsTable extends DataManager
{
    /**
     * Returns DB table name for entity.
     *
     * @return string
     */
    public static function getTableName()
    {
        return 'i_ai_estimation_news';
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
                'UF_AI_CHAT',
                [
                    'title' => "ID AI чата",
                ]
            ),
            new IntegerField(
                'UF_NEWS',
                [
                    'title' => "ID новости",
                ]
            ),
            new IntegerField(
                'UF_TICKER',
                [
                    'title' => "ID тикера",
                ]
            ),
            new DatetimeField(
                'UF_DATETIME',
                [
                    'title' => "Дата и время",
                ]
            ),
            new FloatField(
                'UF_RATE',
                [
                    'title' => "Оценка",
                ]
            ),
            new FloatField(
                'UF_RATE_POWER',
                [
                    'title' => "Сила оценки",
                ]
            ),
            new TextField(
                'UF_CONTENT',
                [
                    'title' => "Контент",
                ]
            ),
            new TextField(
                'UF_REASONING',
                [
                    'title' => "Рассуждения",
                ]
            ),
            new BooleanField(
                'UF_PROCESSED',
                [
                    'title' => "Обработан",
                ]
            ),
            (new Reference(
                'NEWS',
                \Bitrix\Iblock\Elements\ElementNewsTable::class,
                Join::on('this.UF_NEWS', 'ref.ID')
            ))->configureJoinType('inner'),
            (new Reference(
                'TICKER',
                \Bitrix\Iblock\Elements\ElementTickersTable::class,
                Join::on('this.UF_TICKER', 'ref.ID')
            ))->configureJoinType('inner'),
            (new Reference(
                'AI_CHAT',
                \Bitrix\Iblock\Elements\ElementAIChatsTable::class,
                Join::on('this.UF_AI_CHAT', 'ref.ID')
            ))->configureJoinType('inner')
        ];
    }
}

?>