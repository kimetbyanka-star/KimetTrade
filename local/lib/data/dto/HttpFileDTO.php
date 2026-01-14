<?php

namespace Kimet\Trade\Data\DTO;

use Kimet\Trade\Data\Data;

class HttpFileDTO extends Data
{
    protected string $name;
    protected string $type;
    protected string $tmpName;
    protected int $error;
    protected int $size;

    public function __construct(string $name, string $type, string $tmpName, int $error, int $size)
    {
        $this->name = $name;
        $this->type = $type;
        $this->tmpName = $tmpName;
        $this->error = $error;
        $this->size = $size;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            (string) $data['name'],
            (string) $data['type'],
            (string) $data['tmp_name'],
            (int) $data['error'],
            (int) $data['size']
        );
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getTmpName(): string
    {
        return $this->tmpName;
    }

    public function getError(): int
    {
        return $this->error;
    }

    public function getSize(): int
    {
        return $this->size;
    }

    public function isError(): bool
    {
        return $this->getError() !== 0;
    }
}