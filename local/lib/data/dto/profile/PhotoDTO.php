<?php

namespace Kimet\Trade\Data\DTO\Profile;

use Kimet\Trade\Data\Data;

class PhotoDTO extends Data
{
    protected string $src;
    protected int $width;
    protected int $height;
    protected int $size;

    public function __construct(string $src, int $width, int $height, int $size)
    {
        $this->src = $src;
        $this->width = $width;
        $this->height = $height;
        $this->size = $size;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            (string) $data['src'],
            (int) $data['width'],
            (int) $data['height'],
            (int) $data['size']
        );
    }

    public function getSrc(): string
    {
        return $this->src;
    }

    public function getWidth(): int
    {
        return $this->width;
    }

    public function getHeight(): int
    {
        return $this->height;
    }

    public function getSize(): int
    {
        return $this->size;
    }
}