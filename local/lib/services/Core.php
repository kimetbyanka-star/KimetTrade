<?php

namespace Kimet\Trade\Services;

abstract class Core
{
    protected static $serviceName;

    abstract public function access(): bool;
}