<?php

namespace Kimet\Trade\Tasks\Realty\Import;

use \Kimet\Trade\Application;
use \Kimet\Trade\Tasks\Realty\SyncTask;
use \Kimet\Trade\Entities\Helpers\IBlock;
use \Kimet\Trade\Entities\Content\RealtyObjectsPhotosTable;

include_once ('../SyncTask.php');

class ImportObjectPhotosTask extends SyncTask
{

    public function execute(): bool
    {

        $objectId = $this->getOption("objectId");
        $iblockId = Application::getEnvConfigParam("realty.iblocks.objects");

        $filesGroupByPeriods = [];
        foreach($this->data as $photo) {

            if($photo["objPeriodDt"]) $filesGroupByPeriods[$photo["objPeriodDt"]][$photo["ordNum"]] = $photo;
        }

        foreach($filesGroupByPeriods as $photoGroup) {

            if(count($photoGroup) > 2) $updatePhotoGroup = array_slice($photoGroup, 0, 2);
            else $updatePhotoGroup = $photoGroup;

            foreach($updatePhotoGroup as $photo) {

                $xmlId = $photo["objFileId"];
                $photoUrl = $photo["objPhotoUrl"];
                $photoName = $photo["objPhotoNm"];

                if ($xmlId && $photoUrl) {

                    if (!RealtyObjectsPhotosTable::getList([
                        "filter" => [
                            "UF_OBJECT_ID" => $objectId,
                            "UF_FILE_XML_ID" => $xmlId
                        ]
                    ])->fetchObject()) {

                        $photoObject = RealtyObjectsPhotosTable::createObject();

                        $file = \CFile::MakeFileArray($photoUrl);
                        \CFile::ResizeImage(
                            $file,
                            array(
                                "width" => 1024,
                                "height" => 768
                            ),
                            BX_RESIZE_IMAGE_PROPORTIONAL
                        );
                        $file["name"] = $photoName;
                        $fid = \CFile::SaveFile($file, "iblock");

                        $photoObject->setUfFile($fid);
                        $photoObject->setUfFileXmlId($xmlId);
                        $photoObject->setUfObjectId($objectId);

                        $period = new \Bitrix\Main\Type\Date($photo["objPeriodDt"], 'Y-m-d');
                        $photoObject->setUfPeriod($period);
                        $photoObject->setUfFileName($photoName);
                        $photoObject->setUfPhotoUrl($photoUrl);
                        $photoObject->setUfOrder($photo["ordNum"]);
                        $photoObject->save();
                    }
                }
            }
        }

        if($realtyObject = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
            'select' => ['ID', 'CODE', 'NAME', 'XML_ID'],
            'filter' => [
                'ID' => $objectId
            ],
            'limit' => 1
        ])->fetchObject()) {

            $datetime = new \Bitrix\Main\Type\Datetime();
            $realtyObject->setDatetimePhotoUpdated($datetime);
            $realtyObject->save();
        }

        return true;
    }
}