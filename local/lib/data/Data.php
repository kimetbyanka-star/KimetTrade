<?php

namespace Kimet\Trade\Data;

abstract class Data
{
    abstract public static function fromArray(array $data): self;
}