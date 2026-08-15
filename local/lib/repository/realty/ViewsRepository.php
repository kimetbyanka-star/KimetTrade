<?php

namespace Kimet\Trade\Repository\Realty;

use Kimet\Trade\Entities\Content\RealtyObjectsViewsTable;

class ViewsRepository {

    public static function views($sectionId = false, $elementId = false, $year = false, $month = false): ?\Kimet\Trade\Entities\Content\EO_RealtyObjectsViews {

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

        if($record) return $record;

        return null;
    }
    public static function touch($sectionId = false, $elementId = false, $photo = false, $contact = false, $flat = false, $map = false, $detail = false): void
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
            if($photo) $record->setUfPhotoViews(intval($record->getUfPhotoViews()) + 1);
            if($contact) $record->setUfContactViews(intval($record->getUfContactViews()) + 1);
            if($flat) $record->setUfFlatViews(intval($record->getUfFlatViews()) + 1);
            if($map) $record->setUfMapViews(intval($record->getUfMapViews()) + 1);
            if($detail) $record->setUfDetailViews(intval($record->getUfDetailViews()) + 1);

        } else {

            $record = RealtyObjectsViewsTable::createObject();
            $record->setUfSection($sectionId);
            $record->setUfElement($elementId);
            $record->setUfYear(date('Y'));
            $record->setUfMonth(date('m'));
            $record->setUfViews(1);
            if($photo) $record->setUfPhotoViews(1);
            if($contact) $record->setUfContactViews(1);
            if($flat) $record->setUfFlatViews(1);
            if($map) $record->setUfMapViews(1);
            if($detail) $record->setUfDetailViews(1);
        }

        $record->save();
    }
}