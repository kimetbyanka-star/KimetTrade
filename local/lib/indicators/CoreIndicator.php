<?php

namespace Kimet\Trade\Indicators;

use Kimet\Trade\Application;

abstract class CoreIndicator
{
    private static ?array $instances = [];
    protected ?array $params = [];
    protected ?array $intermediateData = [];
    protected bool $needNotify = false;
    protected \Bitrix\Iblock\Elements\EO_ElementIndicators $indicatorObject;
    protected ?\Bitrix\Iblock\Elements\EO_ElementIndicatorVariants $indicatorVariantObject;

    function __construct($params = [])
    {
        $this->params = $params;
    }

    public static function getInstance(string $code): CoreIndicator
    {
        if (self::$instances[$code] === null) {

            $indicator = \Bitrix\Iblock\Elements\ElementIndicatorsTable::getList(
                [
                    'filter' => ['=CODE' => $code],
                    'select' => ['ID', 'NAME', 'CODE', 'CLASS', 'PREVIEW_TEXT']
                ]
            )->fetchObject();

            if($indicator) {

                $class = $indicator->getClass()->getValue();
                if($class) {
                    self::$instances[$code] = new $class();
                    self::$instances[$code]->setIndicator($indicator);
                }
            }
        }
        return self::$instances[$code];
    }

    protected function init(): bool{

        return true;
    }

    public function execute(): bool {

        $indicator = $this->getIndicator();
        $indicatorVariant = $this->getIndicatorVariant();
        $ticker = $indicatorVariant->getTicker()->getElement();

        if($this->init()) {

            $value = $this->calc();
            $this->setNeedNotify(false);

            if ($this->needSave()) {

                if (!is_null($value)) {

                    $rateObject = \Kimet\Trade\Entities\Indicators\IndicatorEstimationsTable::getList([
                        'filter' => [
                            'UF_INDICATOR' => $indicator->getId(),
                            'UF_INDICATOR_VARIANT' => $indicatorVariant->getId(),
                            'UF_TICKER' => $ticker?->getId() ?? 0
                        ]
                    ])->fetchObject();

                    if (!$rateObject || $rateObject->getUfRate() != $value) {

                        if (!$rateObject) {

                            $rateObject = new \Kimet\Trade\Entities\Indicators\EO_IndicatorEstimations();
                            $rateObject->setUfTicker($ticker?->getId() ?? 0);
                            $rateObject->setUfIndicator($indicator->getId());
                            $rateObject->setUfIndicatorVariant($indicatorVariant->getId());
                        }

                        $rateObject->setUfRate($value);
                        $rateObject->setUfDatetime(($this->getDatetime()));
                        $rateObject->save();

                        $rateHistoryObject = new \Kimet\Trade\Entities\Indicators\EO_IndicatorEstimationsHistory();
                        $rateHistoryObject->setUfTicker($ticker?->getId() ?? 0);
                        $rateHistoryObject->setUfIndicator($indicator->getId());
                        $rateHistoryObject->setUfIndicatorVariant($indicatorVariant->getId());
                        $rateHistoryObject->setUfRate($value);
                        $rateHistoryObject->setUfDatetime($this->getDatetime());
                        $rateHistoryObject->save();

                        $this->setNeedNotify(true);
                    }
                }

                $indicatorVariant->setBlockedDatetime(false);
                $indicatorVariant->setUpdatedDatetime($this->getDatetime());
                $indicatorVariant->setIntermediateData(!empty($this->intermediateData) ? json_encode($this->intermediateData) : "");
                $indicatorVariant->save();
            }
        }

        return true;
    }

    public function getActualEstimation() {

        $indicator = $this->getIndicator();
        $indicatorVariant = $this->getIndicatorVariant();

        $rateObject = \Kimet\Trade\Entities\Indicators\IndicatorEstimationsTable::getList([
            'filter' => [
                'UF_INDICATOR' => $indicator->getId(),
                'UF_INDICATOR_VARIANT' => $indicatorVariant->getId()
            ]
        ])->fetchObject();

        return $rateObject;
    }

    public function getActualRate(): ?float
    {
        $rateObject = $this->getActualEstimation();
        return $rateObject ? $rateObject->getUfRate() : null;
    }

    public function getDatetime(): \Bitrix\Main\Type\DateTime
    {
        return new \Bitrix\Main\Type\DateTime();
    }

    public function needSave(): bool
    {
        return true;
    }

    public function setNeedNotify(bool $needNotify): void
    {
        $this->needNotify = $needNotify;
    }

    public function needNotify(): bool
    {
        return $this->needNotify;
    }

    abstract protected function calc(): ?float;
    public function setParams(array $params): void
    {
        foreach($params as $code => $value) {

            if(array_key_exists($code, $this->params)) $this->params[$code]["VALUE"] = $value;
        }
    }

    public function setParamValue($code, $value): void
    {
        if (isset($this->params[$code])) {
            $this->params[$code]['VALUE'] = $value;
        }
    }

    public function getParamName($code): ?string
    {
        return $this->params[$code]['NAME'] ?? null;
    }

    public function getParamUnit($code): ?string
    {
        return $this->params[$code]['UNIT'] ?? null;
    }

    public function getParamValue($code): ?string
    {
        return $this->params[$code]['VALUE'] ?? null;
    }

    public function getMultipleParamValue($code): ?array
    {
        return $this->params[$code]['VALUE'] ? explode(",", $this->params[$code]['VALUE']) : null;
    }


    public function getIndicator(): \Bitrix\Iblock\Elements\EO_ElementIndicators
    {
        return $this->indicatorObject;
    }

    public function setIndicator(\Bitrix\Iblock\Elements\EO_ElementIndicators $indicator): void
    {
        $this->indicatorObject = $indicator;
    }

    public function getIndicatorVariant(): ?\Bitrix\Iblock\Elements\EO_ElementIndicatorVariants
    {
        return $this->indicatorVariantObject;
    }

    public function initializedIndicatorVariant(): bool
    {
        return isset($this->indicatorVariantObject);
    }

    public function setIndicatorVariant(\Bitrix\Iblock\Elements\EO_ElementIndicatorVariants $indicatorVariant): void
    {
        $this->indicatorVariantObject = $indicatorVariant;
    }

    public function initIndicatorVariant(int $indicatorVariantId): bool
    {
        $this->indicatorVariantObject = \Bitrix\Iblock\Elements\ElementIndicatorVariantsTable::getList(
            [
                'filter' => ['ID' => $indicatorVariantId],
                'select' => ['ID', 'NAME', 'CODE', 'INDICATOR.ELEMENT', 'TICKER.ELEMENT', 'TICKER.ELEMENT.CURRENT_CANDLE', 'PARAMS', 'UPDATE_PERIOD', 'UPDATED_DATETIME', 'URL', 'BUTTON_TITLE', 'INTERMEDIATE_DATA']
            ]
        )->fetchObject();

        if(is_null($this->indicatorVariantObject)) {

            $this->indicatorVariantObject = \Bitrix\Iblock\Elements\ElementIndicatorVariantsTable::getList(
                [
                    'filter' => ['ID' => $indicatorVariantId],
                    'select' => ['ID', 'NAME', 'CODE', 'INDICATOR.ELEMENT', 'TICKER.ELEMENT', 'PARAMS', 'UPDATE_PERIOD', 'UPDATED_DATETIME', 'URL', 'BUTTON_TITLE', 'INTERMEDIATE_DATA']
                ]
            )->fetchObject();
        }

        if($this->indicatorVariantObject->getId()) {

            foreach ($this->params as $codeParam => $param) {

                $value = self::getIndicatorVariantParam($this->indicatorVariantObject, $codeParam);
                if ($value !== '') $this->setParamValue($codeParam, $value);
            }

            $this->intermediateData = json_decode($this->indicatorVariantObject->getIntermediateData()->getValue(), true);

            return true;
        }

        return false;
    }

    public function getIntermediateParam(string $code): ?string
    {

        return $this->intermediateData[$code];
    }

    public function setIntermediateParam(string $code, string $value): void
    {

        $this->intermediateData[$code] = $value;
    }

    public function getSubcriptionChats(): array
    {
        $chats = [];
        $subscriptions = \Kimet\Trade\Entities\Max\MaxSubscriptionsTable::getList([
            "filter" => [
                "UF_INDICATOR_VARIANT" => $this->getIndicatorVariant()->getId()
            ],
            "select" => ["ID", "CHAT.*"]
        ])->fetchCollection();

        foreach ($subscriptions as $subscription) {

            $chats[] = $subscription->getChat()->getUfChatId();
        }

        return $chats;
    }

    public function initIndicatorVariantByParams(string $tickerCode, array $params): bool
    {
        $filename = $_SERVER["DOCUMENT_ROOT"].'/data/system/cache/indicators.variants.json';
        if(file_exists($filename)) {

            $data = json_decode(file_get_contents($filename), true);
            $variants = $data[$tickerCode][$this->getIndicator()->getCode()];
            foreach($variants as $id => $variant) {

                if(empty(array_diff_assoc($params, $variant))) {

                    $this->initIndicatorVariant($id);
                    return true;
                }
            }
        }

        return false;
    }

    static protected function getIndicatorVariantParam(\Bitrix\Iblock\Elements\EO_ElementIndicatorVariants $indicatorVariant, string $codeParam): string
    {
        $value = '';
        $values = $indicatorVariant->getParams()->getValueList();
        $descriptions = $indicatorVariant->getParams()->getDescriptionList();

        foreach ($values as $key => $param) {

            if ($descriptions[$key] === $codeParam) {
                $value = $param;
                break;
            }
        }

        return $value;
    }
}

?>