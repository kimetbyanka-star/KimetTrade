<?php

namespace Kimet\Trade\Helpers\Algoritm;

include_once __DIR__ . '/FourierApproximation.php';

class AdvancedFourierApproximation extends \Kimet\Trade\Helpers\Algoritm\FourierApproximation
{
    /**
     * Аппроксимация с автоматическим подбором гармоник
     * на основе порога энергии
     */
    public function approximateWithEnergyThreshold(float $threshold = 0.95): array
    {
        $dft = $this->dft();
        $magnitude = $dft['magnitude'];
        $n = $this->n;

        // Вычисляем общую энергию
        $totalEnergy = 0;
        for ($i = 0; $i < $n; $i++) {
            $totalEnergy += $magnitude[$i] * $magnitude[$i];
        }

        // Сортируем гармоники по убыванию энергии
        $sortedIndices = range(0, $n - 1);
        usort($sortedIndices, function($a, $b) use ($magnitude) {
            return $magnitude[$b] * $magnitude[$b] <=> $magnitude[$a] * $magnitude[$a];
        });

        // Набираем гармоники до достижения порога энергии
        $currentEnergy = 0;
        $selectedHarmonics = [];

        foreach ($sortedIndices as $index) {
            $energy = $magnitude[$index] * $magnitude[$index];
            $currentEnergy += $energy;
            $selectedHarmonics[] = $index;

            if ($currentEnergy / $totalEnergy >= $threshold) {
                break;
            }
        }

        // Строим аппроксимацию с выбранными гармониками
        $approximation = array_fill(0, $n, 0);

        // Постоянная составляющая
        $a0 = $dft['real'][0];
        for ($t = 0; $t < $n; $t++) {
            $approximation[$t] = $a0;
        }

        // Добавляем выбранные гармоники
        foreach ($selectedHarmonics as $k) {
            if ($k == 0) continue; // Уже учли

            $amplitude = 2 * $magnitude[$k];
            $phase = $dft['phase'][$k];

            for ($t = 0; $t < $n; $t++) {
                $angle = 2 * M_PI * $k * $t / $n + $phase;
                $approximation[$t] += $amplitude * cos($angle);
            }
        }

        return [
            'approximation' => $approximation,
            'harmonics_used' => count($selectedHarmonics) - 1, // минус нулевая
            'energy_ratio' => $currentEnergy / $totalEnergy,
            'selected_harmonics' => $selectedHarmonics,
            'mse' => $this->calculateMSE($approximation)
        ];
    }

    /**
     * Сглаживание сигнала методом Фурье
     */
    public function smooth(int $cutoffFrequency): array
    {
        $dft = $this->dft();
        $n = $this->n;

        // Обнуляем высокочастотные компоненты
        $smoothedReal = $dft['real'];
        $smoothedImag = $dft['imag'];

        for ($k = $cutoffFrequency + 1; $k < $n - $cutoffFrequency; $k++) {
            $smoothedReal[$k] = 0;
            $smoothedImag[$k] = 0;
        }

        // Обратное преобразование
        $smoothed = $this->idft($smoothedReal, $smoothedImag);

        return $smoothed;
    }

    /**
     * Декомпозиция сигнала на частотные полосы
     */
    public function frequencyBands(array $bands = [
        'low' => [0, 2],
        'mid' => [3, 8],
        'high' => [9, null]
    ]): array
    {
        $dft = $this->dft();
        $n = $this->n;
        $result = [];

        foreach ($bands as $name => $range) {
            $start = $range[0];
            $end = $range[1] ?? ($n / 2);

            $bandReal = array_fill(0, $n, 0);
            $bandImag = array_fill(0, $n, 0);

            for ($k = $start; $k <= $end && $k < $n; $k++) {
                $bandReal[$k] = $dft['real'][$k];
                $bandImag[$k] = $dft['imag'][$k];
            }

            // Симметрия для обратного преобразования
            for ($k = $n - $end; $k <= $n - $start && $k < $n; $k++) {
                $bandReal[$k] = $dft['real'][$k];
                $bandImag[$k] = $dft['imag'][$k];
            }

            $result[$name] = [
                'signal' => $this->idft($bandReal, $bandImag),
                'energy' => $this->calculateBandEnergy($bandReal, $bandImag),
                'frequencies' => range($start, min($end, $n - 1))
            ];
        }

        return $result;
    }

    private function calculateBandEnergy(array $real, array $imag): float
    {
        $energy = 0;
        $n = count($real);

        for ($i = 0; $i < $n; $i++) {
            $energy += $real[$i] * $real[$i] + $imag[$i] * $imag[$i];
        }

        return $energy;
    }

    /**
     * Прогнозирование с помощью экстраполяции Фурье
     */
    public function forecast(int $steps = 10, int $harmonics = 10): array
    {
        $result = $this->approximate($harmonics);
        $approximation = $result['approximation'];
        $n = $this->n;

        $dft = $this->dft();
        $forecast = [];

        for ($t = $n; $t < $n + $steps; $t++) {
            $value = $dft['real'][0]; // постоянная составляющая

            for ($k = 1; $k <= $harmonics && $k < $n; $k++) {
                $amplitude = 2 * $dft['magnitude'][$k];
                $phase = $dft['phase'][$k];
                $angle = 2 * M_PI * $k * $t / $n + $phase;
                $value += $amplitude * cos($angle);
            }

            $forecast[] = $value;
        }

        return $forecast;
    }
}
