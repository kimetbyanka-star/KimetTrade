<?php

namespace Kimet\Trade\Helpers\Algoritm;


class Bond
{
    private float $nominalPrice;
    private float $marketPricePercent;
    private array $coupons; // [['date' => '2024-01-01', 'amount' => 50], ...]
    private \DateTime $issueDate;
    private \DateTime $maturityDate;
    private int $periodsPerYear;

    private float $currentPrice;
    private float $ytm;
    private float $macaulayDuration;
    private float $modifiedDuration;
    private float $accruedInterest;

    // НОВЫЕ СВОЙСТВА
    private float $couponRate;        // Купонная доходность (годовая)
    private float $currentYield;      // Текущая доходность
    private float $annualCouponIncome; // Годовой купонный доход

    /**
     * @param float $nominalPrice Номинальная цена (например, 1000)
     * @param float $marketPricePercent Рыночная цена в процентах от номинала (например, 96.5)
     * @param array $coupons Массив купонов: [['date' => '2024-01-01', 'amount' => 50], ...]
     * @param string $issueDate Дата размещения (Y-m-d)
     * @param string $maturityDate Дата погашения (Y-m-d)
     * @param int $periodsPerYear Количество выплат в год (по умолчанию 2)
     */
    public function __construct(
        float  $nominalPrice,
        float  $marketPricePercent,
        array  $coupons,
        string $issueDate,
        string $maturityDate,
        int    $periodsPerYear = 2,
        float $accruedInterest  = -1
    )
    {
        $this->nominalPrice = $nominalPrice;
        $this->marketPricePercent = $marketPricePercent;
        $this->coupons = $coupons;
        $this->issueDate = new \DateTime($issueDate);
        $this->maturityDate = new \DateTime($maturityDate);
        $this->periodsPerYear = $periodsPerYear;
        $this->accruedInterest = $accruedInterest;

        // Сортируем купоны по дате
        usort($this->coupons, function ($a, $b) {
            return strtotime($a['date']) - strtotime($b['date']);
        });

        $this->calculateAll();
    }

    /**
     * Основной метод расчета всех параметров
     */
    private function calculateAll(): void
    {
        // 1. Текущая цена в денежном выражении
        $this->currentPrice = $this->nominalPrice * ($this->marketPricePercent / 100);

        // 2. Купонная доходность (от номинала)
        $this->calculateCouponRate();

        // 3. Текущая доходность (от рыночной цены)
        $this->calculateCurrentYield();

        // 4. НКД (накопленный купонный доход) на сегодня
        if($this->accruedInterest == -1) $this->accruedInterest = $this->calculateAccruedInterest();

        // 5. YTM (доходность к погашению)
        $this->ytm = $this->calculateYTM();

        // 6. Дюрации
        if ($this->ytm !== null) {
            $durationData = $this->calculateDuration($this->ytm);
            $this->macaulayDuration = $durationData['macaulay'];
            $this->modifiedDuration = $durationData['modified'];
        } else {
            $this->macaulayDuration = 0.0;
            $this->modifiedDuration = 0.0;
        }
    }

    /**
     * Расчет купонной доходности (Coupon Rate)
     * Годовая ставка = (сумма всех купонов за год / номинал) * 100%
     */
    private function calculateCouponRate(): void
    {
        if (empty($this->coupons)) {
            $this->couponRate = 0.0;
            $this->annualCouponIncome = 0.0;
            return;
        }

        // Берем купоны за один год (первые $periodsPerYear купонов)
        $couponsPerYear = [];
        $today = new \DateTime();
        foreach ($this->coupons as $coupon) {

            $couponDate = new \DateTime($coupon['date']);
            if($couponDate > $today) $couponsPerYear[] = $coupon;
            if($this->periodsPerYear == count($couponsPerYear)) break;
        }
        $annualCouponSum = array_sum(array_column($couponsPerYear, 'amount'));

        // Если купонов меньше, чем периодов в году, экстраполируем
        if (count($couponsPerYear) < $this->periodsPerYear) {
            $avgCoupon = array_sum(array_column($this->coupons, 'amount')) / count($this->coupons);
            $annualCouponSum = $avgCoupon * $this->periodsPerYear;
        }

        $this->annualCouponIncome = $annualCouponSum;
        $this->couponRate = ($annualCouponSum / $this->nominalPrice);
    }

    /**
     * Расчет текущей доходности (Current Yield)
     * Текущая доходность = годовой купонный доход / текущая цена
     */
    private function calculateCurrentYield(): void
    {
        if ($this->currentPrice == 0) {
            $this->currentYield = 0.0;
            return;
        }

        $this->currentYield = $this->annualCouponIncome / $this->currentPrice;
    }

    /**
     * Расчет НКД (накопленного купонного дохода)
     */
    private function calculateAccruedInterest(): float
    {
        $today = new \DateTime();
        $today->setTime(0, 0, 0);

        // Если сегодня позже даты погашения
        if ($today > $this->maturityDate) {
            return 0.0;
        }

        // Если сегодня раньше даты размещения
        if ($today < $this->issueDate) {
            return 0.0;
        }

        // Находим последний прошедший купон и следующий
        $lastCoupon = null;
        $nextCoupon = null;

        foreach ($this->coupons as $coupon) {
            $couponDate = new \DateTime($coupon['date']);
            $couponDate->setTime(0, 0, 0);

            if ($couponDate <= $today) {
                $lastCoupon = $coupon;
            } else {
                $nextCoupon = $coupon;
                break;
            }
        }

        // Если нет ни одного купона или последний купон — сегодня
        if (!$lastCoupon || !$nextCoupon) {
            return 0.0;
        }

        $lastDate = new \DateTime($lastCoupon['date']);
        $lastDate->setTime(0, 0, 0);

        $nextDate = new \DateTime($nextCoupon['date']);
        $nextDate->setTime(0, 0, 0);

        // Количество дней между купонами и прошедших дней
        $totalDays = $lastDate->diff($nextDate)->days;
        $passedDays = $lastDate->diff($today)->days;

        if ($totalDays == 0) {
            return 0.0;
        }

        // НКД = сумма купона * (прошедшие дни / общее количество дней)
        return $lastCoupon['amount'] * ($passedDays / $totalDays);
    }

    /**
     * Расчет YTM методом бисекции
     */
    private function calculateYTM(): ?float
    {
        // Если нет купонов — это бескупонная облигация
        if (empty($this->coupons)) {
            $yearsToMaturity = $this->getYearsToMaturity();
            if ($yearsToMaturity <= 0 || $this->currentPrice <= 0) return 0;
            // Простая формула для бескупонной облигации
            return pow($this->nominalPrice / $this->currentPrice, 1 / $yearsToMaturity) - 1;
        }

        // Функция расчета цены при заданной доходности за период
        $priceFunction = function ($yieldPerPeriod) {
            $pvSum = 0.0;
            $totalPeriods = count($this->coupons);

            foreach ($this->coupons as $index => $coupon) {
                $period = $index + 1;
                $cashFlow = $coupon['amount'];

                // В последний период добавляем номинал
                if ($period === $totalPeriods) {
                    $cashFlow += $this->nominalPrice;
                }

                $pvSum += $cashFlow / pow((1 + $yieldPerPeriod), $period);
            }

            return $pvSum;
        };

        // Бисекция
        $low = 0.0001;
        $high = 0.5;

        $fLow = $priceFunction($low) - $this->currentPrice;
        $fHigh = $priceFunction($high) - $this->currentPrice;

        // Если корня нет в интервале — расширяем
        if ($fLow * $fHigh > 0) {
            $high = 1.0;
            $fHigh = $priceFunction($high) - $this->currentPrice;
            if ($fLow * $fHigh > 0) {
                return 0;
            }
        }

        $tolerance = 0.00001;
        $maxIterations = 100;

        for ($i = 0; $i < $maxIterations; $i++) {
            $mid = ($low + $high) / 2;
            $fMid = $priceFunction($mid) - $this->currentPrice;

            if (abs($fMid) < $tolerance) {
                return $mid * $this->periodsPerYear;
            }

            if ($fMid * $fLow < 0) {
                $high = $mid;
                $fHigh = $fMid;
            } else {
                $low = $mid;
                $fLow = $fMid;
            }
        }

        $mid = ($low + $high) / 2;
        return $mid * $this->periodsPerYear;
    }

    /**
     * Расчет дюрации
     */
    private function calculateDuration(float $ytm): array
    {
        if($this->periodsPerYear <= 0) {
            return ['macaulay' => 0.0, 'modified' => 0.0];
        }
        $yieldPerPeriod = $ytm / $this->periodsPerYear;
        $weightedSum = 0.0;
        $pvSum = 0.0;
        $totalPeriods = count($this->coupons);

        foreach ($this->coupons as $index => $coupon) {
            $period = $index + 1;
            $cashFlow = $coupon['amount'];

            if ($period === $totalPeriods) {
                $cashFlow += $this->nominalPrice;
            }

            $pv = $cashFlow / pow((1 + $yieldPerPeriod), $period);
            $timeInYears = $period / $this->periodsPerYear;

            $weightedSum += $timeInYears * $pv;
            $pvSum += $pv;
        }

        $price = ($pvSum > 0) ? $pvSum : $this->currentPrice;
        $macaulayDuration = ($price > 0) ? $weightedSum / $price : 0.0;
        $modifiedDuration = $macaulayDuration / (1 + $yieldPerPeriod);

        return [
            'macaulay' => $macaulayDuration,
            'modified' => $modifiedDuration
        ];
    }

    /**
     * Получить количество лет до погашения
     */
    private function getYearsToMaturity(): float
    {
        $today = new \DateTime();
        $diff = $today->diff($this->maturityDate);
        return $diff->days / 365.25;
    }

    // =============================================
    // ГЕТТЕРЫ
    // =============================================

    public function getNominalPrice(): float
    {
        return $this->nominalPrice;
    }

    public function getMarketPricePercent(): float
    {
        return $this->marketPricePercent;
    }

    public function getCurrentPrice(): float
    {
        return $this->currentPrice;
    }

    public function getCoupons(): array
    {
        return $this->coupons;
    }

    public function getIssueDate(): \DateTime
    {
        return $this->issueDate;
    }

    public function getMaturityDate(): \DateTime
    {
        return $this->maturityDate;
    }

    public function getYtm(): ?float
    {
        return $this->ytm;
    }

    public function getYtmPercent(): ?float
    {
        return $this->ytm !== null ? $this->ytm * 100 : null;
    }

    public function getMacaulayDuration(): float
    {
        return $this->macaulayDuration;
    }

    public function getModifiedDuration(): float
    {
        return $this->modifiedDuration;
    }

    public function getAccruedInterest(): float
    {
        return $this->accruedInterest;
    }

    // НОВЫЕ ГЕТТЕРЫ ДЛЯ ДОХОДНОСТЕЙ

    /**
     * Получить купонную доходность (Coupon Rate) в десятичных долях
     */
    public function getCouponRate(): float
    {
        return $this->couponRate;
    }

    /**
     * Получить купонную доходность в процентах
     */
    public function getCouponRatePercent(): float
    {
        return $this->couponRate * 100;
    }

    /**
     * Получить текущую доходность (Current Yield) в десятичных долях
     */
    public function getCurrentYield(): float
    {
        return $this->currentYield;
    }

    /**
     * Получить текущую доходность в процентах
     */
    public function getCurrentYieldPercent(): float
    {
        return $this->currentYield * 100;
    }

    /**
     * Получить годовой купонный доход
     */
    public function getAnnualCouponIncome(): float
    {
        return $this->annualCouponIncome;
    }

    /**
     * Получить "грязную" цену (чистая цена + НКД)
     */
    public function getDirtyPrice(): float
    {
        return $this->currentPrice + $this->accruedInterest;
    }

    /**
     * Получить полную информацию об облигации
     */
    public function getInfo(): array
    {
        return [
            'nominal_price' => $this->nominalPrice,
            'market_price_percent' => $this->marketPricePercent,
            'current_price' => round($this->currentPrice, 4),
            'dirty_price' => round($this->getDirtyPrice(), 4),
            'accrued_interest' => round($this->accruedInterest, 4),
            'issue_date' => $this->issueDate->format('Y-m-d'),
            'maturity_date' => $this->maturityDate->format('Y-m-d'),
            'coupons_count' => count($this->coupons),
            'periods_per_year' => $this->periodsPerYear,

            // ДОХОДНОСТИ
            'annual_coupon_income' => round($this->annualCouponIncome, 4),
            'coupon_rate' => round($this->couponRate * 100, 4),
            'current_yield' => round($this->currentYield * 100, 4),
            'ytm' => $this->ytm !== null ? round($this->ytm * 100, 4) : '',

            // ДЮРАЦИИ
            'macaulay_duration' => round($this->macaulayDuration, 4),
            'modified_duration' => round($this->modifiedDuration, 4),
        ];
    }

    /**
     * Получить сравнительную таблицу доходностей
     */
    public function getYieldComparison(): array
    {
        return [
            'coupon_rate' => [
                'value' => round($this->couponRate * 100, 4),
                'label' => 'Купонная доходность (от номинала)'
            ],
            'current_yield' => [
                'value' => round($this->currentYield * 100, 4),
                'label' => 'Текущая доходность (от рыночной цены)'
            ],
            'ytm' => [
                'value' => $this->ytm !== null ? round($this->ytm * 100, 4) : null,
                'label' => 'Доходность к погашению (YTM)'
            ]
        ];
    }

    public function getHoldingPeriodReturn(string $purchaseDate, string $saleDate): float
    {
        $purchase = new \DateTime($purchaseDate);
        $sale = new \DateTime($saleDate);

        // Собираем купоны, полученные за период
        $couponsReceived = 0;
        foreach ($this->coupons as $coupon) {
            $couponDate = new \DateTime($coupon['date']);
            if ($couponDate > $purchase && $couponDate <= $sale) {
                $couponsReceived += $coupon['amount'];
            }
        }

        // Цена покупки и продажи (упрощенно, без учета НКД)
        $purchasePrice = $this->nominalPrice * ($this->marketPricePercent / 100);
        $salePrice = $purchasePrice; // Для упрощения

        return ($couponsReceived + ($salePrice - $purchasePrice)) / $purchasePrice;
    }
}