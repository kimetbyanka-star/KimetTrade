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

class AvgProcStavTable extends DataManager
{
    /**
     * Returns DB table name for entity.
     *
     * @return string
     */
    public static function getTableName()
    {
        return 'i_avg_proc_stav';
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
                'UF_CODE',
                [
                    'title' => "Код периода",
                ]
            ),
            new DateField(
                'UF_DATE_FROM',
                [
                    'title' => "Дата и время начала периода",
                ]
            ),
            new DateField(
                'UF_DATE_TO',
                [
                    'title' => "Дата и время конца периода",
                ]
            ),
            new FloatField(
                'UF_RATE',
                [
                    'title' => "Оценка",
                ]
            )
        ];
    }
}

?>