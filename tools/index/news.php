<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$finishDate = new \Bitrix\Main\Type\Date();
$finishDate->add("-7 days");

$news = \Bitrix\Iblock\Elements\ElementNewsTable::getList(
    [
        'filter' => [
            '=ACTIVE' => 'Y',
            'NEED_ESTIMATION.ITEM.XML_ID' => 'Y',
            '>=ACTIVE_FROM' => $finishDate
        ],
        'select' => ['ID', 'NAME', 'ACTIVE_FROM', 'PREVIEW_TEXT', 'TICKER.ELEMENT', 'URL', 'CONTENT_PLATFORM.SECTION'],
        'order' => ['ACTIVE_FROM' => 'DESC']
    ]
)->fetchCollection();

?>
    <textarea cols="150" rows="40">
Напиши краткий обзор по новостям на неделю.

<?php
foreach($news as $itemNews) {

    echo "Заголовок: ". $itemNews->getName()."\n";
    echo "Ссылка: ". $itemNews->getUrl()->getValue()."\n";
    echo "Краткий обзор: ". strip_tags($itemNews->getPreviewText())."\n";
    echo "-----------------------------------------------------------------\n\n";
}

?>
</textarea>
<?php