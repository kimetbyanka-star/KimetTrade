<?php

namespace Kimet\Trade\Data\Exmo;

use Kimet\Trade\Data\Data;

class Pair extends Data
{
    public string $pair;
    public float $minQuantity;
    public float $maxQuantity;
    public float $minPrice;
    public float $maxPrice;
    public float $maxAmount;
    public float $minAmount;
    public int $pricePrecision;
    public float $commissionTakerPercent;
    public float $commissionMakerPercent;

    public function __construct(
        string $pair,
        float $minQuantity,
        float $maxQuantity,
        float $minPrice,
        float $maxPrice,
        float $maxAmount,
        float $minAmount,
        int $pricePrecision,
        float $commissionTakerPercent,
        float $commissionMakerPercent
    ) {
        $this->pair = $pair;
        $this->minQuantity = $minQuantity;
        $this->maxQuantity = $maxQuantity;
        $this->minPrice = $minPrice;
        $this->maxPrice = $maxPrice;
        $this->maxAmount = $maxAmount;
        $this->minAmount = $minAmount;
        $this->pricePrecision = $pricePrecision;
        $this->commissionTakerPercent = $commissionTakerPercent;
        $this->commissionMakerPercent = $commissionMakerPercent;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['key'],
            (float) $data['min_quantity'],
            (float) $data['max_quantity'],
            (float) $data['min_price'],
            (float) $data['max_price'],
            (float) $data['max_amount'],
            (float) $data['min_amount'],
            (int) $data['price_precision'],
            (float) $data['commission_taker_percent'],
            (float) $data['commission_maker_percent']
        );
    }

    public function getCode(): string
    {
        return $this->pair;
    }

}