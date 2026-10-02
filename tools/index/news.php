<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("not_show_nav_chain", "Y");
$APPLICATION->SetTitle("НОВОСТИ: ГЕНЕРАЦИЯ");

$dateFromAnalyze = trim($_REQUEST["dateFromAnalyze"]);
$dateToAnalyze = trim($_REQUEST["dateToAnalyze"]);

if($dateFromAnalyze) {

    $startDate = new \Bitrix\Main\Type\Date($dateFromAnalyze, "Y-m-d");

} else {

    $startDate = new \Bitrix\Main\Type\Date();
    $startDate->add("-7 days");
}

if($dateToAnalyze) {

    $finishDate = new \Bitrix\Main\Type\Date($dateToAnalyze, "Y-m-d");

} else {

    $finishDate = new \Bitrix\Main\Type\Date();
}

$news = \Bitrix\Iblock\Elements\ElementNewsTable::getList(
    [
        'filter' => [
            '=ACTIVE' => 'Y',
            'NEED_ESTIMATION.ITEM.XML_ID' => 'Y',
            '>=ACTIVE_FROM' => $startDate,
            '<ACTIVE_FROM' => $finishDate
        ],
        'select' => ['ID', 'NAME', 'ACTIVE_FROM', 'PREVIEW_TEXT', 'TICKER.ELEMENT', 'URL', 'CONTENT_PLATFORM.SECTION'],
        'order' => ['ACTIVE_FROM' => 'DESC']
    ]
)->fetchCollection();

?>
    <form id="dateRangeForm" method="get" action="/tools/index/news.php" class="container mt-3 mb-3">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="startDate" class="form-label">Дата начала</label>
                <input type="date" class="form-control" id="startDate" name="dateFromAnalyze" value="<?=$startDate->format("Y-m-d")?>" required>
            </div>
            <div class="col-md-4">
                <label for="endDate" class="form-label">Дата окончания</label>
                <input type="date" class="form-control" id="endDate" name="dateToAnalyze" value="<?=$finishDate->format("Y-m-d")?>" required>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100">Показать</button>
            </div>
        </div>
    </form>
    <div class="mb-4">
    <textarea class="form-control" cols="150" rows="40">
Напиши краткий обзор по новостям на неделю.
Также подготовь заголовок обзора, чтобы он был цепляющим и кликбейтным.
Подготовь ключевые слова и мета-описание.

<?php
foreach($news as $itemNews) {

    echo "Заголовок: ". $itemNews->getName()."\n";
    echo "Ссылка: ". $itemNews->getUrl()->getValue()."\n";
    echo "Краткий обзор: ". strip_tags($itemNews->getPreviewText())."\n";
    echo "-----------------------------------------------------------------\n\n";
}

?>
    </textarea>
    </div>
<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");