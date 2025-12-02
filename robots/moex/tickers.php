<?php
$_SERVER["DOCUMENT_ROOT"] = realpath(__DIR__ . '/../..');
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$start = 0;

while(true) {

    $xml = simplexml_load_file('https://iss.moex.com/iss/history/engines/stock/markets/shares/securities.xml'.($start ? '?start='.$start : ''));
    if ($xml === false) {

        die('Не удалось загрузить XML');
    }

    $continueProcessing = false;
    foreach ($xml->data->rows->row as $row) {

        $shortName = (string)$row->attributes()->SHORTNAME;
        $secId = (string)$row->attributes()->SECID;
        $boardId = (string)$row->attributes()->BOARDID;

        if ($boardId == "TQBR") {

            $existTicker = \Bitrix\Iblock\Elements\ElementTickersTable::getList([
                'select' => ['ID', 'CODE', 'NAME'],
                'filter' => ['CODE' => $secId],
            ])->fetchCollection();

            if ($existTicker->isEmpty()) {

                $ticker = \Bitrix\Iblock\Elements\ElementTickersTable::createObject();
                $ticker->setCode($secId);
                $ticker->setName($shortName);
                $ticker->setShortname($shortName);
                $ticker->save();

                echo "Тикер добавлен: " . $ticker->getName() . " (" . $ticker->getCode() . ")<br />";
            }

            $continueProcessing = true;
        }
    }

    if (!$continueProcessing) break;
    else $start += 100;
}

?>