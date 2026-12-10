<?php

namespace Kimet\Trade\Entities\Moex\Portfolio;

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\DateField;
use Bitrix\Main\ORM\Fields\FloatField;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\TextField;
use Bitrix\Main\ORM\Fields\BooleanField;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\ORM\Query\Join;

class SecuritiesPortfolioTable extends DataManager
{
    /**
     * Returns DB table name for entity.
     *
     * @return string
     */
    public static function getTableName()
    {
        return 'i_securities_portfolio';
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
                'UF_PORTFOLIO_ID',
                [
                    'title' => "ID портфеля",
                ]
            ),
            new IntegerField(
                'UF_USER_ID',
                [
                    'title' => "ID пользователя",
                ]
            ),
            new TextField(
                'UF_TITLE',
                [
                    'title' => "Наименование",
                ]
            ),
            new IntegerField(
                'UF_TICKER_ID',
                [
                    'title' => "Тикер",
                ]
            ),
            new FloatField(
                'UF_VOLUME',
                [
                    'title' => "Объем",
                ]
            ),
        ];
    }
}

?>