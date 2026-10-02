<?php

use Kimet\Trade\Application;

$_SERVER["DOCUMENT_ROOT"] = realpath(__DIR__ . '/../..');
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$app = Application::getInstance();

$periods = \Kimet\Trade\Entities\Content\CbrInflationTable::getList()->fetchCollection();
$periodsByCode = [];
foreach ($periods as $period) $periodsByCode[$period->getUfDate()->format("d.m.Y")] = $period;

$content = file_get_contents('https://cbr.ru/hd_base/infl/?UniDbQuery.Posted=True&UniDbQuery.From=17.09.2013&UniDbQuery.To=17.09.2026');

$error = false;
if(preg_match('/<table class="data">(.*?)<\/table>/ius', $content, $regs)) {

    $table = $regs[0];

    if(preg_match_all('/<tr>.*?<td>(.*?)<\/td>.*?<td>(.*?)<\/td>.*?<td>(.*?)<\/td>.*?<td>(.*?)<\/td>.*?<\/tr>/ius', $table, $regs)) {

        foreach ($regs[1] as $key => $date) {

            $keyRate = str_replace(",", ".", $regs[2][$key]);
            $inflationYY = str_replace(",", ".", $regs[3][$key]);
            $inflationGoal = str_replace(",", ".", $regs[4][$key]);

            if (array_key_exists($date, $periodsByCode)) $period = $periodsByCode[$date];
            else {
                $period = \Kimet\Trade\Entities\Content\CbrInflationTable::createObject();

                $dateObject = new \Bitrix\Main\Type\Date("01.".$date, "d.m.Y");
                $period->setUfDate($dateObject);
            }

            $period->setUfKeyRate($keyRate);
            $period->setUfInflationYY($inflationYY);
            $period->setUfInflationGoal($inflationGoal);
            $period->save();

        }
    }

} else $error = true;

if($error) {

    $app->getLogger()->warning("Empty CBR avg proc stav data");
}