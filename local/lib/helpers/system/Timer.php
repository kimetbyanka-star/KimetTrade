<?php

namespace Kimet\Trade\Helpers\System;

class Timer
{
    private array $timers = [];
    private array $checkpoints = [];
    private array $counters = [];

    /**
     * Запустить таймер
     */
    public function start(string $name = 'default'): self
    {
        $this->timers[$name] = [
            'start' => microtime(true),
            'end' => null,
            'paused' => 0,
            'pause_start' => null,
        ];

        return $this;
    }

    /**
     * Остановить таймер
     */
    public function stop(string $name = 'default'): float
    {
        if (!isset($this->timers[$name])) {
            throw new RuntimeException("Таймер '{$name}' не запущен");
        }

        // Если таймер на паузе — снимаем паузу
        if ($this->timers[$name]['pause_start'] !== null) {
            $this->timers[$name]['paused'] += microtime(true) - $this->timers[$name]['pause_start'];
            $this->timers[$name]['pause_start'] = null;
        }

        $this->timers[$name]['end'] = microtime(true);

        return $this->getElapsed($name);
    }

    /**
     * Пауза
     */
    public function pause(string $name = 'default'): self
    {
        if (!isset($this->timers[$name])) {
            throw new RuntimeException("Таймер '{$name}' не запущен");
        }

        if ($this->timers[$name]['pause_start'] === null) {
            $this->timers[$name]['pause_start'] = microtime(true);
        }

        return $this;
    }

    /**
     * Продолжить после паузы
     */
    public function resume(string $name = 'default'): self
    {
        if (!isset($this->timers[$name])) {
            throw new RuntimeException("Таймер '{$name}' не запущен");
        }

        if ($this->timers[$name]['pause_start'] !== null) {
            $this->timers[$name]['paused'] += microtime(true) - $this->timers[$name]['pause_start'];
            $this->timers[$name]['pause_start'] = null;
        }

        return $this;
    }

    /**
     * Получить прошедшее время
     */
    public function getElapsed(string $name = 'default'): float
    {
        if (!isset($this->timers[$name])) {
            throw new RuntimeException("Таймер '{$name}' не запущен");
        }

        $timer = $this->timers[$name];
        $end = $timer['end'] ?? microtime(true);
        $elapsed = $end - $timer['start'] - $timer['paused'];

        if ($timer['pause_start'] !== null) {
            $elapsed -= (microtime(true) - $timer['pause_start']);
        }

        return $elapsed;
    }

    /**
     * Добавить промежуточный замер (checkpoint)
     */
    public function checkpoint(string $name = 'default', ?string $label = null): self
    {
        $elapsed = $this->getElapsed($name);

        $this->checkpoints[$name][] = [
            'label' => $label ?? 'checkpoint_' . count($this->checkpoints[$name] ?? []),
            'time' => $elapsed,
            'memory' => memory_get_usage(true),
            'peak_memory' => memory_get_peak_usage(true),
            'timestamp' => microtime(true),
        ];

        return $this;
    }

    /**
     * Увеличить счетчик вызовов
     */
    public function increment(string $name = 'default', int $step = 1): self
    {
        if (!isset($this->counters[$name])) {
            $this->counters[$name] = 0;
        }
        $this->counters[$name] += $step;

        return $this;
    }

    /**
     * Обертка для замера функции
     */
    public function measure(string $name, callable $callback, ...$args)
    {
        $this->start($name);
        try {
            $result = $callback(...$args);
            $this->increment($name);
            return $result;
        } finally {
            $this->stop($name);
        }
    }

    /**
     * Форматирование времени
     */
    public static function format(float $seconds, int $precision = 4): string
    {
        if ($seconds < 0.001) {
            return round($seconds * 1_000_000, $precision) . ' мкс';
        } elseif ($seconds < 1) {
            return round($seconds * 1000, $precision) . ' мс';
        } elseif ($seconds < 60) {
            return round($seconds, $precision) . ' с';
        } else {
            $min = floor($seconds / 60);
            $sec = $seconds - ($min * 60);
            return sprintf('%d мин %.2f с', $min, $sec);
        }
    }

    /**
     * Форматирование памяти
     */
    public static function formatMemory(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $i = 0;
        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }
        return round($bytes, 2) . ' ' . $units[$i];
    }

    /**
     * Получить отчет
     */
    public function getReport(): array
    {
        $report = [
            'timers' => [],
            'checkpoints' => [],
            'counters' => $this->counters,
            'total_memory' => memory_get_usage(true),
            'peak_memory' => memory_get_peak_usage(true),
        ];

        foreach ($this->timers as $name => $timer) {
            $report['timers'][$name] = [
                'elapsed' => $this->getElapsed($name),
                'elapsed_formatted' => self::format($this->getElapsed($name)),
                'calls' => $this->counters[$name] ?? 0,
                'paused' => $timer['paused'],
            ];
        }

        $report['checkpoints'] = $this->checkpoints;

        return $report;
    }

    static public function u_sprintf(string $format, ...$args): string
    {
        // Заменяем %-Ns и %Ns на плейсхолдеры, обрабатывая их отдельно
        $result = '';
        $argIndex = 0;
        $offset = 0;

        preg_match_all('/%(-?)(\d*)s/', $format, $matches, PREG_OFFSET_CAPTURE);

        foreach ($matches[0] as $i => [$placeholder, $pos]) {
            $leftAlign = $matches[1][$i][0] === '-';
            $width     = (int)$matches[2][$i][0];

            $result .= substr($format, $offset, $pos - $offset);
            $result .= mb_pad(
                (string)$args[$argIndex++],
                $width,
                ' ',
                $leftAlign ? STR_PAD_RIGHT : STR_PAD_LEFT
            );
            $offset = $pos + strlen($placeholder);
        }

        $result .= substr($format, $offset);

        return $result;
    }

    /**
     * Вывести отчет в читаемом виде
     */
    public function printReport(bool $returnString = false): ?string
    {
        $report = $this->getReport();
        $lines = [];

        $lines[] = '<h5>ОТЧЕТ О ЗАМЕРАХ ВРЕМЕНИ</h5>';

        if (!empty($report['timers'])) {
            $lines[] = '<table class="table">';
            $lines[] = '<thead><tr><th colspan="4">ТАЙМЕРЫ</th></tr></thead>';
            $lines[] = sprintf('<tr><td>%s</td><td>%s</td><td>%s</td><td>%s</td></tr>', 'Имя', 'Время', 'Вызовов', 'Пауза');

            foreach ($report['timers'] as $name => $data) {
                $lines[] = sprintf(
                    '<tr><td>%s</td><td>%s</td><td>%d</td><td>%s</td></tr>',
                    $name,
                    $data['elapsed_formatted'],
                    $data['calls'],
                    self::format($data['paused'])
                );
            }

            $lines[] = '</table>';
        }

        if (!empty($report['checkpoints'])) {
            $lines[] = '';
            $lines[] = 'ПРОМЕЖУТОЧНЫЕ ЗАМЕРЫ:';
            $lines[] = str_repeat('-', 70);

            foreach ($report['checkpoints'] as $timerName => $points) {
                $lines[] = "  [{$timerName}]";
                $prevTime = 0;
                foreach ($points as $point) {
                    $delta = $point['time'] - $prevTime;
                    $prevTime = $point['time'];
                    $lines[] = sprintf(
                        '    %-25s %12s (+%s)  Память: %s',
                        $point['label'],
                        self::format($point['time']),
                        self::format($delta),
                        self::formatMemory($point['memory'])
                    );
                }
            }
        }

        $lines[] = '';
        $lines[] = str_repeat('-', 70);
        $lines[] = 'ПАМЯТЬ:';
        $lines[] = '  Текущая:        ' . self::formatMemory($report['total_memory']);
        $lines[] = '  Пиковая:        ' . self::formatMemory($report['peak_memory']);
        $lines[] = str_repeat('=', 70);

        $output = implode(PHP_EOL, $lines) . PHP_EOL;

        if ($returnString) {
            return $output;
        }

        echo $output;
        return null;
    }

    /**
     * Сбросить все замеры
     */
    public function reset(): self
    {
        $this->timers = [];
        $this->checkpoints = [];
        $this->counters = [];
        return $this;
    }

    /**
     * Получить отчет в JSON
     */
    public function toJson(int $flags = JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE): string
    {
        return json_encode($this->getReport(), $flags);
    }
}