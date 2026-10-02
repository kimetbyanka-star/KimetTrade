<?php

use Kimet\Trade\Application;

$_SERVER["DOCUMENT_ROOT"] = realpath(__DIR__ . '/../..');
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

class ScriptHelper
{
    static $attachBonds2Sections = [
        5205 => [
            [
                "name" => ['/^ОФЗ/iu'],
                "countryOfRisk" => ["RU", ""],
                "issueKind" => ["documentary"],
                "sector" => ["government"]
            ]
        ],
        5208 => [
            [
                "countryOfRisk" => ["RU", ""],
                "issueKind" => ["documentary"],
                "sector" => ["municipal"]
            ]
        ],
        5206 => [
            [
                "countryOfRisk" => ["RU", ""],
                "issueKind" => ["documentary", "non_documentary"],
                "sector" => ["financial", "materials", "real_estate", "telecom", "it", "industrials", "consumer", "utilities", "energy", "other", "health_care"]
            ]
        ]
    ];

    static public function searchSectionId($instrument) {

        foreach(self::$attachBonds2Sections as $sectionId => $attachData) {

            if(self::compareAttachData($instrument, $attachData)) return $sectionId;
        }

        return false;
    }

    static public function compareAttachData($instrument, $attachData) {

        foreach ($attachData as $attachItem) {

            if(self::compareAttachItem($instrument, $attachItem)) return true;
        }

        return false;
    }

    static public function compareAttachItem($instrument, $attachItem) {

        $compare = true;
        foreach($attachItem as $code => $values) {

            $value = $instrument[$code];
            if(!self::compareValues($value, $values)) $compare = false;
        }

        return $compare;
    }

    static public function compareValues($compareValue, $values) {

        $result = false;

        foreach($values as $value) {

            if(preg_match('/^!/iu', $value) && $compareValue == $value) return false;
            else if(preg_match('/^\//iu', $value) && preg_match($value, $compareValue)) $result = true;
            else if($value == $compareValue) $result = true;
        }

        return $result;
    }
}

$useCouponIds = [];
$updateCouponsIds = array_column(\Bitrix\Iblock\Elements\ElementTickersTable::getList([
    'select' => ['ID'],
    'filter' => ['ACTIVE' => 'Y', 'IBLOCK_SECTION_ID' => [5205, 5206, 5208]/*, 'CODE' => 'SU26249RMFS1'*/],
    'order' => ['COUPONS_DATE_UPDATE.VALUE' => 'ASC', 'ID' => 'ASC'],
    'limit' => 50
])->fetchAll(), 'ID');

$connector = \Kimet\Trade\Connectors\TBankHttpConnector::getInstance();
$connector->setToken(Application::getEnvConfigParam('tbank.token'));

$params = [
    "instrumentStatus" => "INSTRUMENT_STATUS_UNSPECIFIED",
    "instrumentExchange" => "INSTRUMENT_EXCHANGE_UNSPECIFIED"
];

$endpoint = 'InstrumentsService/Bonds';
$response = $connector->request($endpoint, $params);

$cnt = 1;
$response = json_decode($response->getBody()->getContents(), true);
foreach($response["instruments"] as $instrument) {

    $name = $instrument["name"];
    $code = $instrument["ticker"];
    $sectionId = ScriptHelper::searchSectionId($instrument);
    $new = false;

    if($sectionId) {

        $ticker = \Bitrix\Iblock\Elements\ElementTickersTable::getList([
            'select' => ['ID', 'CODE', 'NAME', 'COUPON', 'PRICE'],
            'filter' => ['CODE' => $code],
        ])->fetchObject();

        if($ticker && !in_array($ticker->getId(), $updateCouponsIds)) continue;

        if (!$ticker) {
            $ticker = \Bitrix\Iblock\Elements\ElementTickersTable::createObject();
            $new = true;
        } else {

            $ticker->removeAllPeriods();
            foreach ([16, 19] as $periodId) $ticker->addToPeriods($periodId);
        }

        $placementDate = new \Bitrix\Main\Type\Date($instrument["placementDate"], 'Y-m-d');
        $maturityDate = new \Bitrix\Main\Type\Date($instrument["maturityDate"], 'Y-m-d');
        $currentDate = new \Bitrix\Main\Type\Date();

        $ticker->setActive($maturityDate >= $currentDate ? true : false);
        $ticker->setCode($code);
        $ticker->setXmlId($code);
        $ticker->setVisible(5);

        $ticker->setName($name);
        $ticker->setIblockSectionId($sectionId);
        $ticker->setInSections(true);
        $ticker->setBondCountryOfRisk($instrument["countryOfRisk"]);
        $ticker->setFigi($instrument["figi"]);
        $ticker->setRepaymentDate($maturityDate->format('Y-m-d'));
        $ticker->setPlacementDate($placementDate->format('Y-m-d'));

        $maturityDateTime = new \DateTime($maturityDate->toString());
        $currentDateTime = new \DateTime($currentDate->toString());
        $interval = $currentDateTime->diff($maturityDateTime);
        $ticker->setRepaymentYears(round($interval->y + $interval->m / 12, 1));
        $ticker->setFreqPayments($instrument["couponQuantityPerYear"]);
        $ticker->setBondIssueKind($instrument["issueKind"]);
        $ticker->setBondSector($instrument["sector"]);
        $ticker->setFloatingCoupon($instrument["floatingCouponFlag"] ? 2064 : false);

        $nominalPrice = intval($instrument["nominal"]["units"]) + floatval($instrument["nominal"]["nano"]) / 1000000000;

        if ($instrument["nominal"]) {

            $ticker->setNominalPrice($nominalPrice);
            $ticker->setNominalCurrency($instrument["nominal"]["currency"]);
        }


        $couponObjectss = [];
        $couponsCollection = \Kimet\Trade\Entities\Moex\Bonds\BondCouponsTable::getList([
            'select' => ['ID', 'UF_COUPON_NUMBER'],
            'filter' => ['UF_TICKER' => $ticker->getId()]
        ])->fetchCollection();
        foreach ($couponsCollection as $coupon) {

            $couponObjects[$coupon->getUfCouponNumber()] = $coupon;
        }

        $params = [
            "from" => $instrument["placementDate"],
            "instrumentId" => $instrument["figi"]
        ];

        if($instrument["maturityDate"]) $params["to"] = $instrument["maturityDate"];
        else continue;

        $endpointCoupons = 'InstrumentsService/GetBondCoupons';
        $responseCoupons = $connector->request($endpointCoupons, $params);
        $responseCoupons = json_decode($responseCoupons->getBody()->getContents(), true);

        $currentDate = new \Bitrix\Main\Type\Date();
        $couponDateCurrent = null;
        $couponItems = [];

        foreach ($responseCoupons["events"] as $coupon) {

            $couponDate = new \Bitrix\Main\Type\Date($coupon["couponDate"], 'Y-m-d');
            $couponValue = $coupon["payOneBond"]["units"] + floatval($coupon["payOneBond"]["nano"]) / 1000000000;

            if ($couponDateCurrent == null ||
                ($currentDate > $couponDate && $couponDateCurrent < $couponDate) ||
                ($currentDate < $couponDate && $couponDateCurrent > $couponDate)) {

                $couponDateCurrent = $couponDate;
                $ticker->setCoupon($couponValue);
                $ticker->setCouponDate($couponDate->format('Y-m-d'));

                //if($couponValue > 0 && $instrument["couponQuantityPerYear"] > 0) {
                    //$ticker->setProfitabilityCoupon((($couponValue * $instrument["couponQuantityPerYear"]) / $nominalPrice) * 100);
                    //if($ticker->getPrice()->getValue() > 0) $ticker->setProfitabilityCurrent(round(((($couponValue * $instrument["couponQuantityPerYear"]) / $nominalPrice) * 100) / ($ticker->getPrice()->getValue() / 100), 2));
                //}
            }

            $couponObject = isset($couponObjects[$coupon["couponNumber"]]) ? $couponObjects[$coupon["couponNumber"]] : \Kimet\Trade\Entities\Moex\Bonds\BondCouponsTable::createObject();
            $couponObject->setUfTicker($ticker->getId());
            $couponObject->setUfCouponNumber($coupon["couponNumber"]);
            $couponObject->setUfCouponPeriod($coupon["couponPeriod"]);
            $couponObject->setUfCouponStartDate(new \Bitrix\Main\Type\Date($coupon["couponStartDate"], 'Y-m-d'));
            $couponObject->setUfCouponEndDate(new \Bitrix\Main\Type\Date($coupon["couponEndDate"], 'Y-m-d'));
            $couponObject->setUfPrice($coupon["payOneBond"]["units"] + floatval($coupon["payOneBond"]["nano"]) / 1000000000);
            $couponObject->setUfCurrency($coupon["payOneBond"]["currency"]);
            $couponObject->setUfCouponType($coupon["couponType"]);
            $couponObject->setUfCouponDate($couponDate);
            $couponObject->save();

            $couponItems[] = [
                'date' => $couponDate->format('Y-m-d'),
                'amount' => $couponValue,
            ];
        }

        $ticker->setCouponsDateUpdate($currentDate->format('Y-m-d'));

        $params = [
            "from" => date('Y-m-d\T00:00:00\Z', time()),
            "to" => date('Y-m-d\T23:59:59\Z', time()),
            "instrumentId" => $instrument["figi"]
        ];

        $endpointNKD = 'InstrumentsService/GetAccruedInterests';
        $responseNKD = $connector->request($endpointNKD, $params);
        $responseNKD = json_decode($responseNKD->getBody()->getContents(), true);

        $nkd = -1;
        foreach ($responseNKD["accruedInterests"] as $nkd) {

            $nkd = $nkd["value"]["units"] + floatval($nkd["value"]["nano"]) / 1000000000;
            $ticker->setNkd($nkd);
        }

        $bond = new \Kimet\Trade\Helpers\Algoritm\Bond(
            nominalPrice: $nominalPrice,
            marketPricePercent: floatval($ticker->getPrice()?->getValue()),
            coupons: $couponItems,
            issueDate: $placementDate->format("Y-m-d"),
            maturityDate:$maturityDate->format("Y-m-d"),
            periodsPerYear: intval($instrument["couponQuantityPerYear"]),
            accruedInterest: $nkd
        );

        $info = $bond->getInfo();
        $ticker->setDuration($info["macaulay_duration"]);
        $ticker->setModifiedDuration($info["modified_duration"]);
        $ticker->setYtm($info["ytm"]);
        $ticker->setProfitabilityCoupon($info["coupon_rate"]);
        $ticker->setProfitabilityCurrent($info["current_yield"]);

        $useCouponIds[] = $ticker->getId();
        $ticker->save();

        //echo $maturityDate->format('d.m.Y')."<br />";
        echo $cnt++.". ".($new ? '[New]' : '[Updated]')." - ".$name . " - " . $instrument["countryOfRisk"] . " - " . $instrument["issueKind"] . " - " . $instrument["sector"] . "<br />";

    } else {

        //echo $name . " - " . $instrument["countryOfRiskName"]." [".$instrument["countryOfRisk"]."]" . " - " . $instrument["issueKind"] . " - " . $instrument["sector"] . "<br />";

        /*if($instrument["countryOfRisk"] == "") {

            var_dump($instrument);
            exit;
        }*/
    }

    //var_dump($instrument); exit;
}


foreach ($updateCouponsIds as $id) {

    if(!in_array($id, $useCouponIds)) {

        $ticker = \Bitrix\Iblock\Elements\ElementTickersTable::getList([
            'select' => ['ID', "ACTIVE"],
            'filter' => ['ID' => $id],
        ])->fetchObject();
        $ticker->setActive(false);
        $ticker->save();
    }
}
