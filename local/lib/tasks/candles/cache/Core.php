<?php
/*
 * Инициализация задания в очередь, которое инициализирует парсеры новостей РБК
 */
namespace Kimet\Trade\Tasks\Candles\Cache;

use Kimet\Trade\Tasks\BaseTask;
use Kimet\Trade\Application;
use Monolog\Logger;
use Bitrix\Iblock\ORM\PropertyValue;
use Bitrix\Main\Type\DateTime;

use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Mapping\Factory\ClassMetadataFactory;
use Symfony\Component\Serializer\Mapping\Loader\AttributeLoader;
use Symfony\Component\Serializer\NameConverter\MetadataAwareNameConverter;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Symfony\Component\Serializer\Serializer;

class Core extends BaseTask
{
    static protected $type = "cache";
    protected $figi = "";
    protected $cacheList = [];
    protected $cacheListUpdates = [];
    protected $ticker = null;
    protected $currentCandleTime = 0;
    protected $currentCandle = null;
    protected $periodForVolume = null;
    protected $volume = 0;

    public function execute(): bool
    {
        $tickerCode = $this->getParam('ticker');

        $this->ticker = \Bitrix\Iblock\Elements\ElementTickersTable::getList([
            'select' => ['ID', 'CODE', 'NAME', 'FIGI', 'CACHE_NEED_UPDATE', 'CACHE_LIST', 'CACHE_LIST_UPDATES'],
            'filter' => ['CODE' => $tickerCode],
        ])->fetchObject();

        $this->figi = $this->ticker->getFigi()->getValue();
        $this->cacheList = self::getDataFromPropertyRawValue($this->ticker->getCacheList()->getValue());
        $this->cacheListUpdates = self::getDataFromPropertyRawValue($this->ticker->getCacheListUpdates()->getValue());

        return $this->updateCache();
    }

    protected function updateCache() {

        $return = false;

        $touchUpdate = false;

        foreach($this->cacheList as $cache) {

            $cacheId = implode("|", [
                $cache["period"],
                $cache["limit"],
                $cache["offset"],
            ]);

            if(preg_match('/^M([0-9]+)$/iu', $cache["period"], $regs)) {

                if($this->periodForVolume == null || $this->periodForVolume > intval($regs[1]))
                    $this->periodForVolume = intval($regs[1]);
            }

            if(!array_key_exists($cacheId, $this->cacheListUpdates) || $this->cacheListUpdates[$cacheId] < time()) {

                if ($this->updateCacheItem($cache)) {

                    $updateMinutes = intval($cache["update_minutes"]);
                    if ($updateMinutes > 0) {

                        $time = time() + $updateMinutes * 60;
                        $this->cacheListUpdates[$cacheId] = $time;

                        $touchUpdate = true;
                    }

                    $return = true;
                }
            }
        }

        if($return) {

            if($this->currentCandleTime > 0) {

                $encoders = [new JsonEncoder()];
                $classMetadataFactory = new ClassMetadataFactory(new AttributeLoader());
                $nameConverter = new MetadataAwareNameConverter($classMetadataFactory);
                $normalizers = [new ObjectNormalizer($classMetadataFactory, $nameConverter)];
                $serializer = new Serializer($normalizers, $encoders);

                $price = $this->currentCandle->getValue();
                $value = new PropertyValue($this->currentCandleTime, $serializer->serialize($this->currentCandle, 'json'));
                $this->ticker->setCurrentCandle($value);
                $this->ticker->setPrice($price);

                //$profitability = $price;
                //PROFITABILITY_CURRENT
            }

            $this->ticker->setVolume($this->volume);

            $this->ticker->setCacheListUpdates(serialize([
                'TYPE' => 'TEXT',
                'TEXT' => json_encode($this->cacheListUpdates)
            ]));

            if($touchUpdate) {

                $needUpdateTime = false;
                foreach ($this->cacheListUpdates as $cacheId => $updateTime) {

                    if (!$needUpdateTime || $updateTime < $needUpdateTime) $needUpdateTime = $updateTime;
                }

                $this->ticker->setCacheNeedUpdate($needUpdateTime);
            }

            $this->ticker->save();
        }

        return $return;
    }

    protected function updateCacheItem($cache) {

        try {

            $file = $_SERVER["DOCUMENT_ROOT"].$cache["file"];
            $fileExist = file_exists($file);
            $requestAllCandles = false;

            if($fileExist) {

                $candles = $this->open($file);

                if($candles) {
                    $currentTime = time();
                    $startTime = $candles->end()->getTimestamp() - 3 * 60 * 60;
                    $limit = ceil(($currentTime - $startTime) / $this->getOffsetTime($cache["period"], 1)) - $cache["offset"];

                    $requestCandles = $this->getCandles($cache["period"], $limit, $cache["offset"], true);
                    $candles->merge($requestCandles);
                    if ($candles->count() > $cache["limit"]) $candles->sliceLastItems($cache["limit"]);

                } else $requestAllCandles = true;

            } else $requestAllCandles = true;

            if($requestAllCandles) $candles = $this->getCandles($cache["period"], $cache["limit"], $cache["offset"], true);

            if (count($candles) > 0) {

                $now = new DateTime();
                $startOfDay = (new DateTime($now->format('d.m.Y 00:00:00')))->getTimestamp();

                if($this->periodForVolume > 0 && "M".$this->periodForVolume == $cache["period"]) {

                    foreach($candles as $candle) {

                        if($startOfDay < $candle->getTimestamp()) $this->volume += $candle->getVolume();
                    }
                }

                $lastCandle = $candles->end();
                if($this->currentCandleTime < $lastCandle->getTimestamp()) {
                    $this->currentCandleTime = $lastCandle->getTimestamp();
                    $this->currentCandle = $lastCandle;
                }
                $this->save($file, $candles);
            }

            return true;

        } catch (\Exception $e) {

            return false;
        }
    }

    protected function getOffsetTime(string $period, int $offset) {

        return $offset * match ($period) {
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
    }

    protected function getStepSize($period) {

        return 1200;
    }

    protected function save($file, $candles) {

        return false;
    }

    protected function open($file) {

        return null;
    }

    protected function getCandles(string $period, int $limit, int $offset, bool $full = false)
    {
        return null;
    }

    static protected function getDataFromPropertyRawValue($rawValue): ?array {

        if($rawValue) {

            $rawValue = unserialize($rawValue);
            $rawValueText = $rawValue["TEXT"];

            if(!empty($rawValueText)) {

                return json_decode($rawValueText, true);
            }
        }

        return [];
    }
}