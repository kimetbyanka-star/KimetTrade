<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

$APPLICATION->SetTitle("Анализ инвестиционной недвижимости. Недвижимость или вклад. Что выгоднее?");
$APPLICATION->SetPageProperty("description", "Анализ инвестиционной недвижимости. Калькулятор рассчитывающий, что выгоднее: ипвестиционная недвижимость или накопления на вкладе. Сравнение доходности вкладу и инвестиционной недвижимости.");
$APPLICATION->SetPageProperty("keywords", "вклад, инвестиции, недвижимость, анализ, калькулятор вклада, сравнение инвестиционной недвижимости и вклада");

use \Bitrix\Main\Page\Asset;
use \Kimet\Trade\Entities\Helpers\IBlock;

Asset::getInstance()->addJs("/realty/investment/workspace.js");

$regions = IBlock::getEnumValues(
        \Kimet\Trade\Entities\Content\ElementStatRealtyPricesTable::getIBlockId(),
        'REGION', ['VALUE' => 'ASC']);

$markets = IBlock::getEnumValues(
        \Kimet\Trade\Entities\Content\ElementStatRealtyPricesTable::getIBlockId(),
        'MARKET');

$types = IBlock::getEnumValues(
        \Kimet\Trade\Entities\Content\ElementStatRealtyPricesTable::getIBlockId(),
        'TYPE');

?>
<div class="workspace-realty">
    <form method="post" id="formRealty" name="formRealty" action="/realty/investment/ajax/calculate.php">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label for="region" class="pb-1">Регион</label>
                    <select class="form-control" id="region" name="region" required>
                        <option value="">Выберите регион</option>
                        <?php foreach ($regions as $region) { ?>
                            <option value="<?=$region->getXmlId()?>"><?=$region->getValue()?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-group mb-3">
                    <label for="market" class="pb-1">Рынок</label>
                    <select class="form-control" id="market" name="market" required>
                        <option value="">Выберите рынок</option>
                        <?php foreach ($markets as $market) { ?>
                            <option value="<?=$market->getXmlId()?>"><?=$market->getValue()?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-group mb-3">
                    <label for="type" class="pb-1">Тип недвижимости</label>
                    <select class="form-control" id="type" name="type" required>
                        <option value="">Выберите тип недвижимости</option>
                        <?php foreach ($types as $type) { ?>
                            <option value="<?=$type->getXmlId()?>"><?=$type->getValue()?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-group mb-3">
                    <label for="price" class="pb-1">Стоимость недвижимости, руб.</label>
                    <input type="number" class="form-control" id="price" name="price" placeholder="Введите стоимость недвижимости" required>
                </div>
                <div class="form-group mb-3">
                    <label for="loanTerm" class="pb-1">На сколько лет рассчитать?</label>
                    <input type="number" class="form-control" id="loanTerm" name="loanTerm" placeholder="Введите срок в годах" required>
                </div>
                <div class="form-group mb-3">
                    <label for="interestRate" class="pb-1">Дата покупки</label>
                    <input type="date" class="form-control" id="startDate" name="startDate" required>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="rent" value="Y" id="public">
                    <label class="form-check-label" for="public">
                        Сдаешь?
                    </label>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="public" value="Y" id="public">
                    <label class="form-check-label" for="public">
                        Опубликовать в истории?
                    </label>
                </div>
                <div class="form-group mb-3">
                    <button type="submit" class="btn btn-primary">Рассчитать</button>
                </div>
            </div>
            <div class="col-md-6">
                <div class="alert">
                    <a href="/realty/ipoteka/" class="btn btn-outline-secondary mb-3">Еще вариант: Ипотека против накоплений на депозите</a>
                </div>
                <div class="alert alert-info">
                    <h4>Как это работает?</h4>
                    <p>Этот калькулятор поможет вам сравнить доходность инвестиционной недвижимости и накопление средств на вкладе. Введите стоимость недвижимости, срок инвестиции и дату покупки.</p>
                </div>
        </div>
    </form>
    <div class="results mt-4 invisible">
        <h3>Результаты сравнения</h3>
        <div class="resultsContent">
            <!-- Здесь будут отображаться результаты после расчета -->
        </div>
    </div>
    <div class="history-results">

    </div>
</div>
<script type="text/javascript">
    $(document).ready(function () {
        const workspace = new WorkspaceRealty('.workspace-realty');
        workspace.init();
    });
</script>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>