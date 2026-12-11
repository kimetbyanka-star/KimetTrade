<?php

declare(strict_types=1);

use Bitrix\Iblock\ElementTable;
use Bitrix\Main\Loader;
use Kimet\Trade\Entities\Moex\Portfolio\SecuritiesPortfolioItemsTable as ItemsTable;
use Kimet\Trade\Entities\Moex\Portfolio\SecuritiesPortfolioTable as PortfolioTable;

define('NO_KEEP_STATISTIC', true);
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

header('Content-Type: text/html; charset=utf-8');

$notice = static function (string $text): void {
    echo '<div class="alert alert-light border">' . htmlspecialcharsbx($text) . '</div>';
    die();
};

Loader::includeModule('iblock');
$portfolio = ElementTable::getList([
    'select' => ['ID', 'NAME'],
    'filter' => ['=ID' => (int)($_GET['id'] ?? 0), '=IBLOCK.CODE' => 'SecuritiesPortfolio', '=ACTIVE' => 'Y'],
])->fetch();
if (!$portfolio) {
    $notice('Портфель не найден');
}

// Портфель публичный: позиции всех пользователей суммируются по тикерам
$rows = PortfolioTable::getList([
    'select' => ['UF_TICKER_ID', 'UF_TITLE', 'UF_VOLUME'],
    'filter' => ['UF_PORTFOLIO_ID' => (int)$portfolio['ID']],
    'order' => ['UF_TITLE' => 'ASC'],
]);

$totals = [];
while ($row = $rows->fetch()) {
    $tickerId = (int)$row['UF_TICKER_ID'];
    $totals[$tickerId] ??= ['UF_TITLE' => $row['UF_TITLE'], 'UF_VOLUME' => 0.0];
    $totals[$tickerId]['UF_VOLUME'] += (float)$row['UF_VOLUME'];
}

$money = $totals[ItemsTable::MONEY_TICKER_ID]['UF_VOLUME'] ?? 0.0;
unset($totals[ItemsTable::MONEY_TICKER_ID]);
$positions = array_filter($totals, static fn(array $row): bool => $row['UF_VOLUME'] != 0);
?>
<div class="card shadow-sm border-0 rounded-4 overflow-hidden">
    <div class="card-header bg-dark text-white p-3">
        <div class="small text-white-50">Портфель</div>
        <div class="h5 mb-3"><?= htmlspecialcharsbx($portfolio['NAME']) ?></div>
        <div class="small text-white-50">Деньги</div>
        <div class="h3 mb-0 <?= $money < 0 ? 'text-danger' : '' ?>"><?= number_format($money, 2, ',', ' ') ?></div>
    </div>
    <ul class="list-group list-group-flush">
        <?php foreach ($positions as $position): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span><?= htmlspecialcharsbx($position['UF_TITLE']) ?></span>
                <span class="badge rounded-pill text-bg-light border"><?= (float)$position['UF_VOLUME'] ?> шт.</span>
            </li>
        <?php endforeach; ?>
        <?php if (!$positions): ?>
            <li class="list-group-item text-muted">Бумаг пока нет</li>
        <?php endif; ?>
    </ul>
</div>
