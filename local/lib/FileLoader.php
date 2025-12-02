<?php

namespace Kimet\Trade;

class FileLoader
{
    /**
     * Подключает все PHP-файлы из указанной директории.
     *
     * @param string $directory
     * @param array $priorityFiles Массив имён файлов (без пути), которые нужно подключить первыми
     * @return void
     */
    public static function includeFromDirectory(string $directory, array $priorityFiles = []): void
    {
        if (!is_dir($directory)) {
            return;
        }

        // Подключаем приоритетные файлы
        foreach ($priorityFiles as $fileName) {
            $filePath = $directory . DIRECTORY_SEPARATOR . $fileName;
            if (is_file($filePath) && pathinfo($filePath, PATHINFO_EXTENSION) === 'php') {
                require_once $filePath;
            }
        }

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($directory)
        );
        foreach ($iterator as $file) {
            if (
                $file->isFile() &&
                $file->getExtension() === 'php' &&
                !in_array($file->getBasename(), $priorityFiles, true)
            ) {
                require_once $file->getPathname();
            }
        }
    }
}