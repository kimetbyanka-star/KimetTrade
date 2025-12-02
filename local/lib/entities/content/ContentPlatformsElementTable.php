<?php

namespace Kimet\Trade\Entities\Content;

use Kimet\Trade\Entities\SectionsTradeTable;
use \Bitrix\Iblock\ElementTable;
use Bitrix\Main\ORM\Fields\Relations\OneToMany;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\ORM\Query\Join;

class ContentPlatformsElementTable extends \Bitrix\Iblock\Elements\ElementContentPlatformsTable
{
    public static function getMap(): array
    {
        return parent::getMap() + [
            new Reference(
                'OBJECT_PARSER',
                \Bitrix\Iblock\Elements\ElementParsersTable::class,
                Join::on('this.PARSER', 'ref.ID')
            )
        ];
    }
}