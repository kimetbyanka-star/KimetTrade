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

class RealtyObjectsViewsTable extends DataManager
{
    /**
     * Returns DB table name for entity.
     *
     * @return string
     */
    public static function getTableName()
    {
        return 'i_realty_objects_views';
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
                'UF_SECTION',
                [
                    'title' => "Раздел недвижимости",
                ]
            ),
            new IntegerField(
                'UF_ELEMENT',
                [
                    'title' => "Объект недвижимости",
                ]
            ),
            new IntegerField(
                'UF_YEAR',
                [
                    'title' => "Год",
                ]
            ),
            new IntegerField(
                'UF_MONTH',
                [
                    'title' => "Месяц",
                ]
            ),
            new IntegerField(
                'UF_DAY',
                [
                    'title' => "День",
                ]
            ),
            new IntegerField(
                'UF_VIEWS',
                [
                    'title' => "Просмотры",
                ]
            ),
            new IntegerField(
                'UF_PHOTO_VIEWS',
                [
                    'title' => "Просмотры фото",
                ]
            ),
            new IntegerField(
                'UF_CONTACT_VIEWS',
                [
                    'title' => "Просмотры контактов",
                ]
            ),
            new IntegerField(
                'UF_FLAT_VIEWS',
                [
                    'title' => "Просмотры квартир",
                ]
            ),
            new IntegerField(
                'UF_DETAIL_VIEWS',
                [
                    'title' => "Просмотры детальной страницы",
                ]
            ),
            new IntegerField(
                'UF_MAP_VIEWS',
                [
                    'title' => "Просмотры карты",
                ]
            )
        ];
    }
}

?>