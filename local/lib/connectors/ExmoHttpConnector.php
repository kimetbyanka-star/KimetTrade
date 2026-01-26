<?php

namespace Kimet\Trade\Connectors;

class ExmoHttpConnector extends \Kimet\Trade\Connectors\JsonHttpConnector
{
    public function __construct()
    {
        $this->baseUrl = 'https://api.exmo.me/v1.1/';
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

    public function getCandles(string $symbol, string $resolution, int $from, int $to, $dataClass = \Kimet\Trade\Data\Exmo\Candle::class): \Kimet\Trade\Data\Exmo\CandlesChart
    {
        $endpoint = 'candles_history';
        $response = $this->get($endpoint, [
            'symbol' => $symbol,
            'resolution' => $resolution,
            'from' => $from,
            'to' => $to
        ]);

        if (isset($response['body']["candles"]) && is_array($response['body']["candles"])) {
            return \Kimet\Trade\Data\Exmo\CandlesChart::fromArray($response['body']["candles"], $dataClass);
        }

        return new \Kimet\Trade\Data\Exmo\CandlesChart();
    }
}