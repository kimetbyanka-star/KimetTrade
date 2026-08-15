<?php

use Kimet\Trade\Application;
use Kimet\Trade\Entities\Helpers\IBlock;

$_SERVER["DOCUMENT_ROOT"] = realpath(__DIR__ . '/../..');
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

class ScriptHelper {

    private static $enumValuesCache = [];

    public static function getEnumValues($propertyCode) {

        if(!array_key_exists($propertyCode, self::$enumValuesCache))
            self::$enumValuesCache[$propertyCode] = IBlock::getEnumValues(\Kimet\Trade\Entities\Content\ElementStatRealtyPricesTable::getIBlockId(), $propertyCode);

        return self::$enumValuesCache[$propertyCode];
    }
}

/*$url = "https://www.fedstat.ru/indicator/31452?format=excel";

$options = array(
    CURLOPT_RETURNTRANSFER => true,     // return web page
    CURLOPT_HEADER         => false,    // do not return headers
    CURLOPT_FOLLOWLOCATION => true,     // follow redirects
    CURLOPT_USERAGENT      => "spider", // who am i
    CURLOPT_AUTOREFERER    => true,     // set referer on redirect
    CURLOPT_CONNECTTIMEOUT => 120,      // timeout on connect
    CURLOPT_TIMEOUT        => 120,      // timeout on response
    CURLOPT_MAXREDIRS      => 10,       // stop after 10 redirects
);
$ch      = curl_init( $url );
curl_setopt_array( $ch, $options );
$content = curl_exec( $ch );
curl_close( $ch );*/

if(true || $content) {

    $inputFileName = $_SERVER["DOCUMENT_ROOT"] . '/data/stats/realty.xls';
    //file_put_contents($inputFileName, $content);

    $regionSections = [];
    $regionSectionsResult = \Bitrix\Iblock\SectionTable::getList([
        'filter' => [
            '=IBLOCK_ID' => \Kimet\Trade\Entities\Content\ElementStatRealtyPricesTable::getIBlockId()
        ]
    ])->fetchCollection();
    foreach ($regionSectionsResult as $regionSection) $regionSections[$regionSection->getXmlId()] = $regionSection;

    $regions = ScriptHelper::getEnumValues('REGION');
    $quarters = ScriptHelper::getEnumValues('QUARTER');
    $years = ScriptHelper::getEnumValues('YEAR');
    $types = ScriptHelper::getEnumValues('TYPE');
    $markets = ScriptHelper::getEnumValues('MARKET');

    $inputFileType = \PhpOffice\PhpSpreadsheet\IOFactory::identify($inputFileName);
    $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader($inputFileType);
    $reader->setIgnoreRowsWithNoCells(true);
    $reader->setReadDataOnly(true);
    $spreadsheet = $reader->load($inputFileName);

    $worksheet = $spreadsheet->getActiveSheet();

    $thRow = false;
    $thCells = [
        "A" => [
            "TYPE" => "OKATO"
        ],
        "B" => [
            "TYPE" => "TYPE"
        ],
        "C" => [
            "TYPE" => "MARKET"
        ],
        "D" => [
            "TYPE" => "QUARTER"
        ]
    ];

    foreach ($worksheet->getRowIterator() as $keyRow => $row) {

        $cellIterator = $row->getCellIterator();
        $cellIterator->setIterateOnlyExistingCells(false); // This loops through all cells,

        $thRowCurrent = false;
        $tdCells = [];
        foreach ($cellIterator as $key => $cell) {

            $value = $cell->getValue();

            if (!$thRow && /*$key == 'A' && preg_match("/ОКАТО/iu", $value*/$keyRow == 3) {
                $thRow = true;
                $thRowCurrent = true;
            }

            $type = 'YEAR';
            if(array_key_exists($key, $thCells)) $type = $tdCells[$key]["TYPE"];
            else if ($value == "Единица измерения") $type = 'UNIT';
            else if ($value == "Период") $type = 'QUARTER';
            else if ($value == "Рынок жилья") $type = 'MARKET';
            else if ($value == "Типы квартир") $type = 'TYPE';
            else if (preg_match("/ОКАТО/iu", $value)) $type = 'OKATO';

            if ($thRowCurrent) {

                if($type == "YEAR") {

                    if(!array_key_exists($value, $years)) {

                        $year = IBlock::addEnumValue(\Kimet\Trade\Entities\Content\ElementStatRealtyPricesTable::getIBlockId(), 'YEAR', $value, $value);
                        $years[$value] = $year;
                    }
                }

                if(array_key_exists($key, $thCells)) {

                    $thCells[$key]["NAME"] = trim($value);

                } else {

                    $thCells[$key] = [
                        'TYPE' => $type,
                        'NAME' => trim($value)
                    ];
                }

            } else {

                $type = $thCells[$key]["TYPE"];
                $tdCells[$key] = [
                    "TYPE" => $type,
                    "VALUE" => trim($value)
                ];
            }
        }

        if ($thRow && !empty($tdCells)) {

            $region = false;
            $market = false;
            $typeRealty = false;
            $quarter = false;
            $year = false;
            foreach ($tdCells as $key => $cell) {

                $type = $cell["TYPE"];

                if ($type == 'OKATO') {

                    $words = explode(" ", $cell["VALUE"]);
                    if(preg_match('/^\d{6,20}$/iu', $words[0])) {

                        $okatoCode = $words[0];
                        $regionName = implode(" ", array_slice($words, 1));

                    } else $regionName = trim($cell["VALUE"]);

                    /*if(!array_key_exists($okatoCode, $regionSections)) {

                        $section = \Bitrix\Iblock\SectionTable::createObject();
                        $section->setIblockId(\Kimet\Trade\Entities\Content\ElementStatRealtyPricesTable::getIBlockId());
                        $section->setName($regionName);
                        $section->setCode(mb_strtolower(\CUtil::translit($regionName, "ru", ["replace_space" => "_", "replace_other" => ""])));
                        $section->setActive('Y');
                        $section->setXmlId($okatoCode);
                        $section->save();

                        $regionSections[$okatoCode] = $section;
                    }

                    if(!array_key_exists($okatoCode, $regions)) {

                        $region = IBlock::addEnumValue(\Kimet\Trade\Entities\Content\ElementStatRealtyPricesTable::getIBlockId(), 'REGION', $regionName, $okatoCode);
                        $regions[$okatoCode] = $region;
                    }*/

                    if($okatoCode) $region = $regions[$okatoCode];
                    else {

                        foreach ($regions as $regionItem) {

                            if($regionItem->getValue() == $regionName) {
                                $region = $regionItem;
                                break;
                            }
                        }
                    }

                } else if ($type == 'MARKET') {

                    $words = explode(" ", $cell["VALUE"]);
                    $market = $markets["MARKET".$words[0]];

                    if(!$market) {

                        foreach ($markets as $marketItem) {

                            if($marketItem->getValue() == $cell["VALUE"]) {

                                $market = $marketItem;
                                break;
                            }
                        }
                    }

                } else if ($type == 'TYPE') {

                    $words = explode(" ", $cell["VALUE"]);
                    $typeRealty = $types[$words[0]."TYPE"];

                    if(!$typeRealty) {

                        foreach ($types as $typeItem) {

                            if($typeItem->getValue() == trim($cell["VALUE"])) {

                                $typeRealty = $typeItem;
                                break;
                            }
                        }
                    }

                } else if ($type == 'QUARTER') {

                    $words = explode(" ", $cell["VALUE"]);

                    $quarterString = trim($words[0]);
                    if($quarterString == "I") $quarterString = "1";
                    else if($quarterString == "II") $quarterString = "2";
                    else if($quarterString == "III") $quarterString = "3";
                    else if($quarterString == "IV") $quarterString = "4";

                    $quarter = $quarters[$quarterString."QUATER"];

                } else if ($type == 'YEAR' && $region) {

                    $yearName = ($thCells[$key]["NAME"]);
                    $year = $years[$yearName];

                    $code = "R".$region->getId().
                        "_Q".$quarter->getId().
                        "_Y".$year->getId().
                        "_T".$typeRealty->getId().
                        "_M".$market->getId();

                    $price = \Kimet\Trade\Entities\Content\ElementStatRealtyPricesTable::getList([
                        'filter' => [
                            '=CODE' => $code
                        ]
                    ])->fetchObject();

                    $dateFrom = new \Bitrix\Main\Type\DateTime();
                    if($quarter->getXmlId() == "1QUATER") $dateFrom = new \Bitrix\Main\Type\DateTime("01.01.".$year->getValue());
                    else if($quarter->getXmlId() == "2QUATER") $dateFrom = new \Bitrix\Main\Type\DateTime("01.04.".$year->getValue());
                    else if($quarter->getXmlId() == "3QUATER") $dateFrom = new \Bitrix\Main\Type\DateTime("01.07.".$year->getValue());
                    else if($quarter->getXmlId() == "4QUATER") $dateFrom = new \Bitrix\Main\Type\DateTime("01.10.".$year->getValue());

                    $dateTo = clone $dateFrom;
                    $dateTo->add("3M")->add("-1D");

                    $priceValue = floatval(str_replace(",", ".", $cell["VALUE"]));

                    if($priceValue > 0) {

                        if (!$price) {

                            $price = \Kimet\Trade\Entities\Content\ElementStatRealtyPricesTable::createObject();
                            $price->setActive('Y');
                            $price->setIblockSectionId($regionSections[$region->getXmlId()]->getId());
                            $price->setInSections(true);
                            $price->setName("Цена, руб./кв.м. (регион - " . $region->getValue() . ", квартал - " . $quarter->getValue() . ", год - " . $year->getValue() . ", тип - " . $typeRealty->getValue() . ", рынок - " . $market->getValue() . ")");
                            $price->setActiveFrom($dateFrom);
                            $price->setActiveTo($dateTo->format("d.m.Y") . " 23:59:59");
                            $price->setCode($code);
                            $price->setRegion($region->getId());
                            $price->setQuarter($quarter->getId());
                            $price->setYear($year->getId());
                            $price->setType($typeRealty->getId());
                            $price->setMarket($market->getId());
                            $price->setPrice($priceValue);
                            $price->save($priceValue);

                        } else {

                            $price->setPrice($priceValue);
                            $price->save();
                        }
                    }
                }
            }
        }
    }

    //var_dump($thCells);
}