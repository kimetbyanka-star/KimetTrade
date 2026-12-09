<?php

namespace Kimet\Trade\Entities\Content;

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\DateField;
use Bitrix\Main\ORM\Fields\DatetimeField;
use Bitrix\Main\ORM\Fields\FloatField;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\TextField;
use Bitrix\Main\ORM\Fields\BooleanField;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\ORM\Query\Join;

class RealtyObjectsRequestsTable extends DataManager
{
    /**
     * Returns DB table name for entity.
     *
     * @return string
     */
    public static function getTableName()
    {
        return 'i_realty_objects_requests';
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
                'UF_OBJECT_ID',
                [
                    'title' => "Объект",
                ]
            ),
            new IntegerField(
                'UF_USER_ID',
                [
                    'title' => "Пользователь (для кого)",
                ]
            ),
            new TextField(
                'UF_USER_EMAIL',
                [
                    'title' => "Почта пользователя (для кого)",
                ]
            ),
            new IntegerField(
                'UF_FROM_USER_ID',
                [
                    'title' => "Пользователь (от кого)",
                ]
            ),
            new TextField(
                'UF_NAME',
                [
                    'title' => "Имя",
                ]
            ),
            new TextField(
                'UF_PHONE',
                [
                    'title' => "Телефон",
                ]
            ),
            new TextField(
                'UF_EMAIL',
                [
                    'title' => "Email",
                ]
            ),
            new TextField(
                'UF_COMMENT',
                [
                    'title' => "Комментарий",
                ]
            ),
            new BooleanField(
                'UF_MODERATED',
                [
                    'title' => "Модерирован",
                ]
            ),
            new BooleanField(
                'UF_PROCESSED',
                [
                    'title' => "Обработан",
                ]
            ),
            new BooleanField(
                'UF_SENDED',
                [
                    'title' => "Отправлен",
                ]
            ),
            new DatetimeField(
                'UF_DATETIME',
                [
                    'title' => "Дата",
                ]
            )
        ];
    }
}

?>