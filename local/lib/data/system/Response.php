<?php

namespace Kimet\Trade\Data\System;

use Kimet\Trade\Data\Data;

class Response extends Data
{
    protected bool $success;
    protected array $params;

    public function __construct(array $params = [])
    {
        $this->success = false;
        $this->params = $params;
    }

    public static function fromArray(array $data = []): self
    {
        return new self(
            $data ?? []
        );
    }

    public function setSuccess(bool $success): void
    {
        $this->success = $success;
    }

    public function getSuccess(): bool
    {
        return $this->success;
    }

    public function setParams(array $params): void
    {
        $this->params = array_merge($this->params, $params);
    }

    public function getParams(): array
    {
        return $this->params;
    }

    public function setParam(string $key, $value): void
    {
        $this->params[$key] = $value;
    }

    public function addToArrayParam(string $key, $value): void {
        $this->params[$key][] = $value;
    }

    public function getParam(string $key)
    {
        return $this->params[$key] ?? null;
    }

    public function toArray(): array
    {

        $result = [
            'success' => $this->getSuccess(),
        ];

        $result = array_merge($result, $this->getParams());

        return $result;
    }

    public function toJson(): string
    {
        return json_encode($this->toArray());
    }

    public function output(): void
    {
        header('Content-Type: application/json');
        echo $this->toJson();
    }
}