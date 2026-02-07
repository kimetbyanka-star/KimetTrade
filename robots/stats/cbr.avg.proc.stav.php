<?php

use Kimet\Trade\Application;

$_SERVER["DOCUMENT_ROOT"] = realpath(__DIR__ . '/../..');
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$app = Application::getInstance();

$periods = \Kimet\Trade\Entities\Content\AvgProcStavTable::getList()->fetchCollection();
$periodsByCode = [];
foreach ($periods as $period) $periodsByCode[$period->getUfCode()] = $period;

$content = file_get_contents('https://cbr.ru/statistics/avgprocstav/?UniDbQuery.Posted=True&UniDbQuery.From=2.07.2009');

$error = false;
if(preg_match('/var settings.*?((\{.*?);)/ius', $content, $regs)) {

    $data = str_replace(array("\r", "\n"), '', $regs[2]);

    preg_match('/\"categories\":\[(.*?)\]/iu', $data, $regs);
    $categories = explode(',', $regs[1]);
    foreach ($categories as $key => $category) $categories[$key] = trim($category, '"');

    preg_match('/\"data\":\[(.*?)\]/iu', $data, $regs);
    $values = explode(',', $regs[1]);
    foreach ($values as $key => $value) $values[$key] = trim($value, '"');

    if(count($categories) && count($values) && count($categories) == count($values)) {

        foreach ($values as $key => $value) {

            $category = $categories[$key];

            if (array_key_exists($categories[$key], $periodsByCode)) {

                $period = $periodsByCode[$category];
                $period->setUfRate($value);
                $period->save();

            } else {

                $dayFrom = false;
                $dayTo = false;
                $dataParts = explode(".", $category);

                if ($dataParts[0] == "I") {

                    $dayFrom = 1;
                    $dayTo = 10;

                } elseif ($dataParts[0] == "II") {

                    $dayFrom = 11;
                    $dayTo = 20;

                } else if ($dataParts[0] == "III") {

                    $dayFrom = 21;
                    $dayTo = cal_days_in_month(CAL_GREGORIAN, intval($dataParts[1]), intval($dataParts[2]));
                }

                $dateFrom = new \Bitrix\Main\Type\DateTime(implode(".", [$dayFrom, $dataParts[1], $dataParts[2]]));
                $dateTo = new \Bitrix\Main\Type\DateTime(implode(".", [$dayTo, $dataParts[1], $dataParts[2]]));

                $period = \Kimet\Trade\Entities\Content\AvgProcStavTable::createObject();
                $period->setUfCode($category);
                $period->setUfRate($value);
                $period->setUfDateFrom($dateFrom);
                $period->setUfDateTo($dateTo);
                $period->save();
            }

            //echo $category . " => " . $value . "\n";
        }

    } else $error = true;

} else $error = true;

if($error) {

    $app->getLogger()->warning("Empty CBR avg proc stav data");
}