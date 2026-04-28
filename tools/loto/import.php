<?

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("not_show_nav_chain", "Y");
$APPLICATION->SetTitle("ИМПОРТ: РУССКОЕ ЛОТО");

use \Kimet\Trade\Application;
use \Kimet\Trade\Entities\Content\LotoDrawsTable;
use \Kimet\Trade\Entities\Content\LotoNumbersTable;

$startDrawNumber = 891;
$lastDraw = LotoDrawsTable::getList([
    'order' => ['UF_NUMBER' => 'DESC'],
    'limit' => 1
])->fetchObject();
if($lastDraw) $startDrawNumber = $lastDraw->getUfNumber() + 1;

?>
<div class="result" data-number="<?=$startDrawNumber?>">

</div>
<script type="text/javascript">

    function step() {

        const number = $(".result").data("number");
        const url = "https://www.stoloto.ru/ruslotto/archive/" + number;

        fetchUrl(url);
    }

    function fetchUrl(url) {

        console.log(url);

        $.get({
            url: url
        }).done(function (data) {

            requestProcessData(data);

        }).fail(function (jqXHR, textStatus, errorThrown) {


        });
    }

    function requestProcessData(data) {

        const _this = this;

        $.post(
            "/tools/loto/ajax/load.php",
            {
                data: data
            }, null, "json").done(function(result) {


            }).fail(function(jqXHR, textStatus, errorThrown) {


            });
    }

    $(document).ready(function() {

        step();
    });
</script>
<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");
?>