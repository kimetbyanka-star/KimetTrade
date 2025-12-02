<?php

namespace Kimet\Trade\Entities\Base;

class SectionsTradeTable extends \Bitrix\Iblock\SectionTable
{
    private static $iblockIds = [];

    protected static function getIBlockId()
    {
        $path = explode('\\', static::class);
        $iblockCode = str_replace("SectionTable", "", $path[count($path) - 1]);

        if(!is_null(self::$iblockIds[$iblockCode])) return self::$iblockIds[$iblockCode];

        $iblockData = \Bitrix\Iblock\IblockTable::getList([
            'filter' => ['CODE' => $iblockCode],
            'select' => ['ID']
        ])->fetch();

        self::$iblockIds[$iblockCode] = $iblockData ? (int)$iblockData['ID'] : null;
        return self::$iblockIds[$iblockCode];
    }

    public static function getList(array $parameters = []): \Bitrix\Main\ORM\Query\Result
    {
        $iblockId = static::getIBlockId();
        if($iblockId > 0) $parameters['filter']['IBLOCK_ID'] = $iblockId;

        return parent::getList($parameters);
    }
}