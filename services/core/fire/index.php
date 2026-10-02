<?

use Kimet\Trade\Application;
use Kimet\Trade\Helpers\Algoritm\AdvancedFourierApproximation;

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("FIRE на депозитах");
$APPLICATION->SetPageProperty("not_show_nav_chain", "Y");
?>
<?php

$monthPayment = 50000;
$totalSum = $monthPayment * 300;
$forecastYears = 30;
$startDate = new \Bitrix\Main\Type\Date("01.09.2013", "d.m.Y");

$inflationSignals = [];
$inflationsByDate = [];
$forecastInflationsByDate = [];
$inflationObjects = \Kimet\Trade\Entities\Content\CbrInflationTable::getList([
    "order" => [
        "UF_DATE" => "ASC"
    ]
])->fetchCollection();
foreach ($inflationObjects as $inflationObject) {

    $inflationsByDate[$inflationObject->getUfDate()->format("d.m.Y")] = $inflationObject;
    $inflationSignals[] = $inflationObject->getUfInflationYY();
}

$stavsSignals = [];
$stavsByDate = [];
$forecastStavsByDate = [];
$stavObjects = \Kimet\Trade\Entities\Content\AvgProcStavTable::getList([
    "order" => [
        "UF_DATE_FROM" => "ASC"
    ]
])->fetchCollection();
foreach ($stavObjects as $stavObject) {

    $stavsByDate[$stavObject->getUfDateFrom()->format("d.m.Y")] = $stavObject;
    $stavsSignals[] = $stavObject->getUfRate();
}

$advanced = new AdvancedFourierApproximation($inflationSignals, 8);
$forecast = $advanced->forecast($forecastYears * 12, 8);

$lastInflationDate = end($inflationsByDate)->getUfDate();
foreach ($forecast as $value) {

    $lastInflationDate->add("1 month");
    $forecastInflationsByDate[$lastInflationDate->format("d.m.Y")] = [
        "DATE" => clone $lastInflationDate,
        "VALUE" => round($value, 2)
    ];
}

$advanced = new AdvancedFourierApproximation($stavsSignals, 8);
$forecast = $advanced->forecast(intval($forecastYears * 12 * 3.2), 8);

$lastStavDate = clone end($stavsByDate)->getUfDateFrom();
foreach ($forecast as $value) {

    $lastStavDate->add("10 days");
    $tempDate = clone $lastStavDate;
    $forecastStavsByDate[$lastStavDate->format("d.m.Y")] = [
            "DATE" => $tempDate,
            "VALUE" => round($value, 2)
    ];
}

?>
<table class="table">
    <tbody>
        <th>Дата</th>
        <th>Выплата, руб.</th>
        <th>Сумма, руб.</th>
        <th>Остаток, мес.</th>
        <th>Проценты, руб.</th>
        <th>Инфляция г/г, %</th>
        <th>Депозит, %</th>
    </tbody>
    <?php while(true) {

        $inflation = $inflationsByDate[$startDate->format("d.m.Y")];
        if(!$inflation) break;

        if(intval($startDate->format("m")) == 1) $monthPayment = round($monthPayment * (1 + $inflation->getUfInflationYY() / 100));

        $currentStav = 0;

        foreach ($stavsByDate as $stav) {

            if($stav->getUfDateFrom() <= $startDate) $currentStav = $stav;
        }

        $depositDelta = round($totalSum * ($currentStav->getUfRate() / 12) / 100)   ;
        $totalSum = $totalSum + $depositDelta - $monthPayment;

        ?>
        <tr>
            <td><?=$startDate->format("d.m.Y")?></td>
            <td><?=number_format($monthPayment, 0, ".", " ")?></td>
            <td><?=number_format($totalSum, 0, ".", " ")?></td>
            <td><?=round($totalSum / $monthPayment, 1)?></td>
            <td><?=number_format($depositDelta, 0, ".", " ")?></td>
            <td><?=$inflation->getUfInflationYY()?></td>
            <td><?=$currentStav->getUfRate()?></td>
        </tr>
        <?php

        $startDate->add("1 month");
    } ?>
</table>
<h2>Предсказываем будущее</h2>
<table class="table">
    <tbody>
    <th>Дата</th>
    <th>Выплата, руб.</th>
    <th>Сумма, руб.</th>
    <th>Остаток, мес.</th>
    <th>Проценты, руб.</th>
    <th>Инфляция г/г, %</th>
    <th>Депозит, %</th>
    </tbody>
    <?php while(true) {

        $inflation = $forecastInflationsByDate[$startDate->format("d.m.Y")];
        if(!$inflation) break;

        if(intval($startDate->format("m")) == 1) $monthPayment = round($monthPayment * (1 + $inflation["VALUE"] / 100));

        $currentStav = [];

        foreach ($forecastStavsByDate as $stav) {

            if($stav["DATE"] <= $startDate) $currentStav = $stav;
        }

        if(!$currentStav) {

            foreach ($stavsByDate as $stav) {

                if($stav->getUfDateFrom() <= $startDate) $currentStav = [
                        "VALUE" => $stav->getUfRate()
                ];
            }
        }

        $depositDelta = round($totalSum * ($currentStav["VALUE"] / 12) / 100)   ;
        $totalSum = $totalSum + $depositDelta - $monthPayment;

        if($totalSum < 0) break;

        ?>
        <tr>
            <td><?=$startDate->format("d.m.Y")?></td>
            <td><?=number_format($monthPayment, 0, ".", " ")?></td>
            <td><?=number_format($totalSum, 0, ".", " ")?></td>
            <td><?=round($totalSum / $monthPayment, 1)?></td>
            <td><?=number_format($depositDelta, 0, ".", " ")?></td>
            <td><?=$inflation["VALUE"]?></td>
            <td><?=$currentStav["VALUE"]?></td>
        </tr>
        <?php

        $startDate->add("1 month");
    } ?>
</table>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>