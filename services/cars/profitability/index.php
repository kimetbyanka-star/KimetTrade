<?php

use Kimet\Trade\Helpers\Algoritm\CarOwnershipProfitability;
use Kimet\Trade\Application;
use \Bitrix\Main\Page\Asset;


require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Рентабельность владения автомобилем");
$APPLICATION->SetPageProperty("not_show_nav_chain", "Y");

Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/highcharts.js", true);
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/accessibility.js", true);
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/exporting.js", true);
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/export-data.js", true);
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/libs/highcharts/code/modules/offline-exporting.js", true);

$report  = null;
$error   = null;
$input   = [];
$charts  = null;
$depInfo = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $input = [
                'age'                => (float)($_POST['age'] ?? 0),
                'annualMileage'      => (float)($_POST['annualMileage'] ?? 0),
                'repairsPerYear'     => (float)($_POST['repairsPerYear'] ?? 0),
                'repairCost'         => (float)($_POST['repairCost'] ?? 0),
                'hourlyWage'         => (float)($_POST['hourlyWage'] ?? 0),
                'repairHours'        => (float)($_POST['repairHours'] ?? 0),
                'downtimeDays'       => (float)($_POST['downtimeDays'] ?? 0),
                'hoursPerWorkday'    => (float)($_POST['hoursPerWorkday'] ?? 8),

            // Старая
                'oldCarResidual'     => (float)($_POST['oldCarResidual'] ?? 0),
                'oldCarOrigin'       => (string)($_POST['oldCarOrigin'] ?? 'japanese'),
                'autoDepreciationOld'=> isset($_POST['autoDepreciationOld']),
                'depreciationOld'    => (float)($_POST['depreciationOld'] ?? 0),
                'autoResidualOld'    => isset($_POST['autoResidualOld']),
                'oldCarResidualEnd'  => (float)($_POST['oldCarResidualEnd'] ?? 0),

            // Новая
                'newCarPrice'        => (float)($_POST['newCarPrice'] ?? 0),
                'newCarOrigin'       => (string)($_POST['newCarOrigin'] ?? 'japanese'),
                'autoDepreciationNew'=> isset($_POST['autoDepreciationNew']),
                'depreciationNew'    => (float)($_POST['depreciationNew'] ?? 0),
                'autoResidualNew'    => isset($_POST['autoResidualNew']),
                'newCarResidualEnd'  => (float)($_POST['newCarResidualEnd'] ?? 0),

            // Общие
                'fuelNew'            => (float)($_POST['fuelNew'] ?? 0),
                'fuelOld'            => (float)($_POST['fuelOld'] ?? 0),
                'fuelPrice'          => (float)($_POST['fuelPrice'] ?? 0),
                'otherCostsNew'      => (float)($_POST['otherCostsNew'] ?? 0),
                'otherCostsOld'      => (float)($_POST['otherCostsOld'] ?? 0),
                'discountRate'       => (float)($_POST['discountRate'] ?? 0) / 100.0,
                'horizonYears'       => (int)  ($_POST['horizonYears'] ?? 3),
        ];

        $calc   = new CarOwnershipProfitability($input);
        $report = $calc->report();

        $charts = [
                'npvSeries'   => $calc->npvSeries(),
                'breakdown'   => $calc->costBreakdown(),
                'sensitivity' => $calc->mileageSensitivity(20),
        ];
    } catch (\Throwable $e) {
        $error = $e->getMessage();
    }
}

function old(string $key, $default = ''): string
{
    global $input;
    return htmlspecialchars((string)($input[$key] ?? $default), ENT_QUOTES);
}
function oldChecked(string $key, bool $default): string
{
    $val = array_key_exists($key, $_POST) ? isset($_POST[$key]) : $default;
    return $val ? 'checked' : '';
}

$coeffsList = CarOwnershipProfitability::DEPRECIATION_COEFFS;

// Значения селектов по умолчанию
$selOldOrigin = $_POST['oldCarOrigin'] ?? 'japanese';
$selNewOrigin = $_POST['newCarOrigin'] ?? 'japanese';

/** Хелпер: рендер селекта категорий */
function renderOriginSelect(string $name, string $selected, array $coeffsList): void
{
    echo '<select name="' . htmlspecialchars($name) . '" class="form-select">';
    foreach ($coeffsList as $key => $c) {
        $sel = $selected === $key ? ' selected' : '';
        echo '<option value="' . htmlspecialchars($key) . '"' . $sel . '>'
                . htmlspecialchars($c['label'])
                . ' (ΔT=' . $c['dT'] . ', ΔL=' . $c['dL'] . ')</option>';
    }
    echo '</select>';
}

?>
<style>
    body { background: #f5f7fb; }
    .card-header { font-weight: 600; }
    .result-badge { font-size: 1.1rem; padding: .6rem 1rem; }
    .param-note { font-size: .8rem; color: #6c757d; }
    .sticky-result { position: sticky; top: 1rem; }
    .chart-wrapper { width: 100%; height: 340px; }
    .dep-box {
        background: #f8f9fa;
        border-left: 4px solid #0dcaf0;
        padding: .75rem 1rem;
        border-radius: 6px;
    }
    .dep-box .row > div { padding-top: .25rem; padding-bottom: .25rem; }
</style>
<div class="container py-4">

    <p class="text-muted mb-4">
        Сравнение старой машины с новой того же класса.
        <strong>R &gt; 0</strong> — старая выгоднее, <strong>R &lt; 0</strong> — выгоднее новая.
    </p>
    <p>
        <strong>NPV</strong> — это сумма всех будущих денежных потоков, приведённых к сегодняшнему дню через дисконтирование, минус первоначальные вложения. Простыми словами: сколько денег в сегодняшних рублях принесёт или съест решение, если учесть, что «завтрашний рубль дешевле сегодняшнего».
    </p>
    <!--<p><strong>Критический пробег отрицательный:</strong> новая машина проигрывает старой ещё до того, как мы учтём топливо. Даже если бы вы вообще не ездили (пробег 0), новая была бы дороже в год.</p>-->

    <?php if ($error): ?>
        <div class="alert alert-danger">Ошибка: <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-8">
            <form method="post" class="needs-validation" novalidate>

                <!-- СТАРАЯ МАШИНА -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">Старая машина</div>
                    <div class="card-body">
                        <div class="row g-3">

                            <!-- Категория старой -->
                            <div class="col-md-6">
                                <label class="form-label">Категория машины</label>
                                <?php renderOriginSelect('oldCarOrigin', $selOldOrigin, $coeffsList); ?>
                                <div class="param-note">Коэффициенты износа Р-03112194-0376-98</div>
                            </div>

                            <!-- Возраст -->
                            <div class="col-md-3">
                                <label class="form-label">Возраст, лет</label>
                                <input type="number" step="1" min="0" name="age" class="form-control"
                                       value="<?= old('age', 8) ?>" required>
                            </div>

                            <!-- Пробег -->
                            <div class="col-md-3">
                                <label class="form-label">Пробег в год, км</label>
                                <input type="number" step="100" min="0" name="annualMileage" class="form-control"
                                       value="<?= old('annualMileage', 15000) ?>" required>
                            </div>

                            <!-- Текущая остаточная -->
                            <div class="col-md-4">
                                <label class="form-label">Текущая стоимость, ₽</label>
                                <input type="number" step="1000" min="0" name="oldCarResidual" class="form-control"
                                       value="<?= old('oldCarResidual', 500000) ?>" required>
                            </div>

                            <!-- Автоамортизация старой -->
                            <div class="col-md-4">
                                <label class="form-label d-block">Амортизация</label>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox"
                                           id="autoDepreciationOld" name="autoDepreciationOld"
                                           value="1" <?= oldChecked('autoDepreciationOld', true) ?>>
                                    <label class="form-check-label" for="autoDepreciationOld">
                                        Рассчитать автоматически
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-4" id="manualDepOldBlock">
                                <label class="form-label">Амортизация, ₽/год (вручную)</label>
                                <input type="number" step="1000" min="0" name="depreciationOld"
                                       class="form-control" value="<?= old('depreciationOld', 50000) ?>">
                            </div>

                            <!-- Автоостаточная старой -->
                            <div class="col-md-4">
                                <label class="form-label d-block">Остаточная через N лет</label>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox"
                                           id="autoResidualOld" name="autoResidualOld"
                                           value="1" <?= oldChecked('autoResidualOld', true) ?>>
                                    <label class="form-check-label" for="autoResidualOld">
                                        Рассчитать автоматически
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-8" id="manualResidualOldBlock">
                                <label class="form-label">Остаточная через N лет, ₽ (вручную)</label>
                                <input type="number" step="1000" min="0" name="oldCarResidualEnd"
                                       class="form-control" value="<?= old('oldCarResidualEnd', 350000) ?>">
                            </div>

                            <!-- Ремонты -->
                            <div class="col-md-4">
                                <label class="form-label">Ремонтов в год, шт</label>
                                <input type="number" step="1" min="0" name="repairsPerYear" class="form-control"
                                       value="<?= old('repairsPerYear', 4) ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Средний ремонт, ₽</label>
                                <input type="number" step="500" min="0" name="repairCost" class="form-control"
                                       value="<?= old('repairCost', 15000) ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Дней простоя за ремонт</label>
                                <input type="number" step="0.5" min="0" name="downtimeDays" class="form-control"
                                       value="<?= old('downtimeDays', 1) ?>">
                            </div>

                            <!-- Топливо и прочее -->
                            <div class="col-md-4">
                                <label class="form-label">Расход, л/100 км</label>
                                <input type="number" step="0.1" min="0" name="fuelOld" class="form-control"
                                       value="<?= old('fuelOld', 10) ?>" required>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label">Прочие расходы, ₽/год</label>
                                <input type="number" step="1000" min="0" name="otherCostsOld" class="form-control"
                                       value="<?= old('otherCostsOld', 45000) ?>">
                                <div class="param-note">страховка, налоги, ТО</div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- НОВАЯ МАШИНА -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-success text-white">Новая машина того же класса</div>
                    <div class="card-body">
                        <div class="row g-3">

                            <!-- Категория новой -->
                            <div class="col-md-6">
                                <label class="form-label">Категория машины</label>
                                <?php renderOriginSelect('newCarOrigin', $selNewOrigin, $coeffsList); ?>
                            </div>

                            <!-- Цена -->
                            <div class="col-md-6">
                                <label class="form-label">Цена, ₽</label>
                                <input type="number" step="10000" min="0" name="newCarPrice" class="form-control"
                                       value="<?= old('newCarPrice', 2000000) ?>" required>
                            </div>

                            <!-- Автоамортизация новой -->
                            <div class="col-md-4">
                                <label class="form-label d-block">Амортизация</label>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox"
                                           id="autoDepreciationNew" name="autoDepreciationNew"
                                           value="1" <?= oldChecked('autoDepreciationNew', true) ?>>
                                    <label class="form-check-label" for="autoDepreciationNew">
                                        Рассчитать автоматически
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-8" id="manualDepNewBlock">
                                <label class="form-label">Амортизация, ₽/год (вручную)</label>
                                <input type="number" step="1000" min="0" name="depreciationNew"
                                       class="form-control" value="<?= old('depreciationNew', 200000) ?>">
                            </div>

                            <!-- Автоостаточная новой -->
                            <div class="col-md-4">
                                <label class="form-label d-block">Остаточная через N лет</label>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox"
                                           id="autoResidualNew" name="autoResidualNew"
                                           value="1" <?= oldChecked('autoResidualNew', true) ?>>
                                    <label class="form-check-label" for="autoResidualNew">
                                        Рассчитать автоматически
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-8" id="manualResidualNewBlock">
                                <label class="form-label">Остаточная через N лет, ₽ (вручную)</label>
                                <input type="number" step="1000" min="0" name="newCarResidualEnd"
                                       class="form-control" value="<?= old('newCarResidualEnd', 1400000) ?>">
                            </div>

                            <!-- Топливо и прочее -->
                            <div class="col-md-4">
                                <label class="form-label">Расход, л/100 км</label>
                                <input type="number" step="0.1" min="0" name="fuelNew" class="form-control"
                                       value="<?= old('fuelNew', 7) ?>" required>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label">Прочие расходы, ₽/год</label>
                                <input type="number" step="1000" min="0" name="otherCostsNew" class="form-control"
                                       value="<?= old('otherCostsNew', 60000) ?>">
                            </div>

                        </div>
                    </div>
                </div>

                <!-- ОБЩИЕ ПАРАМЕТРЫ -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-secondary text-white">Владелец и параметры расчёта</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Зарплата владельца, ₽/ч</label>
                                <input type="number" step="50" min="0" name="hourlyWage" class="form-control"
                                       value="<?= old('hourlyWage', 800) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Время на 1 ремонт, ч</label>
                                <input type="number" step="0.5" min="0" name="repairHours" class="form-control"
                                       value="<?= old('repairHours', 3) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Часов в рабочем дне</label>
                                <input type="number" step="1" min="1" name="hoursPerWorkday" class="form-control"
                                       value="<?= old('hoursPerWorkday', 8) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Цена топлива, ₽/л</label>
                                <input type="number" step="0.5" min="0" name="fuelPrice" class="form-control"
                                       value="<?= old('fuelPrice', 60) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Ставка дисконтирования, %</label>
                                <input type="number" step="0.5" min="0" name="discountRate" class="form-control"
                                       value="<?= old('discountRate', 0.15) * 100 ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Горизонт сравнения, лет</label>
                                <input type="number" step="1" min="1" max="30" name="horizonYears" class="form-control"
                                       value="<?= old('horizonYears', 3) ?>" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2 mb-5">
                    <button type="submit" class="btn btn-primary btn-lg px-4">Рассчитать</button>
                    <a href="?" class="btn btn-outline-secondary btn-lg px-4">Сбросить</a>
                </div>
            </form>
        </div>

        <!-- РЕЗУЛЬТАТ -->
        <div class="col-lg-4">
            <div class="sticky-result">
                <?php if ($report): ?>
                    <?php
                    $r = $report['profitabilityPercent'];
                    $badgeClass = $r > 0 ? 'bg-success' : 'bg-danger';
                    ?>
                    <div class="card shadow-sm mb-3">
                        <div class="card-header bg-dark text-white">Результат</div>
                        <div class="card-body text-center">
                            <div class="mb-2 text-muted small">Рентабельность старой vs новой</div>
                            <div class="display-6 fw-bold mb-3">
                                <?= number_format($r, 2, ',', ' ') ?> %
                            </div>
                            <span class="badge <?= $badgeClass ?> result-badge">
                                <?= htmlspecialchars($report['verdict']) ?>
                            </span>
                        </div>
                    </div>

                    <div class="card shadow-sm mb-3">
                        <div class="card-header">Годовые затраты</div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Старая машина</span>
                                <strong><?= number_format($report['annualCostOld'], 0, ',', ' ') ?> ₽</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Новая машина</span>
                                <strong><?= number_format($report['annualCostNew'], 0, ',', ' ') ?> ₽</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Годовая экономия</span>
                                <strong class="<?= $report['annualSaving'] > 0 ? 'text-success' : 'text-danger' ?>">
                                    <?= number_format($report['annualSaving'], 0, ',', ' ') ?> ₽
                                </strong>
                            </li>
                        </ul>
                    </div>

                    <!-- Старая машина: детали -->
                    <?php $oldD = $report['oldCar']; ?>
                    <div class="card shadow-sm mb-3">
                        <div class="card-header bg-primary text-white">Старая машина (детали)</div>
                        <div class="card-body">
                            <div class="dep-box mb-2">
                                <div class="row small">
                                    <div class="col-7 text-muted">Категория</div>
                                    <div class="col-5 text-end"><?= htmlspecialchars($oldD['originLabel']) ?></div>

                                    <div class="col-7 text-muted">ΔT / ΔL</div>
                                    <div class="col-5 text-end"><?= $oldD['deltaT'] ?> / <?= $oldD['deltaL'] ?></div>

                                    <div class="col-7 text-muted">Ω за 1 год</div>
                                    <div class="col-5 text-end"><?= $oldD['omega1'] ?></div>

                                    <div class="col-7 text-muted">Ω за N лет</div>
                                    <div class="col-5 text-end"><?= $oldD['omegaN'] ?></div>

                                    <div class="col-7 text-muted">Текущая стоимость</div>
                                    <div class="col-5 text-end">
                                        <?= number_format($oldD['currentValue'], 0, ',', ' ') ?> ₽
                                    </div>

                                    <div class="col-7 text-muted">Через N лет</div>
                                    <div class="col-5 text-end">
                                        <?= number_format($oldD['residualEnd'], 0, ',', ' ') ?> ₽
                                        (<?= $oldD['residualPercent'] ?>%)
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted small">Амортизация в год</span>
                                <strong><?= number_format($oldD['annualDep'], 0, ',', ' ') ?> ₽</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted small">Потеря за <?= (int)old('horizonYears', 3) ?> лет</span>
                                <strong class="text-danger">
                                    <?= number_format($oldD['totalLoss'], 0, ',', ' ') ?> ₽
                                </strong>
                            </div>
                        </div>
                    </div>

                    <!-- Новая машина: детали -->
                    <?php $newD = $report['newCar']; ?>
                    <div class="card shadow-sm mb-3">
                        <div class="card-header bg-success text-white">Новая машина (детали)</div>
                        <div class="card-body">
                            <div class="dep-box mb-2">
                                <div class="row small">
                                    <div class="col-7 text-muted">Категория</div>
                                    <div class="col-5 text-end"><?= htmlspecialchars($newD['originLabel']) ?></div>

                                    <div class="col-7 text-muted">ΔT / ΔL</div>
                                    <div class="col-5 text-end"><?= $newD['deltaT'] ?> / <?= $newD['deltaL'] ?></div>

                                    <div class="col-7 text-muted">Ω за 1 год</div>
                                    <div class="col-5 text-end"><?= $newD['omega1'] ?></div>

                                    <div class="col-7 text-muted">Ω за N лет</div>
                                    <div class="col-5 text-end"><?= $newD['omegaN'] ?></div>

                                    <div class="col-7 text-muted">Цена сейчас</div>
                                    <div class="col-5 text-end">
                                        <?= number_format($newD['currentValue'], 0, ',', ' ') ?> ₽
                                    </div>

                                    <div class="col-7 text-muted">Через N лет</div>
                                    <div class="col-5 text-end">
                                        <?= number_format($newD['residualEnd'], 0, ',', ' ') ?> ₽
                                        (<?= $newD['residualPercent'] ?>%)
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted small">Амортизация в год</span>
                                <strong><?= number_format($newD['annualDep'], 0, ',', ' ') ?> ₽</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted small">Потеря за <?= (int)old('horizonYears', 3) ?> лет</span>
                                <strong class="text-danger">
                                    <?= number_format($newD['totalLoss'], 0, ',', ' ') ?> ₽
                                </strong>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm mb-3">
                        <div class="card-header">NPV за горизонт</div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Старая</span>
                                <strong><?= number_format($report['npvOld'], 0, ',', ' ') ?> ₽</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Новая</span>
                                <strong><?= number_format($report['npvNew'], 0, ',', ' ') ?> ₽</strong>
                            </li>
                        </ul>
                    </div>

                    <!--<div class="card shadow-sm mb-3">
                        <div class="card-header">Точка окупаемости новой</div>
                        <div class="card-body">
                            <?php if ($report['criticalMileage'] !== null): ?>
                                <div class="text-muted small mb-1">Критический годовой пробег</div>
                                <div class="fs-4 fw-bold">
                                    <?= number_format($report['criticalMileage'], 0, ',', ' ') ?> км/год
                                </div>
                                <div class="param-note mt-2">При большем пробеге выгоднее новая.</div>
                            <?php else: ?>
                                <div class="text-muted small mb-1">Критический годовой пробег</div>
                                <div class="fs-5 fw-bold text-danger">Не достигается</div>
                                <div class="param-note mt-2">
                                    <?= htmlspecialchars($report['criticalMileageReason']) ?>.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>-->
                <?php else: ?>
                    <div class="card shadow-sm">
                        <div class="card-body text-muted text-center py-5">
                            Заполните форму и нажмите «Рассчитать»
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ГРАФИКИ -->
    <?php if ($charts): ?>
        <div class="row g-4 mt-2">
            <div class="col-lg-6">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-info text-white">NPV по годам</div>
                    <div class="card-body"><div id="npvChart" class="chart-wrapper"></div></div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-warning text-dark">Структура годовых затрат</div>
                    <div class="card-body"><div id="breakdownChart" class="chart-wrapper"></div></div>
                </div>
            </div>
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-danger text-white">Чувствительность к пробегу</div>
                    <div class="card-body"><div id="sensitivityChart" class="chart-wrapper"></div></div>
                </div>
            </div>
        </div>
    <?php endif; ?>

</div>

<script>
    function toggleManual() {
        const map = [
            ['autoDepreciationOld', 'manualDepOldBlock'],
            ['autoResidualOld',     'manualResidualOldBlock'],
            ['autoDepreciationNew', 'manualDepNewBlock'],
            ['autoResidualNew',     'manualResidualNewBlock'],
        ];
        map.forEach(([chk, blk]) => {
            const c = document.getElementById(chk);
            const b = document.getElementById(blk);
            if (c && b) b.style.display = c.checked ? 'none' : '';
        });
    }
    ['autoDepreciationOld','autoResidualOld','autoDepreciationNew','autoResidualNew']
        .forEach(id => document.getElementById(id)?.addEventListener('change', toggleManual));
    toggleManual();

    document.querySelectorAll('.needs-validation').forEach(form => {
        form.addEventListener('submit', e => {
            if (!form.checkValidity()) { e.preventDefault(); e.stopPropagation(); }
            form.classList.add('was-validated');
        });
    });
</script>

<?php if ($charts): ?>

    <script>
        const CHARTS = <?= json_encode($charts, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;

        Highcharts.setOptions({
            lang: { thousandsSep: ' ', decimalPoint: ',' },
            chart: {
                style: { fontFamily: 'system-ui, -apple-system, "Segoe UI", Roboto, sans-serif' },
                backgroundColor: 'transparent'
            },
            credits: { enabled: false },
            exporting: { sourceWidth: 900, sourceHeight: 500 },
            tooltip: { shared: true, useHTML: true, borderColor: '#dee2e6', borderRadius: 8, shadow: false }
        });

        Highcharts.chart('npvChart', {
            chart: { type: 'areaspline' },
            title: { text: null },
            xAxis: { categories: CHARTS.npvSeries.years.map(y => 'Год ' + y), crosshair: true },
            yAxis: {
                title: { text: 'NPV, ₽' },
                labels: { formatter: function () { return Highcharts.numberFormat(this.value, 0, ',', ' ') + ' ₽'; } }
            },
            tooltip: { pointFormat: '<span style="color:{point.color}">●</span> {series.name}: <b>{point.y:,.0f} ₽</b><br/>' },
            plotOptions: { areaspline: { fillOpacity: 0.12, lineWidth: 3, marker: { radius: 4 } } },
            series: [
                { name: 'Старая', color: '#0d6efd', data: CHARTS.npvSeries.old },
                { name: 'Новая',  color: '#198754', data: CHARTS.npvSeries.new }
            ],
            legend: { align: 'center', verticalAlign: 'bottom' }
        });

        Highcharts.chart('breakdownChart', {
            chart: { type: 'column' },
            title: { text: null },
            xAxis: { categories: CHARTS.breakdown.labels, crosshair: true },
            yAxis: {
                min: 0, title: { text: '₽/год' },
                labels: { formatter: function () { return Highcharts.numberFormat(this.value, 0, ',', ' ') + ' ₽'; } }
            },
            tooltip: { shared: true, pointFormat: '<span style="color:{point.color}">●</span> {series.name}: <b>{point.y:,.0f} ₽</b><br/>' },
            plotOptions: { column: { borderRadius: 4, groupPadding: 0.15, pointPadding: 0.05 } },
            series: [
                { name: 'Старая', color: '#0d6efd', data: CHARTS.breakdown.old },
                { name: 'Новая',  color: '#198754', data: CHARTS.breakdown.new }
            ],
            legend: { align: 'center', verticalAlign: 'bottom' }
        });

        Highcharts.chart('sensitivityChart', {
            chart: { type: 'areaspline' },
            title: { text: null },
            xAxis: {
                categories: CHARTS.sensitivity.mileage.map(m => Highcharts.numberFormat(m, 0, ',', ' ') + ' км'),
                crosshair: true, title: { text: 'Годовой пробег' }
            },
            yAxis: {
                title: { text: 'Рентабельность, %' },
                labels: { formatter: function () { return Highcharts.numberFormat(this.value, 0, ',', ' ') + ' %'; } },
                plotLines: [{
                    value: 0, color: '#adb5bd', width: 1, dashStyle: 'ShortDash', zIndex: 3,
                    label: { text: 'Порог', align: 'right', style: { color: '#6c757d', fontSize: '11px' } }
                }]
            },
            tooltip: { pointFormat: 'R = <b>{point.y:,.2f} %</b>' },
            plotOptions: { series: {
                    lineWidth: 3, fillOpacity: 0.15,
                    zones: [
                        { value: 0, color: '#dc3545', fillColor: 'rgba(220,53,69,.08)' },
                        { color: '#198754', fillColor: 'rgba(25,135,84,.08)' }
                    ]
                }},
            series: [{ name: 'R старой, %', data: CHARTS.sensitivity.r }],
            legend: { enabled: false }
        });
    </script>
<?php endif; ?>
<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");
?>
