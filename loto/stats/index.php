<?

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("not_show_nav_chain", "Y");
$APPLICATION->SetTitle("РУССКОЕ ЛОТО. Статистика.");

use \Kimet\Trade\Application;
use \Kimet\Trade\Entities\Content\LotoDrawsTable;
use \Kimet\Trade\Entities\Content\LotoNumbersTable;

if($_REQUEST["recalc"] == "Y") {

    $data = [];
    $tourData = [];
    $numberData = [];
    $numbers = LotoNumbersTable::getList([
        'filter' => [
            //'UF_TOUR' => [1, 2, 3, 4, 5, 6, 7, 8, 9, 10]
            '!UF_NUMBER' => 0
        ],
        'order' => [
            'UF_TOUR' => 'ASC'
        ]
    ])->fetchCollection();
    foreach ($numbers as $number) {

        if (!array_key_exists($number->getUfTour(), $data)) $data[$number->getUfTour()] = [];

        if (!array_key_exists($number->getUfNumber(), $data[$number->getUfTour()])) $data[$number->getUfTour()][$number->getUfNumber()] = 1;
        else $data[$number->getUfTour()][$number->getUfNumber()]++;

        if (!array_key_exists($number->getUfNumber(), $numberData)) $numberData[$number->getUfNumber()] = 1;
        else $numberData[$number->getUfNumber()]++;

        $tourData[$number->getUfTour()][$number->getUfDraw()][] = $number->getUfNumber();
    }

    $pairs = [];
    for ($i = 1; $i <= 90; $i++) {
        for ($j = $i + 1; $j <= 90; $j++) $pairs[$i . "." . $j] = 0;
    }

    $threes = [];
    for ($i = 1; $i <= 90; $i++) {
        for ($j = $i + 1; $j <= 90; $j++) {
            for ($k = $j + 1; $k <= 90; $k++) $pairs[$i . "." . $j . "." . $k] = 0;
        }
    }

    foreach ($tourData as $tour) {

        foreach ($tour as $draw) {

            sort($draw);
            for ($i = 0; $i < count($draw); $i++) {
                for ($j = $i + 1; $j < count($draw); $j++) {

                    $pairs[$draw[$i] . "." . $draw[$j]]++;

                    for ($k = $j + 1; $k < count($draw); $k++) {

                        $threes[$draw[$i] . "." . $draw[$j] . "." . $draw[$k]]++;
                    }
                }
            }
        }
    }

    file_put_contents('stat.json', json_encode([
        "trees" => $threes,
        "pairs" => $pairs,
        "numberData" => $numberData,
        "data" => $data,
    ]));

} else {

    $fileData = json_decode(file_get_contents('stat.json'), true);
    $threes = $fileData['trees'];
    $pairs = $fileData['pairs'];
    $numberData = $fileData['numberData'];
    $data = $fileData['data'];
}

?>
<p>Нижняя цифра - боченок, верхняя - сколько раз выпал.</p>
<div class="overflow-auto">
    <div class="d-flex m-3">
        <div class="h6 m-1">Самые&nbsp;популярные тройки&nbsp;в&nbsp;1&nbsp;туре:</div>
        <?php
        arsort($threes);
        $threes = array_splice($threes, 0, 30);
        foreach ($threes as $three => $cnt) { ?>
            <div class="btn btn-sm btn-outline-secondary m-1"><?=str_replace(".", "&nbsp;", $three)?><sup class="text-success" style="margin-left: 2px;"><?=$cnt?></sup></div>
        <?php } ?>
    </div>
    <div class="d-flex m-3">
        <div class="h6 m-1">Самые&nbsp;популярные пары&nbsp;в&nbsp;1&nbsp;туре:</div>
        <?php
        arsort($pairs);
        $pairs = array_splice($pairs, 0, 30);
        foreach ($pairs as $pair => $cnt) { ?>
            <div class="btn btn-sm btn-outline-secondary m-1"><?=str_replace(".", "&nbsp;", $pair)?><sup class="text-success" style="margin-left: 2px;"><?=$cnt?></sup></div>
        <?php } ?>
    </div>
    <div class="d-flex m-3">
        <div class="h6 m-1">Общее:</div>
        <?php
        arsort($numberData);
        foreach ($numberData as $number => $cnt) { ?>
            <div class="btn btn-sm btn-outline-secondary m-1"><?=$number?><sup class="text-success" style="margin-left: 2px;"><?=$cnt?></sup></div>
        <?php } ?>
    </div>
<?php
foreach ($data as $index => $tour) {

    if($index > 10) break
?>
<div class="d-flex m-3">
    <div class="h6 m-1">Тур&nbsp;<?=$index?>:</div>
    <?php
    arsort($tour);
    foreach ($tour as $number => $cnt) { ?>
        <div class="btn btn-sm btn-outline-secondary m-1"><?=$number?><sup class="text-success" style="margin-left: 2px;"><?=$cnt?></sup></div>
    <?php } ?>
</div>
<?php
}
?>
</div>
<br />
<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");
?>
