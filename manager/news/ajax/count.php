<?php

declare(strict_types=1);

define('NO_KEEP_STATISTIC', true);
define('NOT_CHECK_PERMISSIONS', false);

use Kimet\Trade\Application;
use Kimet\Trade\Entities\Helpers\HighloadIBlock;

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

global $USER;
header('Content-Type: application/json; charset=utf-8');

if (!$USER->IsAdmin()) {
    http_response_code(403);
    echo json_encode(['error' => 'forbidden']);
    die();
}

// Тот же отбор, что и на странице /manager/news/
$count = HighloadIBlock::getEntityClass('Tasks')::getCount([
    'UF_QUEUE' => Application::getQueuesBrokerExchange('news'),
    'UF_TYPE' => 'estimation.question',
    'UF_PROCESSED' => 'N',
]);

echo json_encode(['count' => (int)$count]);
die();
