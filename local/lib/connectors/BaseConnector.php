<?php

namespace Kimet\Trade\Connectors;

use Monolog\Logger;

abstract class BaseConnector
{
    protected ?Logger $logger = null;

    protected abstract function request($method, $endpoint, $data = null);
    public function setLogger($logger) {
        $this->logger = $logger;
    }
}