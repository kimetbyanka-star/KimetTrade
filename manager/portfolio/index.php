<?php

declare(strict_types=1);

use Bitrix\Iblock\ElementTable;
use Bitrix\Iblock\Elements\ElementTickersTable;
use Bitrix\Main\Loader;
use Bitrix\Main\Type\DateTime;
use Kimet\Trade\Entities\Moex\Portfolio\SecuritiesPortfolioItemsTable as ItemsTable;
use Kimet\Trade\Entities\Moex\Portfolio\SecuritiesPortfolioTable as PortfolioTable;

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

global $USER, $APPLICATION;
$isAdmin = $USER->IsAdmin();
$errors = [];
$portfolios = $tickers = $positions = [];
$portfolioId = (int)($_REQUEST['portfolio'] ?? 0);

if ($isAdmin) {
    Loader::includeModule('iblock');

    $rows = ElementTable::getList([
        'select' => ['ID', 'NAME'],
        'filter' => ['=IBLOCK.CODE' => 'SecuritiesPortfolio', '=ACTIVE' => 'Y'],
        'order' => ['SORT' => 'ASC', 'NAME' => 'ASC'],
    ]);
    while ($row = $rows->fetch()) {
        $portfolios[(int)$row['ID']] = $row['NAME'];
    }
    if (!isset($portfolios[$portfolioId])) {
        $portfolioId = (int)array_key_first($portfolios);
    }

    $rows = ElementTickersTable::getList([
        'select' => ['ID', 'NAME'],
        'filter' => ['=ACTIVE' => 'Y'],
        'order' => ['NAME' => 'ASC'],
    ]);
    while ($row = $rows->fetch()) {
        $tickers[(int)$row['ID']] = $row['NAME'];
    }

    $userId = (int)$USER->GetID();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $number = static fn(string $name): float => (float)str_replace(',', '.', (string)($_POST[$name] ?? ''));

        $tickerId = (int)($_POST['ticker'] ?? 0);
        $operation = (int)($_POST['operation'] ?? 0);
        $volume = $number('volume');
        $price = $number('price');
        $comBroker = $number('com_broker');
        $comMarket = $number('com_market');
        $date = \DateTime::createFromFormat('Y-m-d\TH:i', (string)($_POST['datetime'] ?? ''));

        if (!check_bitrix_sessid()) {
            $errors[] = 'Сессия истекла, отправьте форму ещё раз.';
        }
        if (!isset($portfolios[(int)($_POST['portfolio'] ?? 0)])) {
            $errors[] = 'Выберите портфель.';
        }
        if (!isset($tickers[$tickerId]) && $tickerId != 0) {
            $errors[] = 'Выберите тикер.';
        }
        if (!in_array($operation, [ItemsTable::OPERATION_BUY, ItemsTable::OPERATION_SELL], true)) {
            $errors[] = 'Выберите тип операции.';
        }
        if ($volume <= 0 || $price <= 0 || $comBroker < 0 || $comMarket < 0) {
            $errors[] = 'Объём и цена должны быть больше нуля, комиссии не меньше нуля.';
        }
        if (!$date) {
            $errors[] = 'Укажите дату и время сделки.';
        }

        if (!$errors && $operation === ItemsTable::OPERATION_SELL) {
            $held = PortfolioTable::getList([
                'select' => ['UF_VOLUME'],
                'filter' => ['UF_PORTFOLIO_ID' => $portfolioId, 'UF_USER_ID' => $userId, 'UF_TICKER_ID' => $tickerId],
            ])->fetch();
            if ($volume > (float)($held['UF_VOLUME'] ?? 0)) {
                $errors[] = 'Нельзя продать больше, чем есть в портфеле.';
            }
        }

        if (!$errors) {
            // Сделка и пересчёт позиции сохраняются вместе или не сохраняются вовсе
            $connection = \Bitrix\Main\Application::getConnection();
            $connection->startTransaction();
            try {
                $result = ItemsTable::add([
                    'UF_PORTFOLIO_ID' => $portfolioId,
                    'UF_USER_ID' => $userId,
                    'UF_TITLE' => $tickers[$tickerId],
                    'UF_TICKER_ID' => $tickerId,
                    'UF_OPERATION' => $operation,
                    'UF_VOLUME' => $volume,
                    'UF_PRICE' => $price,
                    'UF_SUM' => round($volume * $price, 2),
                    'UF_COM_BROCKER' => $comBroker,
                    'UF_COM_MARKET' => $comMarket,
                    'UF_DATETIME' => DateTime::createFromPhp($date),
                ]);
                if (!$result->isSuccess()) {
                    throw new \RuntimeException(implode('; ', $result->getErrorMessages()));
                }
                $connection->commitTransaction();
                LocalRedirect('/manager/portfolio/?portfolio=' . $portfolioId . '&saved=Y');
            } catch (\Exception $e) {
                $connection->rollbackTransaction();
                AddMessage2Log($e->getMessage());
                $errors[] = 'Не удалось сохранить сделку.';
            }
        }
    }

    $positions = PortfolioTable::getList([
        'select' => ['UF_TICKER_ID', 'UF_TITLE', 'UF_VOLUME'],
        'filter' => ['UF_PORTFOLIO_ID' => $portfolioId, 'UF_USER_ID' => $userId, '!=UF_VOLUME' => 0],
        'order' => ['UF_TITLE' => 'ASC'],
    ])->fetchAll();
}

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php';
$APPLICATION->SetTitle('Портфель и сделки');

if (!$isAdmin) {
    echo '<div class="alert alert-danger">Доступ запрещён</div>';
} elseif (!$portfolios) {
    echo '<div class="alert alert-warning">В инфоблоке SecuritiesPortfolio нет активных портфелей.</div>';
} else {
?>
<?php foreach ($errors as $error): ?>
    <div class="alert alert-danger"><?= htmlspecialcharsbx($error) ?></div>
<?php endforeach; ?>
<?php if (($_GET['saved'] ?? '') === 'Y' && !$errors): ?>
    <div class="alert alert-success">Сделка сохранена</div>
<?php endif; ?>

<form method="get" class="mb-3">
    <label class="form-label" for="portfolio">Портфель</label>
    <select class="form-select" id="portfolio" name="portfolio" onchange="this.form.submit()">
        <?php foreach ($portfolios as $id => $name): ?>
            <option value="<?= $id ?>" <?= $id === $portfolioId ? 'selected' : '' ?>><?= htmlspecialcharsbx($name) ?></option>
        <?php endforeach; ?>
    </select>
</form>

<h4>Новая сделка</h4>
<form method="post" action="/manager/portfolio/?portfolio=<?= $portfolioId ?>" class="row g-2 mb-4">
    <?= bitrix_sessid_post() ?>
    <input type="hidden" name="portfolio" value="<?= $portfolioId ?>">
    <div class="col-md-4"><label class="form-label">Тикер</label>
        <select class="form-select" name="ticker" required>
            <option value="">Выберите</option>
            <option value="0">Деньги</option>
            <?php foreach ($tickers as $id => $name): ?>
                <option value="<?= $id ?>" <?= $id === (int)($_POST['ticker'] ?? 0) ? 'selected' : '' ?>><?= htmlspecialcharsbx($name) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-4"><label class="form-label">Операция</label>
        <select class="form-select" name="operation">
            <option value="<?= ItemsTable::OPERATION_BUY ?>">Покупка</option>
            <option value="<?= ItemsTable::OPERATION_SELL ?>" <?= (int)($_POST['operation'] ?? 0) === ItemsTable::OPERATION_SELL ? 'selected' : '' ?>>Продажа</option>
        </select>
    </div>
    <?php foreach ([
        'datetime' => ['Дата и время', 'datetime-local', date('Y-m-d\TH:i')],
        'volume' => ['Объём, шт.', 'number', ''],
        'price' => ['Цена', 'number', ''],
        'com_broker' => ['Комиссия брокера', 'number', '0'],
        'com_market' => ['Комиссия биржи', 'number', '0'],
    ] as $name => [$label, $type, $default]): ?>
        <div class="col-md-4"><label class="form-label"><?= $label ?></label>
            <input class="form-control" type="<?= $type ?>" name="<?= $name ?>" required
                <?= $type === 'number' ? 'step="any" min="0"' : '' ?>
                value="<?= htmlspecialcharsbx((string)($_POST[$name] ?? $default)) ?>">
        </div>
    <?php endforeach; ?>
    <div class="col-12"><button class="btn btn-primary" type="submit">Сохранить сделку</button></div>
</form>

<h4>Текущий портфель</h4>
<table class="table table-striped">
    <thead><tr><th>Бумага</th><th class="text-end">Количество</th></tr></thead>
    <tbody>
    <?php foreach ($positions as $position): ?>
        <tr>
            <td><?= htmlspecialcharsbx($tickers[(int)$position['UF_TICKER_ID']] ? $position['UF_TITLE'] : 'Деньги') ?></td>
            <td class="text-end"><?= (float)$position['UF_VOLUME'] ?></td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$positions): ?><tr><td colspan="2">Позиций пока нет</td></tr><?php endif; ?>
    </tbody>
</table>
<?php
}

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php';
