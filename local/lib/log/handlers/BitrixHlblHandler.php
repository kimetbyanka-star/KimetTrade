<?php

namespace Kimet\Trade\Monolog\Handler;

use Monolog\Handler\AbstractProcessingHandler;
use Monolog\Logger;
use Kimet\Trade\Monolog\Formatter\BitrixHlblFormatter;
use Monolog\Formatter\FormatterInterface;

class BitrixHlblHandler extends AbstractProcessingHandler
{
    private $hlblockId;

    public function __construct($hlblockIdl, $level = Logger::DEBUG, $bubble = true)
    {
        parent::__construct($level, $bubble);
        $this->hlblockId = $hlblockIdl;
    }

    protected function getHlblEntityClass()
    {
        if (!\Bitrix\Main\Loader::includeModule('highloadblock')) throw new \RuntimeException('Модуль highloadblock не подключен');

        $hlblock = \Bitrix\Highloadblock\HighloadBlockTable::getById($this->hlblockId)->fetch();
        if (!$hlblock) throw new \RuntimeException("Highloadblock c ID {$this->hlblockId} не найден");

        $entity = \Bitrix\Highloadblock\HighloadBlockTable::compileEntity($hlblock);
        return $entity->getDataClass();
    }

    protected function write(array $record): void
    {
        $entityClass = $this->getHlblEntityClass();

        $fields = [
            'UF_LEVEL' => $record["formatted"]['level'],
            'UF_MESSAGE' => $record['message'],
            'UF_CONTEXT' => json_encode($record['context'], JSON_UNESCAPED_UNICODE),
            'UF_DATETIME' => new \Bitrix\Main\Type\DateTime(),
        ];

        $entityClass::add($fields);
    }

    protected function getDefaultFormatter(): FormatterInterface
    {
        return new BitrixHlblFormatter();
    }
}