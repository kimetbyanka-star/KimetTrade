<?php

namespace Kimet\Trade\Data\Market;

use Kimet\Trade\Data\Data;

class Point extends Data
{
    protected int $timestamp;
    protected float $open;
    protected float $high;
    protected float $low;
    protected float $close;
    protected float $volume;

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
        $timestamp = MakeTimeStamp($data['key'], "YYYY-MM-DD HH:MI:SS");
        return new self(
            $timestamp,
            (float) $data['open'],
            (float) $data['high'],
            (float) $data['low'],
            (float) $data['close'],
            (float) $data['volume']
        );
    }

    public function getTimestamp()
    {
        return $this->timestamp;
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