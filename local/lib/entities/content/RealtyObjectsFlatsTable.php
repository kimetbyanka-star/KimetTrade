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

class RealtyObjectsFlatsTable extends DataManager
{
    /**
     * Returns DB table name for entity.
     *
     * @return string
     */
    public static function getTableName()
    {
        return 'i_realty_objects_flats';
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
                'UF_XML_ID',
                [
                    'title' => "XML_ID квартиры",
                ]
            ),
            new TextField(
                'UF_NAME',
                [
                    'title' => "Код квартиры",
                ]
            ),
            new FloatField(
                'UF_TOTAL_AREA',
                [
                    'title' => "Общая площадь, кв. м.",
                ]
            ),
            new IntegerField(
                'UF_ROOMS',
                [
                    'title' => "Количество комнат",
                ]
            ),
            new IntegerField(
                'UF_ENTRANCE_NUMBER',
                [
                    'title' => "Подъезд",
                ]
            ),
            new IntegerField(
                'UF_FLOOR_NUMBER',
                [
                    'title' => "Этаж",
                ]
            ),
            new IntegerField(
                'UF_OBJECT_ID',
                [
                    'title' => "Объект",
                ]
            ),
            new IntegerField(
                'UF_PLAN',
                [
                    'title' => "План помещения",
                ]
            ),
            new IntegerField(
                'UF_PRICE',
                [
                    'title' => "Ценовое предложение",
                ]
            ),
            new BooleanField(
                'UF_FOR_SALE',
                [
                    'title' => "В продаже",
                ]
            ),
        ];
    }
}

?>