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

class RealtyObjectsStatTable extends DataManager
{
    /**
     * Returns DB table name for entity.
     *
     * @return string
     */
    public static function getTableName()
    {
        return 'i_realty_objects_stat';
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
                'UF_OBJECT',
                [
                    'title' => "Объект",
                ]
            ),
            new IntegerField(
                'UF_SECTION',
                [
                    'title' => "Раздел",
                ]
            ),
            new DateField(
                'UF_DATE',
                [
                    'title' => "Дата",
                ]
            ),
            new TextField(
                'UF_BLOCK',
                [
                    'title' => "Блок параметров",
                ]
            ),
            new TextField(
                'UF_PARAM',
                [
                    'title' => "Параметр",
                ]
            ),
            new TextField(
                'UF_VALUE',
                [
                    'title' => "Значение",
                ]
            )
        ];
    }
}

?>