<?php

namespace Kimet\Trade\Data\Moex;

use Kimet\Trade\Data\Market\Point;
use Symfony\Component\Serializer\Attribute\Ignore;
use Symfony\Component\Serializer\Attribute\SerializedName;

include_once $_SERVER["DOCUMENT_ROOT"] . "/local/lib/data/market/Point.php";

class Candle extends Point
{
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
        return new self(
            (int) (is_numeric($data["time"]) ? $data["time"] : strtotime($data["time"])),
            (float) is_array($data['open']) ? implode(".", $data['open']) : $data['open'],
            (float) is_array($data['high']) ? implode(".", $data['high']) : $data['open'],
            (float) is_array($data['low']) ? implode(".", $data['low']) : $data['open'],
            (float) is_array($data['close']) ? implode(".", $data['close']) : $data['open'],
            (float) $data['volume']
        );
    }

    #[SerializedName('time')]
    public function getTimestamp()
    {
        return $this->timestamp;
    }

    #[SerializedName('open')]
    public function getOpen()
    {
        return $this->open;
    }

    #[SerializedName('high')]
    public function getHigh()
    {
        return $this->high;
    }

    #[SerializedName('low')]
    public function getLow()
    {
        return $this->low;
    }

    #[SerializedName('close')]
    public function getClose()
    {
        return $this->close;
    }

    #[SerializedName('volume')]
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