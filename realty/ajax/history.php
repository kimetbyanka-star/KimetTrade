<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
?>
<h2>История результатов</h2>
<?php

$historyComparisonsDir = $_SERVER["DOCUMENT_ROOT"].'/data/realty/comparisons/';
$files = scandir($historyComparisonsDir);
$lastModifiedTime = array();
foreach ($files as $file) {
    if ($file != '.' && $file != '..') {
        $filepath = $historyComparisonsDir . DIRECTORY_SEPARATOR . $file;
        if(is_file($filepath)) $lastModifiedTime[$file] = filemtime($filepath);
    }
}

$cnt = 0;
arsort($lastModifiedTime);
foreach ($lastModifiedTime as $file => $mtime) {

    if($cnt >= 5) break;
    $data = json_decode(file_get_contents($historyComparisonsDir . $file), true);
    $result = $data["result"];
?>
<div class="alert alert-success" role="alert">
    <p><?=$data["request"]["region"]["name"]?>, <?=$data["request"]["market"]["name"]?>, <?=$data["request"]["type"]["name"]?></p>
    <div class="row">
        <div class="col col-xs-12 col-md-4">
            <h3>Общая информация</h3>
            <ul>
                <li>Начало отчета: <div class="badge bg-success"><?=$result["startDate"]?></div></li>
                <li>Конец отчета: <div class="badge bg-success"><?=$result["finishDate"]?></div></li>
                <li>Стоимость недвижимости в начале срока: <div class="badge bg-success"><?=number_format($data["request"]["price"], 2, '.', ' ')?> руб.</div></li>
                <li>Прогноз стоимости недвижимости в конце срока: <div class="badge bg-success"><?=($result["finishDateRealtyPrice"] > 0 ? number_format(round($result["finishDateRealtyPrice"]), 2, '.', ' ') : "недостаточно данных для прогноза")?> руб.</div></li>
            </ul>
        </div>
        <div class="col col-xs-12 col-md-4">
            <h3>Параметры депозита</h3>
            <ul>
                <li>Прогноз депозита в конце срока: <div class="badge bg-success"><?=number_format($result["accumulateDepositSum"], 2, '.', ' ')?> руб.</div></li>
            </ul>
        </div>
        <div class="col col-xs-12 col-md-4">
            <h3>Параметры ипотеки</h3>
            <ul>
                <li>Первоначальный взнос: <div class="badge bg-success"><?=number_format($data["request"]["initialPayment"], 2, '.', ' ')?> руб.</div></li>
                <li>Годовая ставка по ипотеке: <div class="badge bg-success"><?=$result["annualRate"]?> %</div></li>
                <li>Полная стоимость недвижимости по ипотеке: <div class="badge bg-success"><?=number_format($result["totalMortgagePrice"], 2, '.', ' ')?> руб.</div></li>
                <?php if($data["request"]["rent"] == "rent") { ?>
                    <li>Доход от аренды: <div class="badge bg-success"><?=($result["totalRentSum"] > 0 ? number_format($result["totalRentSum"], 2, '.', ' ') : "недостаточно данных для прогноза")?> руб.</div></li>
                <?php } ?>
            </ul>
        </div>
    </div>
</div>
<?php
    $cnt++;
}

?>