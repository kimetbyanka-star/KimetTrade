<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use \Kimet\Trade\Application;
use \Kimet\Trade\Entities\Content\LotoDrawsTable;
use \Kimet\Trade\Entities\Content\LotoNumbersTable;

$content = $_REQUEST["data"];
var_dump($content); exit;

if(preg_match('/<script id="__NEXT_DATA__" type="application\/json".*?>(.*?)<\/script>/iu', $content, $matches)) {

    $data = json_decode($matches[1], true);
    $queries = $data["props"]["pageProps"]["dehydratedState"]["queries"];

    foreach ($queries as $query) {

        $date = preg_replace("/T.*?$/iu", "", $query["state"]["data"]["draw"]["date"]);
        $winningCategories = $query["state"]["data"]["draw"]["winCategories"];

        if(!empty($date) && !empty($winningCategories)) {

            $date = new \Bitrix\Main\Type\Date($date, "Y-m-d");

            $draw = LotoDrawsTable::createObject();
            $draw->setUfNumber($startDrawNumber);
            $draw->setUfDate($date);
            $draw->setUfIsWeekend(in_array($date->format('N'), [6, 7]) ? true : false);
            $draw->save();

            foreach($winningCategories as $winningCategory) {

                $tour = $winningCategory["number"];
                $numbers = $winningCategory["numbers"];

                if (is_string($numbers)) $numbers = [$numbers];

                $cnt = 1;
                foreach ($numbers as $number) {

                    $numberObject = LotoNumbersTable::createObject();
                    $numberObject->setUfDraw($draw->getId());
                    $numberObject->setUfTour($tour);
                    $numberObject->setUfNumber($number);
                    $numberObject->setUfSort($tour * 100 + $cnt++);
                    $numberObject->save();
                }
            }

            echo $startDrawNumber."<br />";
        }
    }
}
