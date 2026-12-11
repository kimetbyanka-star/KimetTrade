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
<style>
.pf-widget { overflow: hidden; border: 1px solid #dbe5f3; border-radius: 16px; background: #fff; box-shadow: 0 12px 32px -18px rgba(37, 99, 235, .55); font-variant-numeric: tabular-nums; }
.pf-head { padding: 18px 20px; color: #fff; background: radial-gradient(circle at 100% 0, rgba(34, 211, 238, .55), transparent 55%), linear-gradient(135deg, #172554, #1d4ed8); }
.pf-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; }
.pf-label { font-size: .68rem; letter-spacing: .12em; text-transform: uppercase; color: #bfdbfe; }
.pf-name { font-size: 1.05rem; font-weight: 600; overflow-wrap: anywhere; }
.pf-count { padding: 3px 10px; border: 1px solid rgba(255, 255, 255, .3); border-radius: 20px; font-size: .75rem; white-space: nowrap; }
.pf-money { margin-top: 2px; font-size: 1.75rem; font-weight: 700; line-height: 1.2; overflow-wrap: anywhere; }
.pf-money.is-negative { color: #fda4af; }
.pf-list { margin: 0; padding: 6px 0; list-style: none; }
.pf-row { display: flex; align-items: center; gap: 12px; padding: 8px 20px; transition: background-color .15s; }
.pf-row:hover { background: #f1f6ff; }
.pf-icon { display: grid; place-items: center; flex: 0 0 32px; height: 32px; border-radius: 10px; color: #fff; font-size: .85rem; font-weight: 700; background: linear-gradient(135deg, #2563eb, #06b6d4); }
.pf-title { flex: 1; min-width: 0; overflow-wrap: anywhere; font-weight: 500; color: #1e293b; }
.pf-volume { font-weight: 700; color: #1d4ed8; white-space: nowrap; }
.pf-volume small { font-weight: 400; color: #94a3b8; }
.pf-empty { padding: 14px 20px; color: #94a3b8; }
</style>
<div class="pf-widget">
    <div class="pf-head">
        <div class="pf-top">
            <div>
                <div class="pf-label">Портфель</div>
                <div class="pf-name"><?= htmlspecialcharsbx($portfolio['NAME']) ?></div>
            </div>
            <span class="pf-count">Позиций: <?= count($positions) ?></span>
        </div>
        <div class="pf-label mt-3">Деньги</div>
        <div class="pf-money <?= $money < 0 ? 'is-negative' : '' ?>"><?= number_format($money, 2, ',', ' ') ?> ₽</div>
    </div>
    <ul class="pf-list">
        <?php foreach ($positions as $position): ?>
            <li class="pf-row">
                <span class="pf-icon" aria-hidden="true"><?= htmlspecialcharsbx(mb_strtoupper(mb_substr((string)$position['UF_TITLE'], 0, 1))) ?></span>
                <span class="pf-title"><?= htmlspecialcharsbx((string)$position['UF_TITLE']) ?></span>
                <span class="pf-volume"><?= (float)$position['UF_VOLUME'] ?> <small>шт.</small></span>
            </li>
        <?php endforeach; ?>
        <?php if (!$positions): ?>
            <li class="pf-empty">Бумаг пока нет</li>
        <?php endif; ?>
    </ul>
</div>
