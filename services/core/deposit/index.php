<?

use Kimet\Trade\Application;
use Kimet\Trade\Helpers\Algoritm\AdvancedFourierApproximation;

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Депозит/Инфляция");
$APPLICATION->SetPageProperty("not_show_nav_chain", "Y");
?>
    <p>Как меняется покупательная способность 100 руб. и накопления на депозите.</p>
<?php

$startSum = 100;
$startSumDeposit = 100;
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

?>
    <table class="table">
        <tbody>
        <th>Дата</th>
        <th>Депозит, %</th>
        <th>Сумма на депозите, руб.</th>
        <th>Инфляция г/г, %</th>
        <th>Покупательная способность, руб.</th>
        </tbody>
        <?php while(true) {

            $inflation = $inflationsByDate[$startDate->format("d.m.Y")];
            if(!$inflation) break;

            $currentStav = 0;

            foreach ($stavsByDate as $stav) {

                if($stav->getUfDateFrom() <= $startDate) $currentStav = $stav;
            }

            $startSumDeposit = $startSumDeposit + round($startSumDeposit * ($currentStav->getUfRate() / 12) / 100, 4)   ;
            $startSum = $startSum + round($startSum * ($inflation->getUfInflationYY() / 12) / 100, 4)   ;

            ?>
            <tr>
                <td><?=$startDate->format("d.m.Y")?></td>
                <td><?=$currentStav->getUfRate()?></td>
                <td><?=number_format($startSumDeposit, 4, ".", " ")?></td>
                <td><?=$inflation->getUfInflationYY()?></td>
                <td><?=number_format($startSum, 4, ".", " ")?></td>
            </tr>
            <?php

            $startDate->add("1 month");
        } ?>
    </table>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>