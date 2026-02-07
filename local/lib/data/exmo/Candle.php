<?php

namespace Kimet\Trade\Data\Exmo;

use Kimet\Trade\Data\Market\Point;
use Symfony\Component\Serializer\Attribute\Ignore;
use Symfony\Component\Serializer\Attribute\SerializedName;

include_once $_SERVER["DOCUMENT_ROOT"] . "/local/lib/data/market/Point.php";

class Candle extends Point
{
    protected int $timestamp;
    protected float $open;
    protected float $high;
    protected float $low;
    protected float $close;
    protected float $volume;

    protected int $extremum = 0;

    public function __construct(
        int $timestamp,
        float $open,
        float $high,
        float $low,
        float $close,
        float $volume
    ) {
        $this->timestamp = $timestamp;
        $this->open = $open;
        $this->high = $high;
        $this->low = $low;
        $this->close = $close;
        $this->volume = $volume;
    }

    public static function fromArray(array $data): self
    {
        if(strlen($data['t']) >= 11) $data['t'] = substr($data['t'], 0, 10);
        return new self(
            (int) $data['t'],
            (float) $data['o'],
            (float) $data['h'],
            (float) $data['l'],
            (float) $data['c'],
            (float) $data['v']
        );
    }

    #[SerializedName('t')]
    public function getTimestamp()
    {
        return $this->timestamp;
    }

    #[SerializedName('o')]
    public function getOpen()
    {
        return $this->open;
    }

    #[SerializedName('h')]
    public function getHigh()
    {
        return $this->high;
    }

    #[SerializedName('l')]
    public function getLow()
    {
        return $this->low;
    }

    #[SerializedName('c')]
    public function getClose()
    {
        return $this->close;
    }

    #[SerializedName('v')]
    public function getVolume()
    {
        return $this->volume;
    }

    #[Ignore]
    public function getExtremum(): int
    {
        return $this->extremum;
    }

    public function setExtremum(int $extremum): void
    {
        $this->extremum = $extremum;
    }

    #[Ignore]
    public function isMaximum(): bool
    {
        return $this->extremum === 1;
    }

    #[Ignore]
    public function isMinimum(): bool
    {
        return $this->extremum === -1;
    }

    #[Ignore]
    public function getValue(): float
    {
        return $this->getClose();
    }
}