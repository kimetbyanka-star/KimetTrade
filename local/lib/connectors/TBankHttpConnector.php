<?php

namespace Kimet\Trade\Connectors;

use GuzzleHttp\Exception\TransferException;

class TBankHttpConnector
{
    const API_URL = 'https://invest-public-api.tbank.ru/rest/tinkoff.public.invest.api.contract.v1.';

    private static $instance = null;
    private $client = null;
    private static $extraOptions = array();
    private $token = null;

    static $cache = [];


    public function __construct()
    {
        $options = array(
            'base_uri' => self::API_URL,
            'verify' => false
        );

        if (isset(self::$extraOptions)) {
            $options = array_merge($options, self::$extraOptions);
        }

        $this->client = new \GuzzleHttp\Client($options);
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self;
        }

        return self::$instance;
    }

    public function innerPeriodCode2OExternal($period): string
    {

        $moexPeriod = match ($period) {
            'M1' => "CANDLE_INTERVAL_1_MIN",
            'M5' => "CANDLE_INTERVAL_5_MIN",
            'M15' => "CANDLE_INTERVAL_15_MIN",
            'M30' => "CANDLE_INTERVAL_30_MIN",
            'M60' => "CANDLE_INTERVAL_HOUR",
            'M120' => "CANDLE_INTERVAL_2_HOUR",
            'M240' => "CANDLE_INTERVAL_4_HOUR",
            'D' => "CANDLE_INTERVAL_DAY",
            'W' => "CANDLE_INTERVAL_WEEK",
            'M' => "CANDLE_INTERVAL_MONTH"
        };

        return $moexPeriod;
    }

    public function setToken($token)
    {
        $this->token = $token;
    }

    public function request($functionName, $data)
    {
        $response = $this->client->post(self::API_URL.$functionName, [
            'headers'=> ['Authorization' => 'Bearer '.$this->token],
            'json' => $data
        ]);

        return $response;
    }

    public function findInstrument($symbol) {

        $endpoint = 'InstrumentsService/FindInstrument';
        $response = $this->request($endpoint, [
            'query' => $symbol,
            'instrument_kind' => 'INSTRUMENT_TYPE_SHARE',
            'api_trade_available_flag' => true
        ]);

        $response = json_decode($response->getBody()->getContents(), true);

        return $response;
    }

    static public function getStepSize($period)
    {
        $step = match ($period) {
            'M30' => 1200,
            'M120' => 1200,
            'M240' => 600,
            'CANDLE_INTERVAL_30_MIN' => 1200,
            'CANDLE_INTERVAL_2_HOUR' => 1200,
            'CANDLE_INTERVAL_4_HOUR' => 600,
            default => 2400
        };

        return $step;
    }

    public function getWideCandles(string $symbol, string $interval, int $from, int $to, $dataClass = \Kimet\Trade\Data\Moex\Candle::class): ?\Kimet\Trade\Data\Moex\CandlesChart
    {
        $dataTotal = null;

        $currentTime = date("YmdHi", time());
        $cacheFrom = date("YmdHi", $from);
        $cacheTo = date("YmdHi", $to);
        $cacheId = $symbol."|".$interval."|".$cacheFrom."|".$cacheTo;

        if(array_key_exists($currentTime, self::$cache) && array_key_exists($cacheId, self::$cache[$currentTime])) {

            $dataTotal = self::$cache[$currentTime][$cacheId];

        } else {

            $step = $this->getStepSize($interval);

            $startTime = $from;
            while ($startTime < $to) {

                $endTime = $startTime + $step * match ($interval) {
                        'CANDLE_INTERVAL_1_MIN' => 60,
                        'CANDLE_INTERVAL_5_MIN' => 60 * 5,
                        'CANDLE_INTERVAL_15_MIN' => 60 * 15,
                        'CANDLE_INTERVAL_30_MIN' => 60 * 30,
                        'CANDLE_INTERVAL_HOUR' => 60 * 60,
                        'CANDLE_INTERVAL_2_HOUR' => 60 * 60 * 2,
                        'CANDLE_INTERVAL_4_HOUR' => 60 * 60 * 4,
                        'CANDLE_INTERVAL_DAY' => 60 * 60 * 24,
                        'CANDLE_INTERVAL_WEEK' => 60 * 60 * 24 * 7,
                        'CANDLE_INTERVAL_MONTH' => 60 * 60 * 24 * 30
                    };
                if ($endTime > $to) $endTime = $to;

                $data = $this->getCandles($symbol, $interval, $startTime, $endTime, $dataClass);
                if (empty($dataTotal)) $dataTotal = $data;
                else $dataTotal->merge($data);

                $startTime = $endTime;
            }

            if($dataTotal) self::$cache[$currentTime][$cacheId] = $dataTotal;
        }

        return $dataTotal;
    }

    public function clearCache() {

        $currentTime = date("YmdHi", time());
        foreach (self::$cache as $time=> $data)  {

            if($currentTime != $time) unset(self::$cache[$time]);
        }
    }

    public function getCandlesTQBR(string $symbol, string $interval, int $from, int $to, $dataClass = \Kimet\Trade\Data\Moex\Candle::class): \Kimet\Trade\Data\Moex\CandlesChart
    {
        return $this->getCandles($symbol."_TQBR", $interval, $from, $to, $dataClass);
    }

    public function getCandles(string $symbol, string $interval, int $from, int $to, $dataClass = \Kimet\Trade\Data\Moex\Candle::class): \Kimet\Trade\Data\Moex\CandlesChart
    {
        $params = [
            'instrumentId' => $symbol,
            'interval' => $interval,
            'from' => date("Y-m-d\TH:i:s\Z", $from),
            'to' => date("Y-m-d\TH:i:s\Z", $to),
            'candleSourceType' => 'CANDLE_INTERVAL_UNSPECIFIED',
            'limit' => 3000
        ];

        $endpoint = 'MarketDataService/GetCandles';
        $response = $this->request($endpoint, $params);

        $response = json_decode($response->getBody()->getContents(), true);

        if (isset($response["candles"]) && is_array($response["candles"])) {
            return \Kimet\Trade\Data\Moex\CandlesChart::fromArray($response["candles"], $dataClass);
        }

        return new \Kimet\Trade\Data\Moex\CandlesChart();
    }
}