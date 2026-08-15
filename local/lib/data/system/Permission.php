<?php

namespace Kimet\Trade\Data\System;

use Kimet\Trade\Data\Data;

class Permission extends Data
{
    protected string $code;
    protected string $name;
    protected string $description;
    protected string $type;
    protected array $params;

    public function __construct(string $code, string $name, string $description, string $type, array $params = [])
    {
        $this->code = $code;
        $this->name = $name;
        $this->description = $description;
        $this->type = $type;
        $this->params = $params;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            (string) $data['code'],
            (string) $data['name'],
            (string) $data['description'],
            (string) $data['type'],
            (array) $data['params'] ?? []
        );
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getParam($code): string
    {
        return $this->params[$code] ?? '';
    }

    public function access(): bool
    {
        if($this->getCode() == "") return false;

        if($this->getType()) {
            $typeClass = $this->getType();
            if(class_exists($typeClass)) return $typeClass::allow($this->params);
        }

        return false;
    }

    public function isAuth(): bool
    {
        $currentUser = \Bitrix\Main\Engine\CurrentUser::get();

        return $currentUser->getId() > 0;
    }

    public function error() {

        if($this->getType()) {

            $typeClass = $this->getType();
            $typeClass::error();
        }
    }
}