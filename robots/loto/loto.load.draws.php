<?php

$_SERVER["DOCUMENT_ROOT"] = realpath(__DIR__ . '/../..');
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use \Kimet\Trade\Application;
use \Kimet\Trade\Entities\Content\LotoDrawsTable;
use \Kimet\Trade\Entities\Content\LotoNumbersTable;

function fetchUrl(string $url): string {

    $proxy = '127.0.0.1:9050';

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 6.2; WOW64; rv:17.0) Gecko/20100101 Firefox/17.0');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);  // Включаем следование редиректам
    curl_setopt($ch, CURLOPT_MAXREDIRS, 10);         // Максимальное количество редиректов
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_HEADER, false);
    //curl_setopt($ch, CURLOPT_PROXYTYPE, CURLPROXY_SOCKS5);
    //curl_setopt($ch, CURLOPT_PROXY, $proxy);
    $content = curl_exec($ch);
    curl_close($ch);

    return $content;
}

$startDrawNumber = 891;
$lastDraw = LotoDrawsTable::getList([
    'order' => ['UF_NUMBER' => 'DESC'],
    'limit' => 1
])->fetchObject();
if($lastDraw) $startDrawNumber = $lastDraw->getUfNumber() + 1;

while(true) {

    $url = "https://www.stoloto.ru/ruslotto/archive/".$startDrawNumber;//."?draw=1740";
    //echo '<a href="'.$url.'" target="_blank">'.$url.'</a><br />';
    $url = "https://www.stoloto.ru/_next/data/_CHvtMVVi7JMGBntoDJ9C/ruslotto/archive/".$startDrawNumber.".json";

    $content = fetchUrl($url);
    $data = json_decode($content, true);
    //$content = '<script id="__NEXT_DATA__" type="application/json" nonce="d7fd6a70b7dd8dc10bf4c66f59fadaaf" crossorigin="anonymous">{"props":{"pageProps":{"dehydratedState":{"mutations":[],"queries":[{"dehydratedAt":1776959552959,"state":{"data":{"requestStatus":"success","errors":[],"draw":{"id":72742723,"number":906,"date":"2012-02-19T08:15:00+0400","superPrize":2200000,"jackpots":[2550000],"winningCombination":["00","00","00","00","00","00","00","00","00","00","00","00","00"],"combination":{"serialized":["10","44","59","82"],"structured":{"notPlayed":[10,44,59,82]}},"winningCategories":"{\"main\":[{\"winCat\":1,\"amount\":200003,\"countWins\":1,\"numbers\":\"38,70,30,45,13,46,47,85\",\"altPrize\":null},{\"winCat\":2,\"amount\":200000,\"countWins\":1,\"numbers\":\"26,20,19,81,71,84,75,7,60,88,73,74,29,68,52,15,23,34,3,87,40,2,6,57,76,16,62,5,69,4,36\",\"altPrize\":null},{\"winCat\":3,\"amount\":200000,\"countWins\":1,\"numbers\":\"56,39,53,58,49,11,31,24,32,18,67,55,83,37,14,17,64,51,25,86,1,33,90\",\"altPrize\":null},{\"winCat\":4,\"amount\":200000,\"countWins\":1,\"numbers\":50,\"altPrize\":null},{\"winCat\":5,\"amount\":200000,\"countWins\":1,\"numbers\":\"12,21\",\"altPrize\":null},{\"winCat\":6,\"amount\":90000,\"countWins\":2,\"numbers\":78,\"altPrize\":\"Романтическое путешествие\"},{\"winCat\":7,\"amount\":10000,\"countWins\":2,\"numbers\":61,\"altPrize\":null},{\"winCat\":8,\"amount\":10000,\"countWins\":1,\"numbers\":79,\"altPrize\":null},{\"winCat\":9,\"amount\":10000,\"countWins\":11,\"numbers\":65,\"altPrize\":null},{\"winCat\":10,\"amount\":1001,\"countWins\":20,\"numbers\":8,\"altPrize\":null},{\"winCat\":11,\"amount\":500,\"countWins\":41,\"numbers\":48,\"altPrize\":null},{\"winCat\":12,\"amount\":265,\"countWins\":45,\"numbers\":80,\"altPrize\":null},{\"winCat\":13,\"amount\":214,\"countWins\":111,\"numbers\":28,\"altPrize\":null},{\"winCat\":14,\"amount\":189,\"countWins\":139,\"numbers\":27,\"altPrize\":null},{\"winCat\":15,\"amount\":163,\"countWins\":219,\"numbers\":22,\"altPrize\":null},{\"winCat\":16,\"amount\":144,\"countWins\":330,\"numbers\":89,\"altPrize\":null},{\"winCat\":17,\"amount\":131,\"countWins\":563,\"numbers\":54,\"altPrize\":null},{\"winCat\":18,\"amount\":123,\"countWins\":777,\"numbers\":35,\"altPrize\":null},{\"winCat\":19,\"amount\":116,\"countWins\":1353,\"numbers\":77,\"altPrize\":null},{\"winCat\":20,\"amount\":112,\"countWins\":2175,\"numbers\":66,\"altPrize\":null},{\"winCat\":21,\"amount\":108,\"countWins\":4424,\"numbers\":41,\"altPrize\":null},{\"winCat\":22,\"amount\":105,\"countWins\":5468,\"numbers\":63,\"altPrize\":null},{\"winCat\":23,\"amount\":104,\"countWins\":10296,\"numbers\":43,\"altPrize\":null},{\"winCat\":24,\"amount\":103,\"countWins\":15183,\"numbers\":42,\"altPrize\":null},{\"winCat\":25,\"amount\":102,\"countWins\":21216,\"numbers\":72,\"altPrize\":null},{\"winCat\":26,\"amount\":101,\"countWins\":34566,\"numbers\":9,\"altPrize\":null}]}","videoLink":"http://static.video.yandex.ru/lite/ruslottoru/fc2afxw5uz.3929/","winners":[{"participants":0,"amount":0,"totalAmount":0,"category":1},{"participants":0,"amount":0,"totalAmount":0,"category":2},{"participants":0,"amount":0,"totalAmount":0,"category":3},{"participants":0,"amount":0,"totalAmount":0,"category":4},{"participants":0,"amount":0,"totalAmount":0,"category":5},{"participants":0,"amount":0,"totalAmount":0,"category":6},{"participants":0,"amount":0,"totalAmount":0,"category":7},{"participants":0,"amount":0,"totalAmount":0,"category":8},{"participants":0,"amount":0,"totalAmount":0,"category":9}],"winCategories":[{"number":1,"participants":1,"amount":200003,"totalAmount":200003,"amountCents":20000300,"totalAmountCents":20000300,"numbers":[38,70,30,45,13,46,47,85],"title":{"ru":"Тур 1","en":"Tour 1"},"combinationsTitle":{"ru":"38 70 30 45 13 46 47 85","en":"38 70 30 45 13 46 47 85"}},{"number":2,"participants":1,"amount":200000,"totalAmount":200000,"amountCents":20000000,"totalAmountCents":20000000,"numbers":[26,20,19,81,71,84,75,7,60,88,73,74,29,68,52,15,23,34,3,87,40,2,6,57,76,16,62,5,69,4,36],"title":{"ru":"Тур 2","en":"Tour 2"},"combinationsTitle":{"ru":"26 20 19 81 71 84 75 07 60 88 73 74 29 68 52 15 23 34 03 87 40 02 06 57 76 16 62 05 69 04 36","en":"26 20 19 81 71 84 75 07 60 88 73 74 29 68 52 15 23 34 03 87 40 02 06 57 76 16 62 05 69 04 36"}},{"number":3,"participants":1,"amount":200000,"totalAmount":200000,"amountCents":20000000,"totalAmountCents":20000000,"numbers":[56,39,53,58,49,11,31,24,32,18,67,55,83,37,14,17,64,51,25,86,1,33,90],"title":{"ru":"Тур 3","en":"Tour 3"},"combinationsTitle":{"ru":"56 39 53 58 49 11 31 24 32 18 67 55 83 37 14 17 64 51 25 86 01 33 90","en":"56 39 53 58 49 11 31 24 32 18 67 55 83 37 14 17 64 51 25 86 01 33 90"}},{"number":4,"participants":1,"amount":200000,"totalAmount":200000,"amountCents":20000000,"totalAmountCents":20000000,"numbers":[50],"title":{"ru":"Тур 4","en":"Tour 4"},"combinationsTitle":{"ru":"50","en":"50"}},{"number":5,"participants":1,"amount":200000,"totalAmount":200000,"amountCents":20000000,"totalAmountCents":20000000,"numbers":[12,21],"title":{"ru":"Тур 5","en":"Tour 5"},"combinationsTitle":{"ru":"12 21","en":"12 21"}},{"number":6,"participants":2,"amount":90000,"totalAmount":180000,"amountCents":9000000,"totalAmountCents":18000000,"numbers":[78],"altPrize":"Романтическое путешествие","title":{"ru":"Тур 6","en":"Tour 6"},"combinationsTitle":{"ru":"78","en":"78"}},{"number":7,"participants":2,"amount":10000,"totalAmount":20000,"amountCents":1000000,"totalAmountCents":2000000,"numbers":[61],"title":{"ru":"Тур 7","en":"Tour 7"},"combinationsTitle":{"ru":"61","en":"61"}},{"number":8,"participants":1,"amount":10000,"totalAmount":10000,"amountCents":1000000,"totalAmountCents":1000000,"numbers":[79],"title":{"ru":"Тур 8","en":"Tour 8"},"combinationsTitle":{"ru":"79","en":"79"}},{"number":9,"participants":11,"amount":10000,"totalAmount":110000,"amountCents":1000000,"totalAmountCents":11000000,"numbers":[65],"title":{"ru":"Тур 9","en":"Tour 9"},"combinationsTitle":{"ru":"65","en":"65"}},{"number":10,"participants":20,"amount":1001,"totalAmount":20020,"amountCents":100100,"totalAmountCents":2002000,"numbers":[8],"title":{"ru":"Тур 10","en":"Tour 10"},"combinationsTitle":{"ru":"08","en":"08"}},{"number":11,"participants":41,"amount":500,"totalAmount":20500,"amountCents":50000,"totalAmountCents":2050000,"numbers":[48],"title":{"ru":"Тур 11","en":"Tour 11"},"combinationsTitle":{"ru":"48","en":"48"}},{"number":12,"participants":45,"amount":265,"totalAmount":11925,"amountCents":26500,"totalAmountCents":1192500,"numbers":[80],"title":{"ru":"Тур 12","en":"Tour 12"},"combinationsTitle":{"ru":"80","en":"80"}},{"number":13,"participants":111,"amount":214,"totalAmount":23754,"amountCents":21400,"totalAmountCents":2375400,"numbers":[28],"title":{"ru":"Тур 13","en":"Tour 13"},"combinationsTitle":{"ru":"28","en":"28"}},{"number":14,"participants":139,"amount":189,"totalAmount":26271,"amountCents":18900,"totalAmountCents":2627100,"numbers":[27],"title":{"ru":"Тур 14","en":"Tour 14"},"combinationsTitle":{"ru":"27","en":"27"}},{"number":15,"participants":219,"amount":163,"totalAmount":35697,"amountCents":16300,"totalAmountCents":3569700,"numbers":[22],"title":{"ru":"Тур 15","en":"Tour 15"},"combinationsTitle":{"ru":"22","en":"22"}},{"number":16,"participants":330,"amount":144,"totalAmount":47520,"amountCents":14400,"totalAmountCents":4752000,"numbers":[89],"title":{"ru":"Тур 16","en":"Tour 16"},"combinationsTitle":{"ru":"89","en":"89"}},{"number":17,"participants":563,"amount":131,"totalAmount":73753,"amountCents":13100,"totalAmountCents":7375300,"numbers":[54],"title":{"ru":"Тур 17","en":"Tour 17"},"combinationsTitle":{"ru":"54","en":"54"}},{"number":18,"participants":777,"amount":123,"totalAmount":95571,"amountCents":12300,"totalAmountCents":9557100,"numbers":[35],"title":{"ru":"Тур 18","en":"Tour 18"},"combinationsTitle":{"ru":"35","en":"35"}},{"number":19,"participants":1353,"amount":116,"totalAmount":156948,"amountCents":11600,"totalAmountCents":15694800,"numbers":[77],"title":{"ru":"Тур 19","en":"Tour 19"},"combinationsTitle":{"ru":"77","en":"77"}},{"number":20,"participants":2175,"amount":112,"totalAmount":243600,"amountCents":11200,"totalAmountCents":24360000,"numbers":[66],"title":{"ru":"Тур 20","en":"Tour 20"},"combinationsTitle":{"ru":"66","en":"66"}},{"number":21,"participants":4424,"amount":108,"totalAmount":477792,"amountCents":10800,"totalAmountCents":47779200,"numbers":[41],"title":{"ru":"Тур 21","en":"Tour 21"},"combinationsTitle":{"ru":"41","en":"41"}},{"number":22,"participants":5468,"amount":105,"totalAmount":574140,"amountCents":10500,"totalAmountCents":57414000,"numbers":[63],"title":{"ru":"Тур 22","en":"Tour 22"},"combinationsTitle":{"ru":"63","en":"63"}},{"number":23,"participants":10296,"amount":104,"totalAmount":1070784,"amountCents":10400,"totalAmountCents":107078400,"numbers":[43],"title":{"ru":"Тур 23","en":"Tour 23"},"combinationsTitle":{"ru":"43","en":"43"}},{"number":24,"participants":15183,"amount":103,"totalAmount":1563849,"amountCents":10300,"totalAmountCents":156384900,"numbers":[42],"title":{"ru":"Тур 24","en":"Tour 24"},"combinationsTitle":{"ru":"42","en":"42"}},{"number":25,"participants":21216,"amount":102,"totalAmount":2164032,"amountCents":10200,"totalAmountCents":216403200,"numbers":[72],"title":{"ru":"Тур 25","en":"Tour 25"},"combinationsTitle":{"ru":"72","en":"72"}},{"number":26,"participants":34566,"amount":101,"totalAmount":3491166,"amountCents":10100,"totalAmountCents":349116600,"numbers":[9],"title":{"ru":"Тур 26","en":"Tour 26"},"combinationsTitle":{"ru":"09","en":"09"}}],"ticketCount":470693,"betsCount":470693,"summPayed":11767325,"fundIncreased":0,"game":"ruslotto","dateStopSales":"2012-02-18T13:00:00+0400","dateStartSales":"2012-02-18T13:00:00+0400","dateStartPayouts":"2012-02-19T08:25:00+0400","dateStopPayouts":"2012-08-17T08:15:00+0400","datePublication":"2012-02-19T14:00:00+0400","superPrizeWon":false,"secondPrizeWon":false,"ticketPrice":50,"completed":true,"status":"COMPLETED","superPrizeCent":220000000,"jackpotsCent":[255000000],"summPayedCent":1176732500,"hasTranslation":false,"payoutInfo":{"payoutStarted":true,"payoutDate":"2012-02-19 08:25:00"},"totalPrizeFund":0,"tvShowDate":"2012-02-19T08:15:00+0400"},"_status":200,"_retryAfter":null},"dataUpdateCount":1,"dataUpdatedAt":1776959552959,"error":null,"errorUpdateCount":0,"errorUpdatedAt":0,"fetchFailureCount":0,"fetchFailureReason":null,"fetchMeta":null,"isInvalidated":false,"status":"success","fetchStatus":"idle"},"queryKey":["service-draws",{"lottery":"ruslotto","drawNumber":906}],"queryHash":"[\"service-draws\",{\"drawNumber\":906,\"lottery\":\"ruslotto\"}]"}]},"lottery":"ruslotto","drawNumber":906,"drawDate":"2012-02-19T08:15:00+0400"},"__N_SSG":true},"page":"/ruslotto/archive/[_draw]","query":{"_draw":"906"},"buildId":"_CHvtMVVi7JMGBntoDJ9C","assetPrefix":"https://static.stoloto.ru/new","isFallback":false,"isExperimentalCompile":false,"gsp":true,"scriptLoader":[]}</script>';
    /*if(preg_match('/<script id="__NEXT_DATA__" type="application\/json".*?>(.*?)<\/script>/iu', $content, $matches)) {*/
    if(!empty($data)) {

        //$data = json_decode($matches[1], true);
        //$queries = $data["props"]["pageProps"]["dehydratedState"]["queries"];
        $queries = $data["pageProps"]["dehydratedState"]["queries"];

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
    } else break;

    exit;

    $startDrawNumber++;
}
