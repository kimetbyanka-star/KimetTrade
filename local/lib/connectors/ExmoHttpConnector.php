<?php

namespace Kimet\Trade\Connectors;

class ExmoHttpConnector extends \Kimet\Trade\Connectors\JsonHttpConnector
{
    public function __construct()
    {
        $this->baseUrl = 'https://api.exmo.com/v1.1/';
        $this->headers = ['Content-Type' => 'application/x-www-form-urlencoded'];
    }

    public function getOrderBook($pair, $limit = 100)
    {
        $endpoint = 'order_book';
        $data = [
            'pair' => $pair,
            'limit' => $limit
        ];

        return $this->post($endpoint, $data);
    }

    public function getPairs()
    {
        $endpoint = 'pair_settings';
        $response = $this->post($endpoint);

        if (isset($response['body']) && is_array($response['body'])) {
            return \Kimet\Trade\Data\Exmo\PairsCollection::fromArray($response['body']);
        }

        return new \Kimet\Trade\Data\Exmo\PairsCollection();
    }
}