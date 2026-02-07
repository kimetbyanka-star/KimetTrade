<?php

namespace Kimet\Trade\Entities\Indicators\Element;

class ElementIndicatorVariants extends \Bitrix\Iblock\Elements\EO_ElementIndicatorVariants {

    public function getParam($code)
    {
        $values = $this->getAllParams();
        return $values[$code] ?? null;
    }

    public function getAllParams(): array
    {
        $values = $this->getParams()->getValueList();
        $descriptions = $this->getParams()->getDescriptionList();

        $paramValues = [];
        foreach($descriptions as $key => $code) {

            $paramValues[$code] = $values[$key];
        }

        return $paramValues;
    }
}