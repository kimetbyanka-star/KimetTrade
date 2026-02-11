<?php

namespace Kimet\Trade\Helpers\Algoritm;

class FourierApproximation
{
    private array $data;
    protected int $n;
    private int $maxHarmonics;

    public function __construct(array $data, int $maxHarmonics = null)
    {
        $this->data = $data;
        $this->n = count($data);
        $this->maxHarmonics = $maxHarmonics ?? (int)($this->n / 2);
    }

    /**
     * Дискретное преобразование Фурье (DFT)
     */
    public function dft(): array
    {
        $real = [];
        $imag = [];
        $magnitude = [];
        $phase = [];

        $n = $this->n;

        for ($k = 0; $k < $n; $k++) {
            $sumReal = 0;
            $sumImag = 0;

            for ($t = 0; $t < $n; $t++) {
                $angle = 2 * M_PI * $k * $t / $n;
                $sumReal += $this->data[$t] * cos($angle);
                $sumImag -= $this->data[$t] * sin($angle);
            }

            $real[$k] = $sumReal / $n;
            $imag[$k] = $sumImag / $n;
            $magnitude[$k] = sqrt($real[$k] * $real[$k] + $imag[$k] * $imag[$k]);
            $phase[$k] = atan2($imag[$k], $real[$k]);
        }

        return [
            'real' => $real,
            'imag' => $imag,
            'magnitude' => $magnitude,
            'phase' => $phase,
            'frequency' => range(0, $n - 1)
        ];
    }

    /**
     * Быстрое преобразование Фурье (FFT) - рекурсивная реализация
     */
    public function fft(): array
    {
        $n = $this->n;

        // Проверяем, что длина массива - степень двойки
        if (($n & ($n - 1)) != 0) {
            throw new InvalidArgumentException("Длина массива должна быть степенью двойки для FFT");
        }

        return $this->fftRecursive($this->data);
    }

    private function fftRecursive(array $data): array
    {
        $n = count($data);

        if ($n == 1) {
            return [[$data[0], 0]];
        }

        // Разделяем на четные и нечетные
        $even = $odd = [];
        for ($i = 0; $i < $n; $i += 2) {
            $even[] = $data[$i];
            $odd[] = $data[$i + 1];
        }

        $evenFFT = $this->fftRecursive($even);
        $oddFFT = $this->fftRecursive($odd);

        $result = array_fill(0, $n, [0, 0]);

        for ($k = 0; $k < $n / 2; $k++) {
            $angle = -2 * M_PI * $k / $n;
            $cos = cos($angle);
            $sin = sin($angle);

            // Twiddle factor
            $oddReal = $oddFFT[$k][0] * $cos - $oddFFT[$k][1] * $sin;
            $oddImag = $oddFFT[$k][0] * $sin + $oddFFT[$k][1] * $cos;

            // Собираем результат
            $result[$k][0] = $evenFFT[$k][0] + $oddReal;
            $result[$k][1] = $evenFFT[$k][1] + $oddImag;

            $result[$k + $n / 2][0] = $evenFFT[$k][0] - $oddReal;
            $result[$k + $n / 2][1] = $evenFFT[$k][1] - $oddImag;
        }

        return $result;
    }

    /**
     * Обратное преобразование Фурье
     */
    public function idft(array $real, array $imag): array
    {
        $n = count($real);
        $result = [];

        for ($t = 0; $t < $n; $t++) {
            $sum = 0;

            for ($k = 0; $k < $n; $k++) {
                $angle = 2 * M_PI * $k * $t / $n;
                $sum += $real[$k] * cos($angle) - $imag[$k] * sin($angle);
            }

            $result[] = $sum;
        }

        return $result;
    }

    /**
     * Аппроксимация рядом Фурье с заданным количеством гармоник
     */
    public function approximate(int $harmonics = null): array
    {
        $harmonics = $harmonics ?? $this->maxHarmonics;
        $dft = $this->dft();
        $n = $this->n;

        $approximation = array_fill(0, $n, 0);

        // Нулевая гармоника (постоянная составляющая)
        $a0 = $dft['real'][0];
        for ($t = 0; $t < $n; $t++) {
            $approximation[$t] = $a0;
        }

        // Добавляем гармоники
        for ($k = 1; $k <= $harmonics && $k < $n; $k++) {
            $amplitude = 2 * $dft['magnitude'][$k];
            $phase = $dft['phase'][$k];
            $frequency = $k;

            for ($t = 0; $t < $n; $t++) {
                $angle = 2 * M_PI * $frequency * $t / $n + $phase;
                $approximation[$t] += $amplitude * cos($angle);
            }
        }

        return [
            'approximation' => $approximation,
            'harmonics_used' => min($harmonics, $n - 1),
            'dft' => $dft,
            'mse' => $this->calculateMSE($approximation)
        ];
    }

    /**
     * Рассчитать среднеквадратичную ошибку
     */
    protected function calculateMSE(array $approximation): float
    {
        $sum = 0;
        $n = $this->n;

        for ($i = 0; $i < $n; $i++) {
            $diff = $this->data[$i] - $approximation[$i];
            $sum += $diff * $diff;
        }

        return $sum / $n;
    }

    /**
     * Анализ гармоник - возвращает наиболее значимые частоты
     */
    public function analyzeHarmonics(int $topN = 10): array
    {
        $dft = $this->dft();
        $magnitude = $dft['magnitude'];

        // Игнорируем нулевую частоту (постоянная составляющая)
        $magnitude[0] = 0;

        // Сортируем по амплитуде
        arsort($magnitude);

        $result = [];
        $count = 0;

        foreach ($magnitude as $frequency => $amp) {
            if ($count >= $topN) break;

            $result[] = [
                'frequency' => $frequency,
                'amplitude' => $amp,
                'phase' => $dft['phase'][$frequency],
                'real' => $dft['real'][$frequency],
                'imag' => $dft['imag'][$frequency]
            ];
            $count++;
        }

        return $result;
    }

    /**
     * Визуализация спектра
     */
    public function getSpectrum(): array
    {
        $dft = $this->dft();
        $spectrum = [];

        for ($i = 0; $i < $this->n / 2; $i++) {
            $spectrum[] = [
                'frequency' => $i,
                'magnitude' => $dft['magnitude'][$i],
                'power' => $dft['magnitude'][$i] * $dft['magnitude'][$i]
            ];
        }

        return $spectrum;
    }
}
