<?php

use Kimet\Trade\Application;

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$sectionCode = trim($_REQUEST["code"]) ?? null;

$responseItems = [];
$response = \Kimet\Trade\Data\System\Response::fromArray(["items" => []]);

$iblockId = Application::getEnvConfigParam("moex.iblocks.tickers");
$entity = \Bitrix\Iblock\Model\Section::compileEntityByIblock($iblockId);

$sectionObject = $entity::getList([
    "select" => ["*"],
    "filter" => [
        "IBLOCK_ID" => $iblockId,
        "ACTIVE" => "Y",
        "IBLOCK_SECTION_ID" => 5204,
        "CODE" => $sectionCode
    ],
    "order" => ["SORT" => "ASC"]
])->fetchObject();

if($sectionObject) {

    $tickers = \Bitrix\Iblock\Elements\ElementTickersTable::getList([
        'select' => ['ID', 'CODE', 'NAME', 'SHORTNAME', 'REPAYMENT_DATE', 'REPAYMENT_YEARS',
            'PROFITABILITY_CURRENT', 'PROFITABILITY_COUPON', 'PRICE', 'VOLUME', 'COUPON', 'FREQ_PAYMENTS', 'NKD',
            'DURATION', 'COUPON_DATE', 'NOMINAL_PRICE', 'YTM', 'FLOATING_COUPON', 'PLACEMENT_DATE'],
        'filter' => ['=ACTIVE' => 'Y', 'IBLOCK_SECTION_ID' => $sectionObject->getId()],
        'order' => ['YTM.VALUE' => 'DESC']
    ])->fetchCollection();

    foreach ($tickers as $ticker) {

        $responseItems[] = [
            "code" => $ticker->getCode(),
            "name" => $ticker->getName(),
            "repaymentDate" => $ticker->getRepaymentDate()->getValue(),
            "repaymentYears" => $ticker->getRepaymentYears()->getValue(),
            "url" => "/bonds/".$sectionObject->getCode()."/ticker/".$ticker->getCode()."/",
            "profitabilityCurrent" => round($ticker->getProfitabilityCurrent()->getValue(), 2),
            "profitabilityCoupon" => round($ticker->getProfitabilityCoupon()->getValue(), 2),
            "price" => $ticker->getPrice()->getValue(),
            "volume" => round($ticker->getVolume()->getValue() * $ticker->getNominalPrice()->getValue() / 1000000, 1),
            "coupon" => $ticker->getCoupon()->getValue(),
            "freqPayments" => $ticker->getFreqPayments()->getValue(),
            "nkd" => $ticker->getNkd()->getValue(),
            "duration" => round($ticker->getDuration()->getValue(), 1),
            "couponDate" => $ticker->getCouponDate()->getValue(),
            "ytm" => round($ticker->getYtm()->getValue(), 2),
            'floatingCoupon' => $ticker->getFloatingCoupon()->getValue() > 0 ? true : false,
            "placementDate" => $ticker->getPlacementDate()->getValue(),
        ];
    }
}

$response->setParam("items", $responseItems);
$response->output();
