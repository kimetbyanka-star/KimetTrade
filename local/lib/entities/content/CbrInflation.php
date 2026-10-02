<?php

namespace Kimet\Trade\Entities\Content;

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\DateField;
use Bitrix\Main\ORM\Fields\FloatField;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\TextField;
use Bitrix\Main\ORM\Fields\BooleanField;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\ORM\Query\Join;

class CbrInflationTable extends DataManager
{
    /**
     * Returns DB table name for entity.
     *
     * @return string
     */
    public static function getTableName()
    {
        return 'i_cbr_inflation';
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
            new DateField(
                'UF_DATE',
                [
                    'title' => "Дата",
                ]
            ),
            new FloatField(
                'UF_KEY_RATE',
                [
                    'title' => "Ключевая ставка",
                ]
            ),
            new FloatField(
                'UF_INFLATION_YY',
                [
                    'title' => "Инфляция, г/г",
                ]
            ),
            new FloatField(
                'UF_INFLATION_GOAL',
                [
                    'title' => "Цель по инфляции",
                ]
            )
        ];
    }
}

?>