<?php

namespace Kimet\UseCase\Realty;

class RealtyObjectsList
{
    protected $filter;
    protected $order;
    protected $pageSize;
    protected $nav;
    protected $select;

    function __construct($filter = [], $order = [], $select = [], $pageSize = 50) {

        $this->filter = $filter;
        $this->order = $order;
        $this->select = $select;
        $this->pageSize = $pageSize;

        $this->nav = new \Bitrix\Main\UI\PageNavigation("nav");
        $this->nav->allowAllRecords(false)
            ->setPageSize($this->pageSize)
            ->initFromUri();
    }

    function getFilter()
    {
        return $this->filter;
    }

    function getOrder()
    {
        return $this->order;
    }

    function getPageSize()
    {
        return $this->pageSize;
    }

    function getNav()
    {
        return $this->nav;
    }

    function getSelect()
    {
        return $this->select;
    }

    function getList()
    {
        $params = [
            'select' => $this->getSelect(),
            'filter' => $this->getFilter(),
            "order" => ["SORT" => "ASC"],
            "count_total" => true
        ];

        if($this->getNav()->getOffset() > 0) $params["offset"] = $this->getNav()->getOffset();
        if($this->getNav()->getLimit() > 0) $params["limit"] = $this->getNav()->getLimit();

        $result = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList($params);
        $this->getNav()->setRecordCount($result->getCount());

        return $result;
    }
}
