<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use \Kimet\Trade\Entities\Helpers\IBlock;

$historyComparisonsDir = $_SERVER["DOCUMENT_ROOT"].'/data/realty/comparisons/';

$region = trim($_POST["region"]);
$market = trim($_POST["market"]);
$type = trim($_POST["type"]);
$price = floatval(str_replace(",", ".", trim($_POST["price"])));
$initialPayment = floatval(str_replace(",", ".", trim($_POST["initialPayment"])));
$loanTerm = floatval(str_replace(",", ".", trim($_POST["loanTerm"])));
$annuityPayment = floatval(str_replace(",", ".", trim($_POST["annuityPayment"])));
$startDate = trim($_POST["startDate"]);
$rent = trim($_POST["rent"]);
$public = ($_POST["public"] == "Y");

$rentType = ["none", "rent", "renting"];

$errors = [];

if($price <= 0) $errors[] = "Цена должна быть больше нуля";
if($initialPayment < 0) $errors[] = "Первоначальный взнос не может быть отрицательным";
if($loanTerm <= 0) $errors[] = "Срок кредита должен быть больше нуля";
if($loanTerm > 30) $errors[] = "Срок кредита должен быть меньше или равен 30 годам";
if($annuityPayment < 0) $errors[] = "Аннуитетный платеж не может быть отрицательным";
if(!in_array($rent, $rentType)) $errors[] = "Неверный тип аренды";
if($initialPayment >= $price) $errors[] = "Первоначальный взнос должен быть меньше цены";

$regions = IBlock::getEnumValues(
    \Kimet\Trade\Entities\Content\ElementStatRealtyPricesTable::getIBlockId(),
    'REGION', ['VALUE' => 'ASC']);

if(!array_key_exists($region, $regions)) $errors[] = "Выбранный регион не найден";
else $region = $regions[$region];

$markets = IBlock::getEnumValues(
    \Kimet\Trade\Entities\Content\ElementStatRealtyPricesTable::getIBlockId(),
    'MARKET');

if(!array_key_exists($market, $markets)) $errors[] = "Выбранный рынок не найден";
else $market = $markets[$market];

$types = IBlock::getEnumValues(
    \Kimet\Trade\Entities\Content\ElementStatRealtyPricesTable::getIBlockId(),
    'TYPE');

if(!array_key_exists($type, $types)) $errors[] = "Выбранный тип недвижимости не найден";
else $type = $types[$type];

$startDate = \Bitrix\Main\Type\Date::createFromPhp(new DateTime($startDate));
$minStartDate = (new \Bitrix\Main\Type\Date("11.07.2009"));
if($startDate < $minStartDate) $errors[] = "Дата начала отчета должна быть не раньше 11.07.2009";

if(empty($errors)) {

    $calculator = new \Kimet\Trade\Helpers\Realty\RealtyDepositAgainstMortgageCalculate($region, $market, $type, $price, $initialPayment, $loanTerm, $annuityPayment, $startDate, $rent);
    $result = $calculator->calculate();

    $resultDave = $result;
    $resultDave["startDate"] = $resultDave["startDate"]->format("d.m.Y");
    $resultDave["finishDate"] = $resultDave["finishDate"]->format("d.m.Y");
    $dataSave = [
        "request" => [
            "region" => [
                "id" => $region->getId(),
                "name" => $region->getValue(),
            ],
            "market" => [
                    "id" => $market->getId(),
                    "name" => $market->getValue(),
            ],
            "type" => [
                    "id" => $type->getId(),
                    "name" => $type->getValue(),
            ],
            "price" => $price,
            "initialPayment" => $initialPayment,
            "loanTerm" => $loanTerm,
            "annuityPayment" => $annuityPayment,
            "startDate" => $startDate->format("d.m.Y"),
            "rent" => $rent
        ],
        "result" => $resultDave
    ];

    file_put_contents($historyComparisonsDir.($public ? "" : "unvisible/")."realty-".date("Ymd-His").".json", json_encode($dataSave));

    ?>
    <div class="alert alert-warning">
        <h4>Важно!</h4>
        <p>Ставка по депозиту и стоимость квартиры на будущие переиоды предсказывается с помощью рядов Фурье.<br />
        Результаты являются приблизительными и не могут быть использованы в качестве финансовых рекомендаций.</p>
    </div>
    <div class="alert alert-success" role="alert">
        <div class="row">
            <div class="col col-xs-12 col-md-4">
                <h3>Общая информация</h3>
                <ul>
                    <li>Начало отчета: <div class="badge bg-success"><?=$result["startDate"]->format("d.m.Y")?></div></li>
                    <li>Конец отчета: <div class="badge bg-success"><?=$result["finishDate"]->format("d.m.Y")?></div></li>
                    <li>Стоимость недвижимости в начале срока: <div class="badge bg-success"><?=number_format($price, 2, '.', ' ')?> руб.</div></li>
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
                    <li>Первоначальный взнос: <div class="badge bg-success"><?=number_format($initialPayment, 2, '.', ' ')?> руб.</div></li>
                    <li>Годовая ставка по ипотеке: <div class="badge bg-success"><?=$result["annualRate"]?> %</div></li>
                    <li>Полная стоимость недвижимости по ипотеке: <div class="badge bg-success"><?=number_format($result["totalMortgagePrice"], 2, '.', ' ')?> руб.</div></li>
                    <?php if($rent == "rent") { ?>
                        <li>Доход от аренды: <div class="badge bg-success"><?=($result["totalRentSum"] > 0 ? number_format($result["totalRentSum"], 2, '.', ' ') : "недостаточно данных для прогноза")?> руб.</div></li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col col-xs-12 col-md-6">
            <h3>Ставки по депозиту по периодам</h3>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Период</th>
                        <th>Ставка по вкладу, %</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $startDate = clone $calculator->getStartDate();
                    $finishDate = $calculator->getFinishDate();
                    $currentDate = new \Bitrix\Main\Type\Date();
                    while ($startDate <= $finishDate) { ?>
                        <tr>
                            <td><?=$startDate->format("m.Y")?></td>
                            <td><?=$calculator->getProcStavByDate($startDate)?><?=($currentDate < $startDate) ? " [прогноз]" : ""?></td>
                        </tr>
                    <?php $startDate->add("1 month"); } ?>
                </tbody>
            </table>
        </div>
        <div class="col col-xs-12 col-md-6">
            <h3>Средняя стоимость недвижимости по периодам, руб. за кв. м.</h3>
            <table class="table table-bordered">
                <thead>
                <tr>
                    <th>Период</th>
                    <th>Цена кв. м., руб.</th>
                </tr>
                </thead>
                <tbody>
                <?php
                $startDate = clone $calculator->getStartDate();
                $finishDate = $calculator->getFinishDate();
                $currentDate = new \Bitrix\Main\Type\Date();
                while ($startDate <= $finishDate) { ?>
                    <tr>
                        <td><?=$startDate->format("m.Y")?></td>
                        <td><?=$calculator->getRealtyPriceByDate($startDate)?><?=($currentDate < $startDate) ? " [прогноз]" : ""?></td>
                    </tr>
                    <?php $startDate->add("3 month"); } ?>
                </tbody>
            </table>
        </div>
    </div>
<?php } else { ?>
    <div class="alert alert-danger" role="alert">
        <?php foreach ($errors as $error) { ?>
            <p><?=$error?></p>
        <?php } ?>
    <?php
}


