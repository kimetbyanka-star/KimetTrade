<?php

namespace Kimet\Trade\Data\Exmo;

use Kimet\Trade\Data\Collection;
use Kimet\Trade\Data\Data;
use Kimet\Trade\Data\Exmo\Pair;

class PairsCollection extends Collection
{

    /**
     * @param Pair[] $items
     */
    public function __construct(array $items = [])
    {
        parent::__construct($items);
    }

    public static function fromArray(array $data, $dataClass = \Kimet\Trade\Data\Exmo\Pair::class): self
    {
        return parent::fromArray($data, $dataClass);
    }
}