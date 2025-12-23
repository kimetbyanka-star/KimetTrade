<?php

namespace Kimet\Trade\Data\Market;

use Kimet\Trade\Data\Data;

class Point extends Data
{
    protected float $open;
    protected float $high;
    protected float $low;
    protected float $close;
    protected float $volume;

    public function __construct(
        float $open,
        float $high,
        float $low,
        float $close,
        float $volume
    ) {
        $this->open = $open;
        $this->high = $high;
        $this->low = $low;
        $this->close = $close;
        $this->volume = $volume;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            (float) $data['open'],
            (float) $data['high'],
            (float) $data['low'],
            (float) $data['close'],
            (float) $data['volume']
        );
    }

    public function getOpen()
    {
        return $this->open;
    }

    public function getHigh()
    {
        return $this->high;
    }

    public function getLow()
    {
        return $this->low;
    }

    public function getClose()
    {
        return $this->close;
    }

    public function getVolume()
    {
        return $this->volume;
    }
}