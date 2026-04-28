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

class RealtyObjectsPhotosTable extends DataManager
{
    /**
     * Returns DB table name for entity.
     *
     * @return string
     */
    public static function getTableName()
    {
        return 'i_realty_objects_photos';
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
                'UF_FILE_XML_ID',
                [
                    'title' => "XML_ID файла",
                ]
            ),
            new IntegerField(
                'UF_FILE',
                [
                    'title' => "Файл",
                ]
            ),
            new IntegerField(
                'UF_OBJECT_ID',
                [
                    'title' => "Объект недвижимости",
                ]
            ),
            new DateField(
                'UF_PERIOD',
                [
                    'title' => "Период",
                ]
            ),
            new TextField(
                'UF_FILE_NAME',
                [
                    'title' => "Название файла",
                ]
            ),
            new TextField(
                'UF_PHOTO_URL',
                [
                    'title' => "URL скачанного фото",
                ]
            ),
            new IntegerField(
                'UF_ORDER',
                [
                    'title' => "Сортировка",
                ]
            ),
        ];
    }
}

?>