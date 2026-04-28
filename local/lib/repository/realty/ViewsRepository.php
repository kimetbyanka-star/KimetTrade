<?php

namespace Kimet\Trade\Repository\Realty;

use Kimet\Trade\Entities\Content\RealtyObjectsViewsTable;

class ViewsRepository {

    public static function views($sectionId = false, $elementId = false, $year = false, $month = false): int {

        if($year == false) $year = date('Y');
        if($month == false) $month = date('m');

        $record = RealtyObjectsViewsTable::getList([
            'select' => ['*'],
            'filter' => [
                'UF_SECTION' => intval($sectionId),
                'UF_ELEMENT' => intval($elementId),
                'UF_YEAR' => intval($year),
                'UF_MONTH' => intval($month)
            ]
        ])->fetchObject();

        if($record) return $record->getUfViews();

        return 0;
    }
    public static function touch($sectionId = false, $elementId = false)
    {
        $record = RealtyObjectsViewsTable::getList([
            'filter' => [
                'UF_SECTION' => intval($sectionId),
                'UF_ELEMENT' => intval($elementId),
                'UF_YEAR' => intval(date('Y')),
                'UF_MONTH' => intval(date('m'))
            ]
        ])->fetchObject();

        if($record) {

            $record->setUfViews(intval($record->getUfViews()) + 1);
            $record->save();

        } else {

            $record = RealtyObjectsViewsTable::createObject();
            $record->setUfSection($sectionId);
            $record->setUfElement($elementId);
            $record->setUfYear(date('Y'));
            $record->setUfMonth(date('m'));
            $record->setUfViews(1);
            $record->save();
        }
    }
}