<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("not_show_nav_chain", "Y");
$APPLICATION->SetTitle("ИНТЕРФАКС: ПРОВЕРКА");

$eventObjects = \Kimet\Trade\Entities\Content\InterfaxEventsTable::getList([
    "filter" => [
        "UF_PROCESSED" => true,
        "UF_CONTENT" => "Пожалуйста%"
    ],
    "order" => ["UF_DATETIME" => "DESC"]
])->fetchCollection();

foreach ($eventObjects as $eventObject) {

    $content = $eventObject->getUfContent();
    echo "<p>".$content."</p>";

    $eventObject->setUfProcessed(false);
    $eventObject->save();
}


require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>
