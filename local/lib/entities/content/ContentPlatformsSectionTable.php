<?php

namespace Kimet\Trade\Entities\Content;

use Kimet\Trade\Entities\Base\SectionsTradeTable;
use \Bitrix\Iblock\ElementTable;
use Bitrix\Main\ORM\Fields\Relations\OneToMany;

class ContentPlatformsSectionTable extends SectionsTradeTable
{
    public static function getMap(): array
    {
        return parent::getMap() + [
            (new OneToMany('PAGES', \Bitrix\Iblock\Elements\ElementContentPlatformsTable::class, 'IBLOCK_SECTION'))->configureJoinType('inner')
        ];
    }
}