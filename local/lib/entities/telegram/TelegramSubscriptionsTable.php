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

class TelegramSubscriptionsTable extends DataManager
{
    /**
     * Returns DB table name for entity.
     *
     * @return string
     */
    public static function getTableName()
    {
        return 'i_telegram_subscriptions';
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
                'UF_TYPE',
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
            new IntegerField(
                'UF_CHAT',
                [
                    'title' => "ID чата",
                ]
            ),
            new IntegerField(
                'UF_USER',
                [
                    'title' => "ID пользователя",
                ]
            ),
            new DatetimeField(
                'UF_DATETIME',
                [
                    'title' => "Дата и время",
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
            (new Reference(
                'CHAT',
                \Kimet\Trade\Entities\Telegram\TelegramChatsTable::class,
                Join::on('this.UF_CHAT', 'ref.ID')
            ))->configureJoinType('inner'),
        ];
    }

    public static function typeIdByCode($code)
    {
        if($code == "indicator") return 8;
        else if($code == "blog") return 9;
        else if($code == "basket") return 10;

        return 0;
    }
}

?>