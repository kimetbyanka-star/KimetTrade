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

class ProductPricesHistoryTable extends DataManager
{
    /**
     * Returns DB table name for entity.
     *
     * @return string
     */
    public static function getTableName()
    {
        return 'i_product_prices_history';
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
                'UF_PRODUCT',
                [
                    'title' => "ID товара",
                ]
            ),
            new FloatField(
                'UF_MULTIPLICITY',
                [
                    'title' => "Кратность упаковки",
                ]
            ),
            new FloatField(
                'UF_PRICE',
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
            (new Reference(
                'PRODUCT',
                \Bitrix\Iblock\Elements\ElementProductsTable::class,
                Join::on('this.UF_TICKER', 'ref.ID')
            ))->configureJoinType('inner')
        ];
    }
}

?>