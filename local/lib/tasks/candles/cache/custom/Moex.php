<?php
/*
 * Инициализация задания в очередь, которое инициализирует парсеры новостей РБК
 */
namespace Kimet\Trade\Tasks\Candles\Cache\Custom;

use Kimet\Trade\Tasks\Candles\Cache\Core;
use Kimet\Trade\Application;
use Monolog\Logger;

use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Mapping\Factory\ClassMetadataFactory;
use Symfony\Component\Serializer\Mapping\Loader\AttributeLoader;
use Symfony\Component\Serializer\NameConverter\MetadataAwareNameConverter;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Symfony\Component\Serializer\Serializer;

include_once "/../Core.php";

class Moex extends Core
{
    static protected $type = "cache";

    protected function getCandles(string $period, int $limit, int $offset, bool $full = false)
    {
        $data = null;

        if(empty($this->figi)) return null;

        $connector = \Kimet\Trade\Connectors\TBankHttpConnector::getInstance();
        $connector->setToken(Application::getEnvConfigParam('tbank.token'));

        $endTime = time() - $this->getOffsetTime($period, $offset);
        $startTime = $endTime - $this->getOffsetTime($period, $limit);

        $tbankPeriod = $connector->innerPeriodCode2OExternal($period);

        if($full) {

            $data = $connector->getWideCandles($this->figi, $tbankPeriod, $startTime, $endTime);

        } else {

            $step = $connector->getStepSize($period);

            $startTime = $endTime - $step * match ($period) {
                'M1' => 60,
                'M5' => 60 * 5,
                'M15' => 60 * 15,
                'M30' => 60 * 30,
                'M60' => 60 * 60,
                'M120' => 60 * 60 * 2,
                'M240' => 60 * 60 * 4,
                'D' => 60 * 60 * 24,
                'W' => 60 * 60 * 24 * 7,
                'M' => 60 * 60 * 24 * 30
            };

            $data = $connector->getCandles($this->figi, $tbankPeriod, $startTime, $endTime);
        }

        return $data;
    }

    protected function getStepSize($period) {

        return \Kimet\Trade\Connectors\TBankHttpConnector::getStepSize($period);
    }

    protected function save($file, $candles) {

        $encoders = [new JsonEncoder()];
        $classMetadataFactory = new ClassMetadataFactory(new AttributeLoader());
        $nameConverter = new MetadataAwareNameConverter($classMetadataFactory);
        $normalizers = [new ObjectNormalizer($classMetadataFactory, $nameConverter)];
        $serializer = new Serializer($normalizers, $encoders);

        file_put_contents($file, $serializer->serialize($candles, 'json'));
        return true;
    }

    protected function open($file) {

        $fileCandles = \Kimet\Trade\Data\Moex\CandlesChart::fromFile($file);
        return $fileCandles;
    }
}