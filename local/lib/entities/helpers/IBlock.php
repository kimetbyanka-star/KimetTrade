<?php

namespace Kimet\Trade\Entities\Helpers;

use Bitrix\Iblock\PropertyEnumerationTable;

class IBlock
{
    public static function getEnumValues($iblockId, $codeProperty, $order = ['SORT' => 'ASC'], $byXmlId = true): array
    {
        $enumValues = [];

        if (\Bitrix\Main\Loader::includeModule("iblock")) {
            // Параметры выборки
            $params = [
                'select' => ['ID', 'VALUE', 'XML_ID', 'SORT'],
                'filter' => [
                    'PROPERTY.IBLOCK_ID' => $iblockId,
                    'PROPERTY.CODE' => $codeProperty
                ],
                'order' => $order
            ];

            // Получаем список
            $result = PropertyEnumerationTable::getList($params);

            while ($item = $result->fetchObject()) {

                if($byXmlId === true) $enumValues[$item->getXmlId()] = $item;
                else $enumValues[$item->getId()] = $item;
            }
        }

        return $enumValues;
    }

    public static function getPropertyIdByCode($iblockId, $codeProperty): ?int
    {
        if (\Bitrix\Main\Loader::includeModule("iblock")) {

            $property = \Bitrix\Iblock\PropertyTable::getList([
                'select' => ['ID'],
                'filter' => [
                    'IBLOCK_ID' => $iblockId,
                    'CODE' => $codeProperty
                ]
            ])->fetchObject();

            if ($property) return $property->getId();
        }

        return null;
    }

    public static function addEnumValue($iblockId, $codeProperty, $value, $xmlId = null, $sort = 500)
    {
        if (\Bitrix\Main\Loader::includeModule("iblock")) {

            $enum = PropertyEnumerationTable::createObject();
            $enum->setPropertyId(self::getPropertyIdByCode($iblockId, $codeProperty));
            $enum->setValue($value);
            $enum->setXmlId($xmlId ?: uniqid());
            $enum->setSort($sort);
            $enum->save();

            if ($enum->getId()) return $enum;
        }

        return null;
    }
}