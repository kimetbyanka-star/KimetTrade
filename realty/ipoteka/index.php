<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

$APPLICATION->SetTitle("Анализ недвижимости. Ипотека против вклада. Что выгоднее?");
$APPLICATION->SetPageProperty("description", "Анализ недвижимости. Калькулятор рассчитывающий, что выгоднее: ипотека или копить на вкладе. Сравнение доходности и расходов по ипотеке и вкладу.");
$APPLICATION->SetPageProperty("keywords", "вклад, ипотека, недвижимость, анализ, калькулятор ипотеки, калькулятор вклада, сравнение ипотеки и вклада");

use \Bitrix\Main\Page\Asset;
use \Kimet\Trade\Entities\Helpers\IBlock;

Asset::getInstance()->addJs("/realty/ipoteka/workspace.js");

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
    <form method="post" id="formRealty" name="formRealty" action="/realty/ipoteka/ajax/calculate.php">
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
                    <label for="price" class="pb-1">Стоимость покупки недвижимости, руб.</label>
                    <input type="number" class="form-control" id="price" name="price" placeholder="Введите стоимость недвижимости" required>
                </div>
                <div class="form-group mb-3">
                    <label for="initialPayment" class="pb-1">Первоначальный взнос, руб.</label>
                    <input type="number" class="form-control" id="initialPayment" name="initialPayment" placeholder="Введите первоначальный взнос" required>
                </div>
                <div class="form-group mb-3">
                    <label for="loanTerm" class="pb-1">Срок кредита, лет</label>
                    <input type="number" class="form-control" id="loanTerm" name="loanTerm" placeholder="Введите срок кредита в годах" required>
                </div>
                <div class="form-group mb-3">
                    <label for="annuityPayment" class="pb-1">Ануитетный платеж, руб. в мес.</label>
                    <input type="number" class="form-control" id="annuityPayment" name="annuityPayment" placeholder="Введите платеж по ипотеке" required>
                </div>
                <div class="form-group mb-3">
                    <label for="interestRate" class="pb-1">Дата начала ипотеки</label>
                    <input type="date" class="form-control" id="startDate" name="startDate" required>
                </div>
                <div class="form-group mb-3">
                    <label for="rent" class="pb-1">Сдаешь или снимаешь?</label>
                    <select class="form-control" id="rent" name="rent" required>
                        <option value="">Выберите вариант</option>
                        <option value="none">Нет, не сдаю и не снимаю</option>
                        <option value="rent">Сдаю</option>
                        <option value="renting">Снимаю</option>
                    </select>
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
                    <a href="/realty/investment/" class="btn btn-outline-secondary mb-3">Еще вариант: Инвестиционная квартира против депозита</a>
                </div>
                <div class="alert alert-info">
                    <h4>Как это работает?</h4>
                    <p>Этот калькулятор поможет вам сравнить два финансовых сценария: покупку недвижимости в ипотеку и накопление средств на вкладе. Введите стоимость недвижимости, первоначальный взнос, срок кредита, платеж и дату начала ипотеки. Также укажите, сдаете ли вы недвижимость в аренду или снимаете ее. Калькулятор рассчитает общую сумму выплат по ипотеке и сравнит ее с доходностью от вклада, учитывая возможные арендные платежи.</p>
                </div>
                <div class="alert alert-warning">
                    <h4>Важно!</h4>
                    <p>Указывайте максимально точные значения, так как на продолжительном времени даже небольшие неточности, могут повлиять на корректность результата.</p>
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