<?php

namespace Kimet\Trade\Monolog\Formatter;

use Monolog\Formatter\FormatterInterface;
use Monolog\Logger;

class BitrixHlblFormatter implements FormatterInterface
{
    /**
     * {@inheritdoc}
     */
    public function format(array $record)
    {
        $record['itemId'] = null;
        $record['level'] = static::toBitrixLevel($record['level']);

        if (!empty($record['context']))
        {
            foreach ($record['context'] as $field => $value)
            {
                if ($field === 'itemId') $record['itemId'] = $value;
                else
                {
                    if (is_array($value)) $value = var_export($value, true);
                    $record['message'] .= '<br><br>' . $field . ': ' . $value;
                }
            }
        }

        return $record;
    }

    /**
     * {@inheritdoc}
     */
    public function formatBatch(array $records)
    {
        $formatted = array();
        foreach ($records as $record) $formatted[] = $this->format($record);

        return $formatted;
    }

    public static function toBitrixLevel($level)
    {
        $levels = static::logLevels();

        if (isset($levels[$level])) return $levels[$level];

        return false;
    }

    public static function logLevels(): array
    {
        return array(
            Logger::DEBUG => 4,
            Logger::INFO => 5,
            Logger::NOTICE => 6,
            Logger::WARNING => 6,
            Logger::ERROR => 7,
            Logger::CRITICAL => 7,
            Logger::ALERT => 7,
            Logger::EMERGENCY => 7,
        );
    }
}