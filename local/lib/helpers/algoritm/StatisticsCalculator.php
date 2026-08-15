<?php

namespace Kimet\Trade\Helpers\Algoritm;

class StatisticsCalculator
{
    /**
     * Вычисление стандартного отклонения
     *
     * @param array $data Массив значений
     * @param bool $isSample true - для выборки, false - для генеральной совокупности
     * @return float
     */
    public static function standardDeviation(array $data, bool $isSample = true): float
    {
        return sqrt(self::variance($data, $isSample));
    }

    /**
     * Вычисление дисперсии
     */
    public static function variance(array $data, bool $isSample = true): float
    {
        $n = count($data);

        if ($n === 0 || ($isSample && $n < 2)) return 0;

        $mean = self::mean($data);

        $sumOfSquares = 0;
        foreach ($data as $value) $sumOfSquares += pow($value - $mean, 2);

        return $sumOfSquares / ($isSample ? $n - 1 : $n);
    }

    /**
     * Вычисление среднего значения
     */
    public static function mean(array $data): float
    {
        if (count($data) === 0) {
            throw new \InvalidArgumentException('Массив не может быть пустым');
        }

        return array_sum($data) / count($data);
    }

    /**
     * Полная статистика
     */
    public static function getStats(array $data): array
    {
        return [
            'count' => count($data),
            'mean' => self::mean($data),
            'variance_sample' => self::variance($data),
            'std_dev_sample' => self::standardDeviation($data),
            'variance_population' => self::variance($data, false),
            'std_dev_population' => self::standardDeviation($data, false),
        ];
    }
}
