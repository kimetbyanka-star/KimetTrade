<?php

namespace Kimet\Trade\Permissions;

abstract class Core
{
    abstract public static function allow(): bool;
    abstract public static function error(): void;
}

?>