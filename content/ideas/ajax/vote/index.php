<?php

declare(strict_types=1);

use Bitrix\Main\Application;
use Bitrix\Main\Type\DateTime;
use Kimet\Trade\Entities\Content\IdeaVotesTable;

define('NO_KEEP_STATISTIC', true);
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

global $USER;
header('Content-Type: application/json; charset=utf-8');

$reply = static function (array $data, int $status = 200): void {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    die();
};

\Bitrix\Main\Loader::includeModule('iblock');
$userId = $USER->IsAuthorized() ? (int)$USER->GetID() : 0;
$ids = array_slice(array_filter(array_map('intval', explode(',', (string)($_REQUEST['ids'] ?? '')))), 0, 50);

$state = static function (array $ids) use ($userId): array {
    $items = array_fill_keys($ids, ['count' => 0, 'voted' => false]);
    if ($ids) {
        $rows = IdeaVotesTable::getList(['select' => ['UF_IDEA_ID', 'UF_USER_ID'], 'filter' => ['@UF_IDEA_ID' => $ids]]);
        while ($row = $rows->fetch()) {
            $id = (int)$row['UF_IDEA_ID'];
            $items[$id]['count']++;
            $items[$id]['voted'] = $items[$id]['voted'] || ($userId && (int)$row['UF_USER_ID'] === $userId);
        }
    }
    return ['items' => $items, 'authorized' => $userId > 0, 'sessid' => bitrix_sessid()];
};

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $reply($state($ids));
}

if (!$userId) {
    $reply(['error' => 'Войдите, чтобы проголосовать'], 401);
}
if (!check_bitrix_sessid()) {
    $reply(['error' => 'Сессия истекла, обновите страницу'], 403);
}

$ideaId = (int)($_POST['id'] ?? 0);
$idea = \Bitrix\Iblock\ElementTable::getList([
    'select' => ['ID'],
    'filter' => ['=ID' => $ideaId, '=IBLOCK_ID' => 24, '=ACTIVE' => 'Y'],
])->fetch();
if (!$idea) {
    $reply(['error' => 'Идея не найдена'], 404);
}

// Блокировка не даёт двумя одновременными запросами проголосовать дважды
$connection = Application::getConnection();
$lock = "idea_vote_{$ideaId}_{$userId}";
if (!$connection->lock($lock)) {
    $reply(['error' => 'Повторите попытку'], 409);
}
try {
    if (!IdeaVotesTable::getCount(['=UF_IDEA_ID' => $ideaId, '=UF_USER_ID' => $userId])) {
        $result = IdeaVotesTable::add([
            'UF_IDEA_ID' => $ideaId,
            'UF_USER_ID' => $userId,
            'UF_DATETIME' => new DateTime(),
            'UF_RATE' => 1,
        ]);
        if (!$result->isSuccess()) {
            $reply(['error' => 'Не удалось сохранить голос'], 500);
        }
    }
} finally {
    $connection->unlock($lock);
}

$reply($state([$ideaId]));
