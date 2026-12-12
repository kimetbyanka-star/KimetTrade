<?php

declare(strict_types=1);

/**
 * Выгружает все индексы текущей базы данных в /tools/services/data/indexes.json
 *
 * Запуск из консоли:  php /путь/к/сайту/tools/services/export-indexes.php
 * Из браузера скрипт не работает: структура БД не должна быть доступна снаружи.
 */

/**
 * Группирует строки information_schema.STATISTICS: таблица => индекс => описание.
 *
 * @param array<int, array<string, mixed>> $rows строки, отсортированные по таблице, индексу и позиции колонки
 */
function groupIndexes(array $rows): array
{
    $tables = [];

    foreach ($rows as $row) {
        $table = (string)$row['TABLE_NAME'];
        $name = (string)$row['INDEX_NAME'];

        $tables[$table][$name] ??= [
            'name' => $name,
            'primary' => $name === 'PRIMARY',
            'unique' => (int)$row['NON_UNIQUE'] === 0,
            'type' => (string)$row['INDEX_TYPE'],
            'comment' => (string)($row['INDEX_COMMENT'] ?? ''),
            'columns' => [],
        ];

        $tables[$table][$name]['columns'][] = [
            // у функциональных индексов имени колонки нет
            'name' => $row['COLUMN_NAME'] !== null ? (string)$row['COLUMN_NAME'] : null,
            'order' => $row['COLLATION'] === 'D' ? 'DESC' : 'ASC',
            'prefix_length' => $row['SUB_PART'] !== null ? (int)$row['SUB_PART'] : null,
        ];
    }

    $result = [];
    foreach ($tables as $table => $indexes) {
        $result[] = ['table' => $table, 'indexes' => array_values($indexes)];
    }

    return $result;
}

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$_SERVER['DOCUMENT_ROOT'] = realpath(__DIR__ . '/../..');
define('NO_KEEP_STATISTIC', true);
define('NOT_CHECK_PERMISSIONS', true);
define('BX_BUFFER_USED', true);
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

try {
    $connection = \Bitrix\Main\Application::getConnection();
    $sqlHelper = $connection->getSqlHelper();

    $rows = $connection->query(
        'SELECT TABLE_NAME, INDEX_NAME, NON_UNIQUE, SEQ_IN_INDEX, COLUMN_NAME, COLLATION, SUB_PART, INDEX_TYPE, INDEX_COMMENT
         FROM information_schema.STATISTICS
         WHERE TABLE_SCHEMA = DATABASE()
         ORDER BY TABLE_NAME, INDEX_NAME, SEQ_IN_INDEX'
    )->fetchAll();

    $tables = groupIndexes($rows);
    $indexCount = array_sum(array_map(static fn(array $t): int => count($t['indexes']), $tables));

    $data = [
        'database' => $connection->getDatabase(),
        'generated_at' => date('c'),
        'tables_count' => count($tables),
        'indexes_count' => $indexCount,
        'tables' => $tables,
    ];

    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);

    $dir = __DIR__ . '/data';
    if (!is_dir($dir) && !mkdir($dir, 0750, true) && !is_dir($dir)) {
        throw new RuntimeException("Не удалось создать каталог $dir");
    }

    // Пишем во временный файл и переименовываем, чтобы не оставить половину файла при сбое
    $file = $dir . '/indexes.json';
    $tmp = $file . '.tmp';
    if (file_put_contents($tmp, $json . "\n", LOCK_EX) === false || !rename($tmp, $file)) {
        throw new RuntimeException("Не удалось записать $file");
    }
    chmod($file, 0640);

    fwrite(STDOUT, sprintf("Готово: таблиц %d, индексов %d. Файл: %s\n", count($tables), $indexCount, $file));
} catch (Throwable $e) {
    fwrite(STDERR, 'Ошибка: ' . $e->getMessage() . "\n");
    exit(1);
}
