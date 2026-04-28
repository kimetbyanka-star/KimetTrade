<?php

namespace Kimet\Trade\Helpers\Algoritm;

class LoanCalculator {
    private $loanSum;
    private $monthlyPayment;

    public function __construct($loanSum, $monthlyPayment) {
        $this->loanSum = (float)$loanSum;
        $this->monthlyPayment = (float)$monthlyPayment;
    }

    /**
     * Вычисление ставки при известном сроке
     */
    public function calculateRate($months, $precision = 0.000001) {
        if ($this->monthlyPayment <= 0 || $this->loanSum <= 0) {
            throw new InvalidArgumentException("Сумма и платеж должны быть положительными");
        }

        $rate = 0.01; // Начальное предположение 1% в месяц

        for ($i = 0; $i < 1000; $i++) {
            $factor = pow(1 + $rate, $months);
            $f = $this->loanSum * $rate * $factor / ($factor - 1) - $this->monthlyPayment;

            if (abs($f) < $precision) {
                return [
                    'monthly_rate' => $rate,
                    'annual_rate' => $rate * 12 * 100,
                    'iterations' => $i + 1
                ];
            }

            // Производная
            $derivative = ($this->loanSum * $factor *
                    (($factor - 1) - $months * $rate)) /
                pow($factor - 1, 2);

            $rate -= $f / $derivative;

            if ($rate < 0) $rate = 0.0001; // Не даем ставке уйти в минус
        }

        throw new RuntimeException("Не удалось найти решение");
    }

    /**
     * Вычисление срока при известной ставке
     */
    public function calculateTerm($annualRate) {
        $monthlyRate = $annualRate / 100 / 12;

        if ($this->monthlyPayment <= $this->loanSum * $monthlyRate) {
            throw new RuntimeException("Платеж слишком мал для данной ставки");
        }

        $months = log($this->monthlyPayment /
                ($this->monthlyPayment - $monthlyRate * $this->loanSum)) /
            log(1 + $monthlyRate);

        return [
            'exact_months' => $months,
            'rounded_months' => ceil($months),
            'years' => floor($months / 12),
            'remaining_months' => ceil($months) % 12
        ];
    }

    /**
     * Построение графика платежей
     */
    public function paymentSchedule($annualRate, $months) {
        $monthlyRate = $annualRate / 100 / 12;
        $balance = $this->loanSum;
        $schedule = [];
        $totalInterest = 0;

        for ($month = 1; $month <= $months; $month++) {
            $interest = $balance * $monthlyRate;
            $principal = $this->monthlyPayment - $interest;

            if ($principal > $balance) {
                $principal = $balance;
                $this->monthlyPayment = $principal + $interest;
            }

            $balance -= $principal;
            $totalInterest += $interest;

            $schedule[] = [
                'month' => $month,
                'payment' => round($this->monthlyPayment, 2),
                'principal' => round($principal, 2),
                'interest' => round($interest, 2),
                'balance' => round(max($balance, 0), 2)
            ];

            if ($balance <= 0) break;
        }

        return [
            'schedule' => $schedule,
            'total_interest' => round($totalInterest, 2),
            'total_payment' => round($this->monthlyPayment * count($schedule), 2)
        ];
    }

    static public function calculateAnnuityPayment($loanAmount, $annualRate, $months): float {

        // Месячная процентная ставка
        $monthlyRate = $annualRate / 12 / 100;

        // Расчет аннуитетного платежа
        if ($monthlyRate == 0) {
            return $loanAmount / $months;
        }

        $annuityCoefficient = $monthlyRate * pow(1 + $monthlyRate, $months) / (pow(1 + $monthlyRate, $months) - 1);
        $monthlyPayment = $loanAmount * $annuityCoefficient;

        return round($monthlyPayment, 2);
    }
}
