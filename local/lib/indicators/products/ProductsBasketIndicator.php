<?php

namespace Kimet\Trade\Indicators\Products;

class  ProductsBasketIndicator extends \Kimet\Trade\Indicators\CoreIndicator
{
    function __construct()
    {
        parent::__construct([
            'SECTION' => [
                'NAME' => 'Раздел инфоблока',
                'UNIT' => '',
                'CODE' => 'SECTION',
                'VALUE' => 0
            ]
        ]);
    }

    protected function calc(): ?float
    {
        $sectionId = $this->getParamValue('SECTION');
        $totalPrice = 0;

        $products = \Bitrix\Iblock\Elements\ElementProductsTable::getList([
            'select' => ['ID', 'CODE', 'NAME', 'URL', 'PRICE', 'PRICE_TOTAL', 'QUANTITY', 'UNIT.ITEM', 'MULTIPLICITY', 'PARSER.ELEMENT', 'DATE_UPDATED'],
            'filter' => [
                '=ACTIVE' => 'Y',
                'IBLOCK_SECTION_ID' => $sectionId
            ],
            'order' => [
                'SORT' => 'ASC'
            ],
        ])->fetchCollection();

        foreach ($products as $product) $totalPrice += $product->getPriceTotal()->getValue();

        return $totalPrice;
    }
}