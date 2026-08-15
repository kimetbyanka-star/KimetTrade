<?php

namespace Kimet\Trade\Tasks\Realty\Import;

use \Kimet\Trade\Application;
use \Kimet\Trade\Tasks\Realty\SyncTask;
use \Kimet\Trade\Entities\Helpers\IBlock;

include_once ('../SyncTask.php');

class ImportObjectsTask extends SyncTask
{

    public function execute(): bool {

        $sectionId = $this->getOption("sectionId");
        $iblockId = Application::getEnvConfigParam("realty.iblocks.objects");

        $arStatuses = IBlock::getEnumValues($iblockId, "STATUS");
        $arBuildTypes = IBlock::getEnumValues($iblockId, "BUILD_TYPE");
        $arProblems = IBlock::getEnumValues($iblockId, "PROBLEM_FLAG");

        if(!empty($this->data["data"]["list"])) {

            foreach($this->data["data"]["list"] as $object) {

                $developerId = false;
                if($object["developer"]) $developerId = $this->processDeveloper($object["developer"]);

                $xmlId = $object["objId"];
                $realtyObject = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
                    'select' => ['ID', 'CODE', 'NAME', 'XML_ID'],
                    'filter' => [
                        'XML_ID' => $xmlId
                    ],
                    'limit' => 1
                ])->fetchObject();

                $name = $object["objCommercNm"];
                if(mb_strlen($name) > 255) $name = mb_substr($name, 0, 255);
                else if(empty($name)) $name = $object["shortAddr"];

                if($realtyObject) {

                    $realtyObject->setName($name);
                    $realtyObject->setJsonList(json_encode($object));
                    $realtyObject->setAvgPrice($object["objPriceAVG"]);

                    if(array_key_exists("objStatus", $object) && array_key_exists("siteStatus", $object)) {

                        $xmlId = 'STATUS'.$object["objStatus"];
                        if(!array_key_exists($xmlId, $arStatuses)) $arStatuses[$xmlId] = IBlock::addEnumValue($iblockId, "STATUS", $object["siteStatus"], $xmlId);
                        $realtyObject->setStatus($arStatuses[$xmlId]->getId());
                    }

                    if(array_key_exists("objProblemFlg", $object) && array_key_exists("problemFlag", $object)) {

                        $xmlId = 'PROBLEM'.$object["objProblemFlg"];
                        if(!array_key_exists($xmlId, $arProblems)) $arProblems[$xmlId] = IBlock::addEnumValue($iblockId, "PROBLEM_FLAG", $object["problemFlag"], $xmlId);
                        $realtyObject->setProblemFlag($arProblems[$xmlId]->getId());
                    }

                    $result = $realtyObject->save();

                    if (!$result->isSuccess()) {

                        $errors = $result->getErrors();
                        foreach ($errors as $error) $this->error('[' . $error->getCode() . '] ' . $error->getMessage());
                    }

                } else {

                    $realtyObject = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::createObject();

                    $realtyObject->setName($name);

                    $arParams = array("replace_space" => "-","replace_other" => "-");
                    $code = strtolower(\Cutil::translit($name, "ru", $arParams));
                    $realtyObject->setCode($code);

                    $realtyObject->setXmlId($xmlId);
                    $realtyObject->setIblockSectionId($sectionId);
                    $realtyObject->setInSections(true);
                    $realtyObject->setDeveloper($developerId);
                    $realtyObject->setJsonList(json_encode($object));
                    $realtyObject->setAvgPrice($object["objPriceAVG"]);

                    if ($object["objPublDt"]) {
                        $date = new \Bitrix\Main\Type\Date($object["objPublDt"], "Y-m-d");
                        $realtyObject->setActiveFrom($date);
                    }

                    if ($object["hobjRenderPhotoUrl"]) {

                        $file = \CFile::MakeFileArray($object["hobjRenderPhotoUrl"]);
                        \CFile::ResizeImage(
                            $file,
                            array(
                                "width" => 1024,
                                "height" => 768
                            ),
                            BX_RESIZE_IMAGE_PROPORTIONAL
                        );
                        if ($file["type"] == "image/jpeg") $file["name"] = $file["name"] . ".jpg";
                        else if ($file["type"] == "image/png") $file["name"] = $file["name"] . ".png";

                        $fid = \CFile::SaveFile($file, "iblock");
                        $realtyObject->setPreviewPicture($fid);
                    }

                    $realtyObject->setPreviewText($object["aiDescription"]);
                    $realtyObject->setNumber($object["rpdNum"]);
                    $realtyObject->setAddr($object["objAddr"]);
                    $realtyObject->setShortAddr($object["shortAddr"]);
                    $realtyObject->setFloorMin($object["objFloorMin"]);
                    $realtyObject->setFloorMax($object["objFloorMax"]);
                    $realtyObject->setElemLivingCnt($object["objElemLivingCnt"]);

                    if ($object["objReady100PercDt"]) {
                        $date = new \Bitrix\Main\Type\Date($object["objReady100PercDt"], "Y-m-d");
                        $realtyObject->setDateReady($date->format("Y-m-d"));
                    }

                    $realtyObject->setSquareLiving($object["objSquareLiving"]);
                    $realtyObject->setLatitude($object["latitude"]);
                    $realtyObject->setLongitude($object["longitude"]);
                    $realtyObject->setGuarantyEscrowFlag($object["objGuarantyEscrowFlg"]);

                    if(array_key_exists("objStatus", $object) && array_key_exists("siteStatus", $object)) {

                        $xmlId = 'STATUS'.$object["objStatus"];
                        if(!array_key_exists($xmlId, $arStatuses)) $arStatuses[$xmlId] = IBlock::addEnumValue($iblockId, "STATUS", $object["siteStatus"], $xmlId);
                        $realtyObject->setStatus($arStatuses[$xmlId]->getId());
                    }

                    if(array_key_exists("objProblemFlg", $object) && array_key_exists("problemFlag", $object)) {

                        $xmlId = 'PROBLEM'.$object["objProblemFlg"];
                        if(!array_key_exists($xmlId, $arProblems)) $arProblems[$xmlId] = IBlock::addEnumValue($iblockId, "PROBLEM_FLAG", $object["problemFlag"], $xmlId);
                        $realtyObject->setProblemFlag($arProblems[$xmlId]->getId());
                    }

                    if($object["buildType"]) {

                        $arParams = array("replace_space" => "-","replace_other" => "-");
                        $xmlId = strtoupper(\Cutil::translit($object["buildType"], "ru", $arParams));

                        if(!array_key_exists($xmlId, $arBuildTypes)) $arBuildTypes[$xmlId] = IBlock::addEnumValue($iblockId, "BUILD_TYPE", $object["buildType"], $xmlId);
                        $realtyObject->setBuildType($arBuildTypes[$xmlId]->getId());
                    }

                    $result = $realtyObject->save();

                    if (!$result->isSuccess()) {

                        $errors = $result->getErrors();
                        foreach ($errors as $error) $this->error('[' . $error->getCode() . '] ' . $error->getMessage());
                    }
                }
            }

            return ($this->isError() == false);

        } else {

            $this->error("Массив объектов пуст");
            return false;
        }

        return true;
    }

    protected function processDeveloper(array $data): int {

        $xmlId = $data["devId"];
        $developerObject = \Bitrix\Iblock\Elements\ElementRealtyDevelopersTable::getList([
            'select' => ['ID', 'CODE', 'NAME', 'SHORTNAME', 'INN'],
            'filter' => [
                'XML_ID' => $xmlId
            ],
            'limit' => 1
        ])->fetchObject();

        if($developerObject) return $developerObject->getId();

        $developerObject = \Bitrix\Iblock\Elements\ElementRealtyDevelopersTable::createObject();
        $developerObject->setName($data["fullName"] ? $data["fullName"] : $data["shortName"]);
        $developerObject->setShortname($data["shortName"]);
        $developerObject->setInn($data["devInn"]);
        $developerObject->setXmlId($xmlId);
        $result = $developerObject->save();

        if (!$result->isSuccess()) {

            $errors = $result->getErrors();
            foreach ($errors as $error) $this->error('[' . $error->getCode() . '] ' . $error->getMessage());

            return false;
        }

        return $result->getId();
    }
}