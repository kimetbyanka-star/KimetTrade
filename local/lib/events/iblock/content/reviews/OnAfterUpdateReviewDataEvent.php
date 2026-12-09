<?php

namespace Kimet\Trade\Events\Iblock\Content\Reviews;

use \Kimet\Trade\Application;
use \Bitrix\Main\Entity\ExpressionField;
use \Bitrix\Main\Entity\Query;

include_once $_SERVER["DOCUMENT_ROOT"].'/local/lib/events/iblock/Event.php';

class OnAfterUpdateReviewDataEvent extends \Kimet\Trade\Events\Iblock\Event
{
    static protected $iblockCode = "MarketReviews";

    public static function execute(&$arFields): bool
    {

        if(self::belong($arFields)) {

            $id = $arFields["ID"];

            $reviewObject = \Bitrix\Iblock\Elements\ElementMarketReviewsTable::getList([
                "select" => ["ID", "DATE_FROM_ANALYZE", "DATE_TO_ANALYZE", "NEWS", "TICKERS", "JSON_DATA"],
                "filter" => [
                    "ID" => $id
                ]
            ])->fetchObject();

            if($reviewObject) {

                if($reviewObject->getNews()->count() == 0 || $reviewObject->getTickers()->count() == 0 || empty($reviewObject->getJsonData()->getValue())) {

                    $startDate = null;
                    if($reviewObject->getDateFromAnalyze()->getValue()) {
                        $startDate = new \Bitrix\Main\Type\Date($reviewObject->getDateFromAnalyze()->getValue(), "Y-m-d");
                    }

                    $finishDate = null;
                    if($reviewObject->getDateToAnalyze()->getValue()) {
                        $finishDate = new \Bitrix\Main\Type\Date($reviewObject->getDateToAnalyze()->getValue(), "Y-m-d");
                    }

                    if($startDate && $finishDate) {

                        $reviewObject->removeAllNews();
                        $reviewObject->removeAllTickers();

                        $filter = [
                            '=ACTIVE' => 'Y',
                            'NEED_ESTIMATION.ITEM.XML_ID' => 'Y',
                            '>=ACTIVE_FROM' => $startDate,
                            '<ACTIVE_FROM' => $finishDate
                        ];

                        if($startDate == $finishDate) {

                            $filter = [
                                '=ACTIVE' => 'Y',
                                'NEED_ESTIMATION.ITEM.XML_ID' => 'Y',
                                '>=ACTIVE_FROM' => $startDate->format("d.m.Y")." 00:00:00",
                                '<=ACTIVE_FROM' => $finishDate->format("d.m.Y")." 23:59:59",
                            ];
                        }

                        $news = \Bitrix\Iblock\Elements\ElementNewsTable::getList(
                            [
                                'filter' => $filter,
                                'select' => ['ID', 'TICKER'],
                                'order' => ['ACTIVE_FROM' => 'DESC']
                            ]
                        )->fetchCollection();

                        if(count($news) > 0) {

                            $tickerIds = [];
                            foreach ($news as $newsObject) {

                                $tmpIds = array_column($newsObject->getTicker()->collectValues(), "VALUE");
                                $reviewObject->addToNews($newsObject->getId());

                                $tickerIds = array_merge($tickerIds, $tmpIds);
                            }

                            $tickerIds = array_unique($tickerIds);
                            foreach ($tickerIds as $tid) $reviewObject->addToTickers($tid);

                            $jsonData = [];

                            $connection = \Bitrix\Main\Application::getConnection();
                            $helper = $connection->getSqlHelper();

                            $tickerIdsSql = implode(',', array_map('intval', $tickerIds));
                            $startDateSql = "'" . $helper->forSql($startDate->format("Y-m-d")) . "'";
                            $finishDateSql = "'" . $helper->forSql($finishDate->format("Y-m-d")) . "'";

                            $sql = "SELECT ID, UF_RATE, UF_DATETIME, UF_TICKER
                            FROM (
                                SELECT ID, UF_RATE, UF_DATETIME, UF_TICKER,
                                       ROW_NUMBER() OVER (
                                           PARTITION BY UF_TICKER
                                           ORDER BY UF_DATETIME DESC
                                       ) AS RN
                                FROM i_indicator_estimations_history
                                WHERE UF_INDICATOR = 790
                                  AND UF_DATETIME <= {$startDateSql}
                                  AND UF_TICKER IN ({$tickerIdsSql})
                            ) AS ranked
                            WHERE RN = 1
                            ORDER BY UF_DATETIME DESC
                        ";

                            $startRows = $connection->query($sql)->fetchAll();

                            $sql = "SELECT ID, UF_RATE, UF_DATETIME, UF_TICKER
                            FROM (
                                SELECT ID, UF_RATE, UF_DATETIME, UF_TICKER,
                                       ROW_NUMBER() OVER (
                                           PARTITION BY UF_TICKER
                                           ORDER BY UF_DATETIME DESC
                                       ) AS RN
                                FROM i_indicator_estimations_history
                                WHERE UF_INDICATOR = 790
                                  AND UF_DATETIME <= {$finishDateSql}
                                  AND UF_TICKER IN ({$tickerIdsSql})
                            ) AS ranked
                            WHERE RN = 1
                            ORDER BY UF_DATETIME DESC
                        ";

                            $finishRows = $connection->query($sql)->fetchAll();

                            foreach ($startRows as $row) {

                                $jsonData[$row["UF_TICKER"]] = [
                                    "TICKER" => $row["UF_TICKER"],
                                    "START_RATE" => [
                                        "DATE" => $row["UF_DATETIME"]->format("d.m.Y"),
                                        "VALUE" => $row["UF_RATE"]
                                    ]
                                ];
                            }

                            foreach ($finishRows as $row) {

                                if (array_key_exists($row["UF_TICKER"], $jsonData)) {

                                    $jsonData[$row["UF_TICKER"]]["FINISH_RATE"] = [
                                        "DATE" => $row["UF_DATETIME"]->format("d.m.Y"),
                                        "VALUE" => $row["UF_RATE"]
                                    ];
                                }
                            }

                            $reviewObject->setJsonData(json_encode($jsonData));
                            $reviewObject->save();
                        }
                    }
                }
            }

        }

        return true;
    }
}