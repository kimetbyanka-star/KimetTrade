<?php

namespace Kimet\Trade\Entities\Indicators;

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\DatetimeField;
use Bitrix\Main\ORM\Fields\FloatField;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\TextField;
use Bitrix\Main\ORM\Fields\BooleanField;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\ORM\Query\Join;

class IndicatorEstimationsHistoryTable extends DataManager
{
    /**
     * Returns DB table name for entity.
     *
     * @return string
     */
    public static function getTableName()
    {
        return 'i_indicator_estimations_history';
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
                'UF_INDICATOR',
                [
                    'title' => "ID индикатора",
                ]
            ),
            new IntegerField(
                'UF_INDICATOR_VARIANT',
                [
                    'title' => "ID варианта индикатора",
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
            (new Reference(
                'TICKER',
                \Bitrix\Iblock\Elements\ElementTickersTable::class,
                Join::on('this.UF_TICKER', 'ref.ID')
            ))->configureJoinType('inner'),
            (new Reference(
                'INDICATOR',
                \Bitrix\Iblock\Elements\ElementIndicatorsTable::class,
                Join::on('this.UF_INDICATOR', 'ref.ID')
            ))->configureJoinType('inner'),
            (new Reference(
                'INDICATOR_VARIANT',
                \Bitrix\Iblock\Elements\ElementIndicatorVariantsTable::class,
                Join::on('this.UF_INDICATOR_VARIANT', 'ref.ID')
            ))->configureJoinType('inner'),
        ];
    }
}

?>