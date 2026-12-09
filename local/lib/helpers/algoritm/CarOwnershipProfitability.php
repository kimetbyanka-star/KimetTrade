<?php

namespace Kimet\Trade\Helpers\Algoritm;


/**
 * Класс для расчёта рентабельности владения старой машиной
 * относительно новой того же класса.
 *
 * Формула: R = (NPV_n - NPV_s) / NPV_s * 100%
 *  - R > 0  → старая машина выгоднее
 *  - R < 0  → выгоднее купить новую
 */

final class CarOwnershipProfitability
{
    /**
     * Коэффициенты износа по методике Р-03112194-0376-98 (НАМИ/НИИАТ).
     * [ΔT за год, ΔL за 1000 км]
     */
    public const DEPRECIATION_COEFFS = [
        'european' => ['label' => 'Европейские (VW, BMW, Audi...)', 'dT' => 0.042, 'dL' => 0.0023],
        'american' => ['label' => 'Американские (Ford, Chevrolet...)', 'dT' => 0.045, 'dL' => 0.0024],
        'japanese' => ['label' => 'Японские (Toyota, Honda, Nissan)', 'dT' => 0.044, 'dL' => 0.0025],
        'korean' => ['label' => 'Корейские (Hyundai, Kia)', 'dT' => 0.052, 'dL' => 0.0026],
        'chinese' => ['label' => 'Китайские (Chery, Geely, Haval)', 'dT' => 0.057, 'dL' => 0.0029],
        'russian' => ['label' => 'Отечественные (Lada, ГАЗ, УАЗ)', 'dT' => 0.057, 'dL' => 0.0030],
    ];

    // --- Старая машина ---
    private float $age;
    private float $oldCarResidual;
    private string $oldCarOrigin;
    private bool $autoDepreciationOld;
    private float $depreciationOldManual;
    private bool $autoResidualOld;
    private float $oldCarResidualEndManual;

    // --- Новая машина ---
    private float $newCarPrice;
    private string $newCarOrigin;
    private bool $autoDepreciationNew;
    private float $depreciationNewManual;
    private bool $autoResidualNew;
    private float $newCarResidualEndManual;

    // --- Общие ---
    private float $annualMileage;
    private float $repairsPerYear;
    private float $repairCost;
    private float $hourlyWage;
    private float $repairHours;
    private float $downtimeDays;
    private float $hoursPerWorkday;
    private float $fuelNew;
    private float $fuelOld;
    private float $fuelPrice;
    private float $otherCostsNew;
    private float $otherCostsOld;
    private float $discountRate;
    private int $horizonYears;

    public function __construct(array $params)
    {
        $this->age = (float)($params['age'] ?? 0);
        $this->oldCarResidual = (float)($params['oldCarResidual'] ?? 0);

        $this->oldCarOrigin = (string)($params['oldCarOrigin'] ?? 'japanese');
        $this->autoDepreciationOld = (bool)($params['autoDepreciationOld'] ?? true);
        $this->depreciationOldManual = (float)($params['depreciationOld'] ?? 0);
        $this->autoResidualOld = (bool)($params['autoResidualOld'] ?? true);
        $this->oldCarResidualEndManual = (float)($params['oldCarResidualEnd'] ?? 0);

        $this->newCarPrice = (float)($params['newCarPrice'] ?? 0);
        $this->newCarOrigin = (string)($params['newCarOrigin'] ?? 'japanese');
        $this->autoDepreciationNew = (bool)($params['autoDepreciationNew'] ?? true);
        $this->depreciationNewManual = (float)($params['depreciationNew'] ?? 0);
        $this->autoResidualNew = (bool)($params['autoResidualNew'] ?? true);
        $this->newCarResidualEndManual = (float)($params['newCarResidualEnd'] ?? 0);

        $this->annualMileage = (float)($params['annualMileage'] ?? 0);
        $this->repairsPerYear = (float)($params['repairsPerYear'] ?? 0);
        $this->repairCost = (float)($params['repairCost'] ?? 0);
        $this->hourlyWage = (float)($params['hourlyWage'] ?? 0);
        $this->repairHours = (float)($params['repairHours'] ?? 0);
        $this->downtimeDays = (float)($params['downtimeDays'] ?? 0);
        $this->hoursPerWorkday = (float)($params['hoursPerWorkday'] ?? 8);
        $this->fuelNew = (float)($params['fuelNew'] ?? 0);
        $this->fuelOld = (float)($params['fuelOld'] ?? 0);
        $this->fuelPrice = (float)($params['fuelPrice'] ?? 0);
        $this->otherCostsNew = (float)($params['otherCostsNew'] ?? 0);
        $this->otherCostsOld = (float)($params['otherCostsOld'] ?? 0);
        $this->discountRate = (float)($params['discountRate'] ?? 0.0);
        $this->horizonYears = (int)($params['horizonYears'] ?? 3);

        $this->validate();
    }

    private function validate(): void
    {
        if ($this->horizonYears < 1) {
            throw new \InvalidArgumentException('horizonYears должен быть >= 1');
        }
        if ($this->discountRate < 0) {
            throw new \InvalidArgumentException('discountRate не может быть отрицательным');
        }
        if ($this->hoursPerWorkday <= 0) {
            throw new \InvalidArgumentException('hoursPerWorkday должен быть > 0');
        }
        if (!isset(self::DEPRECIATION_COEFFS[$this->oldCarOrigin])) {
            throw new \InvalidArgumentException("Неизвестная категория старой машины: {$this->oldCarOrigin}");
        }
        if (!isset(self::DEPRECIATION_COEFFS[$this->newCarOrigin])) {
            throw new \InvalidArgumentException("Неизвестная категория новой машины: {$this->newCarOrigin}");
        }
    }

    // =========================================================
    // Амортизация: общий хелпер
    // =========================================================

    /**
     * Прирост коэффициента износа Ω за T лет для машины
     * с заданной категорией и годовым пробегом.
     */
    private function deltaOmega(string $origin, int $years): float
    {
        $coeffs = self::DEPRECIATION_COEFFS[$origin];

        return $coeffs['dT'] * $years
            + $coeffs['dL'] * ($this->annualMileage * $years) / 1000.0;
    }

    // =========================================================
    // Старая машина
    // =========================================================

    /** Остаточная стоимость старой через N лет. */
    public function calcOldCarResidualEnd(): float
    {
        if (!$this->autoResidualOld) {
            return $this->oldCarResidualEndManual;
        }

        return $this->oldCarResidual * exp(-$this->deltaOmega($this->oldCarOrigin, $this->horizonYears));
    }

    /** Годовая амортизация старой. */
    public function calcOldCarDepreciation(): float
    {
        if (!$this->autoDepreciationOld) {
            return $this->depreciationOldManual;
        }

        return $this->oldCarResidual * (1 - exp(-$this->deltaOmega($this->oldCarOrigin, 1)));
    }

    /** Детали для карточки старой машины. */
    public function oldCarDepreciationDetails(): array
    {
        $coeffs = self::DEPRECIATION_COEFFS[$this->oldCarOrigin];
        $delta1 = $this->deltaOmega($this->oldCarOrigin, 1);
        $deltaN = $this->deltaOmega($this->oldCarOrigin, $this->horizonYears);
        $residual = $this->calcOldCarResidualEnd();
        $annual = $this->calcOldCarDepreciation();

        return [
            'origin' => $this->oldCarOrigin,
            'originLabel' => $coeffs['label'],
            'deltaT' => $coeffs['dT'],
            'deltaL' => $coeffs['dL'],
            'omega1' => round($delta1, 4),
            'omegaN' => round($deltaN, 4),
            'currentValue' => round($this->oldCarResidual, 2),
            'residualEnd' => round($residual, 2),
            'residualPercent' => $this->oldCarResidual > 0
                ? round($residual / $this->oldCarResidual * 100, 1)
                : 0.0,
            'annualDep' => round($annual, 2),
            'totalLoss' => round($this->oldCarResidual - $residual, 2),
            'lossPercent' => $this->oldCarResidual > 0
                ? round((1 - $residual / $this->oldCarResidual) * 100, 1)
                : 0.0,
            'autoDep' => $this->autoDepreciationOld,
            'autoRes' => $this->autoResidualOld,
        ];
    }

    // =========================================================
    // Новая машина
    // =========================================================

    public function calcNewCarResidualEnd(): float
    {
        if (!$this->autoResidualNew) {
            return $this->newCarResidualEndManual;
        }

        return $this->newCarPrice * exp(-$this->deltaOmega($this->newCarOrigin, $this->horizonYears));
    }

    public function calcNewCarDepreciation(): float
    {
        if (!$this->autoDepreciationNew) {
            return $this->depreciationNewManual;
        }

        $residualEnd = $this->calcNewCarResidualEnd();

        return ($this->newCarPrice - $residualEnd) / max(1, $this->horizonYears);
    }

    public function newCarDepreciationDetails(): array
    {
        $coeffs = self::DEPRECIATION_COEFFS[$this->newCarOrigin];
        $delta1 = $this->deltaOmega($this->newCarOrigin, 1);
        $deltaN = $this->deltaOmega($this->newCarOrigin, $this->horizonYears);
        $residual = $this->calcNewCarResidualEnd();
        $annual = $this->calcNewCarDepreciation();

        return [
            'origin' => $this->newCarOrigin,
            'originLabel' => $coeffs['label'],
            'deltaT' => $coeffs['dT'],
            'deltaL' => $coeffs['dL'],
            'omega1' => round($delta1, 4),
            'omegaN' => round($deltaN, 4),
            'currentValue' => round($this->newCarPrice, 2),
            'residualEnd' => round($residual, 2),
            'residualPercent' => $this->newCarPrice > 0
                ? round($residual / $this->newCarPrice * 100, 1)
                : 0.0,
            'annualDep' => round($annual, 2),
            'totalLoss' => round($this->newCarPrice - $residual, 2),
            'lossPercent' => $this->newCarPrice > 0
                ? round((1 - $residual / $this->newCarPrice) * 100, 1)
                : 0.0,
            'autoDep' => $this->autoDepreciationNew,
            'autoRes' => $this->autoResidualNew,
        ];
    }

    // =========================================================
    // Основные расчёты
    // =========================================================

    public function annualCostOld(): float
    {
        $repairAndTime = $this->repairsPerYear * (
                $this->repairCost
                + $this->hourlyWage * (
                    $this->repairHours + $this->downtimeDays * $this->hoursPerWorkday
                )
            );
        $fuel = ($this->annualMileage / 100.0) * $this->fuelOld * $this->fuelPrice;

        return $repairAndTime + $fuel + $this->calcOldCarDepreciation() + $this->otherCostsOld;
    }

    public function annualCostNew(): float
    {
        $fuel = ($this->annualMileage / 100.0) * $this->fuelNew * $this->fuelPrice;

        return $fuel + $this->calcNewCarDepreciation() + $this->otherCostsNew;
    }

    public function annualSaving(): float
    {
        return $this->annualCostNew() - $this->annualCostOld();
    }

    public function npvOld(): float
    {
        return $this->npv(
            $this->oldCarResidual,
            $this->annualCostOld(),
            $this->calcOldCarResidualEnd()
        );
    }

    public function npvNew(): float
    {
        return $this->npv(
            $this->newCarPrice,
            $this->annualCostNew(),
            $this->calcNewCarResidualEnd()
        );
    }

    private function npv(float $initialCost, float $annualCost, float $residualValueEnd): float
    {
        $npv = $initialCost;

        for ($k = 1; $k <= $this->horizonYears; $k++) {
            $npv += $annualCost / ((1 + $this->discountRate) ** $k);
        }

        $npv -= $residualValueEnd / ((1 + $this->discountRate) ** $this->horizonYears);

        return $npv;
    }

    public function profitabilityPercent(): float
    {
        $npvOld = $this->npvOld();
        if (abs($npvOld) < 1e-9) {
            throw new \RuntimeException('NPV старой близко к нулю');
        }

        return ($this->npvNew() - $npvOld) / $npvOld * 100.0;
    }

    public function criticalMileage(): array
    {
        $repairAndTime = $this->repairsPerYear * (
                $this->repairCost
                + $this->hourlyWage * (
                    $this->repairHours + $this->downtimeDays * $this->hoursPerWorkday
                )
            );

        $fixedDiff = $repairAndTime
            + $this->calcOldCarDepreciation()
            + $this->otherCostsOld
            - $this->calcNewCarDepreciation()
            - $this->otherCostsNew;

        $fuelSavingPerKm = ($this->fuelOld - $this->fuelNew) * $this->fuelPrice / 100.0;

        if ($fuelSavingPerKm <= 0) {
            return ['value' => null, 'reason' => 'Новая машина не экономит топливо'];
        }

        $critical = $fixedDiff / $fuelSavingPerKm;

        if ($critical < 0) {
            return ['value' => null, 'reason' => 'Новая машина дороже даже без пробега'];
        }

        return ['value' => $critical, 'reason' => ''];
    }

    public function report(): array
    {
        $critical = $this->criticalMileage();

        return [
            'annualCostOld' => round($this->annualCostOld(), 2),
            'annualCostNew' => round($this->annualCostNew(), 2),
            'annualSaving' => round($this->annualSaving(), 2),
            'npvOld' => round($this->npvOld(), 2),
            'npvNew' => round($this->npvNew(), 2),
            'profitabilityPercent' => round($this->profitabilityPercent(), 2),
            'criticalMileage' => $critical['value'] !== null ? round($critical['value'], 2) : null,
            'criticalMileageReason' => $critical['reason'],
            'oldCar' => $this->oldCarDepreciationDetails(),
            'newCar' => $this->newCarDepreciationDetails(),
            'verdict' => $this->verdict(),
        ];
    }

    private function verdict(): string
    {
        $r = $this->profitabilityPercent();
        if ($r > 15) return 'Старая существенно выгоднее';
        if ($r > 0) return 'Старая немного выгоднее';
        if ($r > -15) return 'Новая немного выгоднее';

        return 'Новая существенно выгоднее';
    }

    public function npvSeries(): array
    {
        $years = $old = $new = [];
        $npvOld = $this->oldCarResidual;
        $npvNew = $this->newCarPrice;
        $annualOld = $this->annualCostOld();
        $annualNew = $this->annualCostNew();

        for ($k = 1; $k <= $this->horizonYears; $k++) {
            $disc = (1 + $this->discountRate) ** $k;
            $npvOld += $annualOld / $disc;
            $npvNew += $annualNew / $disc;

            $oldEnd = ($k === $this->horizonYears) ? $this->calcOldCarResidualEnd() / $disc : 0.0;
            $newEnd = ($k === $this->horizonYears) ? $this->calcNewCarResidualEnd() / $disc : 0.0;

            $years[] = $k;
            $old[] = round($npvOld - $oldEnd, 2);
            $new[] = round($npvNew - $newEnd, 2);
        }

        return ['years' => $years, 'old' => $old, 'new' => $new];
    }

    public function costBreakdown(): array
    {
        $repairAndTime = $this->repairsPerYear * (
                $this->repairCost
                + $this->hourlyWage * (
                    $this->repairHours + $this->downtimeDays * $this->hoursPerWorkday
                )
            );

        return [
            'labels' => ['Ремонты', 'Топливо', 'Амортизация', 'Прочее'],
            'old' => [
                round($repairAndTime, 2),
                round(($this->annualMileage / 100) * $this->fuelOld * $this->fuelPrice, 2),
                round($this->calcOldCarDepreciation(), 2),
                round($this->otherCostsOld, 2),
            ],
            'new' => [
                0.0,
                round(($this->annualMileage / 100) * $this->fuelNew * $this->fuelPrice, 2),
                round($this->calcNewCarDepreciation(), 2),
                round($this->otherCostsNew, 2),
            ],
        ];
    }

    public function mileageSensitivity(int $steps = 20): array
    {
        $maxMileage = max($this->annualMileage * 3, 30000);
        $step = $maxMileage / $steps;
        $mileage = $r = [];
        $original = $this->annualMileage;

        for ($i = 0; $i <= $steps; $i++) {
            $m = $step * $i;
            $this->annualMileage = $m;

            $npvOld = $this->npvOld();
            if (abs($npvOld) < 1e-9) continue;
            $npvNew = $this->npvNew();

            $mileage[] = round($m, 0);
            $r[] = round(($npvNew - $npvOld) / $npvOld * 100, 2);
        }

        $this->annualMileage = $original;

        return ['mileage' => $mileage, 'r' => $r];
    }
}