<?php

namespace Kimet\Trade\Entities\Moex\Bonds;

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\DateField;
use Bitrix\Main\ORM\Fields\FloatField;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\TextField;
use Bitrix\Main\ORM\Fields\BooleanField;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\ORM\Query\Join;

class BondCouponsTable extends DataManager
{
    /**
     * Returns DB table name for entity.
     *
     * @return string
     */
    public static function getTableName()
    {
        return 'i_bond_coupons';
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
                'UF_TICKER',
                [
                    'title' => "Тикер",
                ]
            ),
            new IntegerField(
                'UF_COUPON_PERIOD',
                [
                    'title' => "Купонный период в днях",
                ]
            ),
            new DateField(
                'UF_COUPON_START_DATE',
                [
                    'title' => "Начало купонного периода",
                ]
            ),
            new DateField(
                'UF_COUPON_END_DATE',
                [
                    'title' => "Окончание купонного периода",
                ]
            ),
            new TextField(
                'UF_COUPON_TYPE',
                [
                    'title' => "Тип купона",
                ]
            ),
            new FloatField(
                'UF_PRICE',
                [
                    'title' => "Размер купона",
                ]
            ),
            new TextField(
                'UF_CURRENCY',
                [
                    'title' => "Валюта купона",
                ]
            ),
            new IntegerField(
                'UF_COUPON_NUMBER',
                [
                    'title' => "Номер купона",
                ]
            ),
            new DateField(
                'UF_COUPON_DATE',
                [
                    'title' => "Дата выплаты купона",
                ]
            )
        ];
    }
}

?>