<?php

namespace Kimet\Trade\Indicators\Exmo\Neuronet;

class DMM extends \Kimet\Trade\Indicators\CoreIndicator
{
    protected $ann = null;
    protected $inputIndicators = [];
    protected $inputVariantIds = [];
    protected $inputVariantTreeIds = [];

    function __construct()
    {
        parent::__construct([
            'PERIOD' => [
                'NAME' => 'Период',
                'UNIT' => '',
                'CODE' => 'PERIOD',
                'VALUE' => 'M15'
            ],
            'INPUT_TICKERS' => [
                'NAME' => 'Инструменты для входных значениц',
                'UNIT' => '',
                'CODE' => 'INPUT_TICKERS',
                'VALUE' => []
            ],
            'INPUT_PERIODS' => [
                'NAME' => 'Периоды для входных значений',
                'UNIT' => '',
                'CODE' => 'INPUT_PERIODS',
                'VALUE' => []
            ],
            'INPUT_INDICATORS' => [
                'NAME' => 'Индикаторы для входных значений',
                'UNIT' => '',
                'CODE' => 'INPUT_INDICATORS',
                'VALUE' => []
            ]
        ]);
    }

    protected function init(): bool {

        $inputTickerIds = $this->getMultipleParamValue('INPUT_TICKERS');
        $inputPeriodCodes = $this->getMultipleParamValue('INPUT_PERIODS');
        $inputIndicatorIds = $this->getMultipleParamValue('INPUT_INDICATORS');

        $resultIndicators = \Bitrix\Iblock\Elements\ElementIndicatorsTable::getList([
            'select' => ['ID', 'CODE'],
            'filter' => [
                'ID' => $inputIndicatorIds
            ]
        ])->fetchCollection();
        foreach ($resultIndicators as $indicator) $this->inputIndicators[$indicator->getId()] = $indicator;

        $variants = \Kimet\Trade\Entities\Indicators\ElementIndicatorVariantsTable::getList([
            'select' => ['ID', 'TICKER', 'INDICATOR', 'PARAMS', 'PERIOD'],
            'filter' => [
                '@INDICATOR.VALUE' => $inputIndicatorIds,
                '@TICKER.VALUE' => $inputTickerIds,
                '@PERIOD.VALUE' => $inputPeriodCodes
            ]
        ])->fetchCollection();

        foreach($variants as $variant) {

            $this->inputVariantIds[] = $variant->getId();
            $this->inputVariantTreeIds[$variant->getTicker()->getValue()][$variant->getPeriod()->getValue()][$variant->getIndicator()->getValue()] = $variant->getId();
        }

        return true;
    }
    
    public static function generateCode(string $tickerCode, string $periodCode): string
    {
        return mb_strtolower("neuronet_dmm_".$tickerCode."_".$periodCode);
    }

    protected function getFileWithPoints() {

        $variant = $this->getIndicatorVariant();
        $ticker = $variant->getTicker()->getElement();
        $periodCode = $this->getParamValue('PERIOD');

        $pathPoints = $_SERVER["DOCUMENT_ROOT"].'/data/exmo/points/';
        $filePoints = $pathPoints . $ticker->getCode(). '.' . $periodCode . '.json';

        return $filePoints;
    }

    protected function getFileNeuronet() {

        $variant = $this->getIndicatorVariant();
        $ticker = $variant->getTicker()->getElement();
        $periodCode = $this->getParamValue('PERIOD');

        $path = $_SERVER["DOCUMENT_ROOT"].'/data/fann/exmo/dmm/neuronet/';
        $file = $path . $ticker->getCode(). '.' . $periodCode . '.net';

        return $file;
    }

    protected function calc(): ?float
    {
        $return = 0;
        $outputSignals = [0, 0];
        $variant = $this->getIndicatorVariant();

        $periodCode = $this->getParamValue('PERIOD');
        $inputTickerIds = $this->getMultipleParamValue('INPUT_TICKERS', true);
        $inputPeriodCodes = $this->getMultipleParamValue('INPUT_PERIODS', true);

        $ticker = $variant->getTicker()->getElement();

        $bNeedLearning = false;
        $actualEstimation = $this->getActualEstimation();
        if(!$actualEstimation) $bNeedLearning = true;
        else {

            $filePoints = $this->getFileWithPoints();
            if(file_exists($filePoints)) {

                $lastUpdatedDatetime = new \Bitrix\Main\Type\DateTime($variant->getUpdatedDatatime()->getValue(), 'd.m.Y H:i:s');
                $filetime = filemtime($filePoints);
                if($lastUpdatedDatetime->getTimestamp() < $filetime) $bNeedLearning = true;
            }
        }

        $changed = false;
        if(/*true || */$bNeedLearning) $changed = $this->learning();

        //$this->getIntermediateParam("lastExtremumTimestamp")
        //$this->setIntermediateParam("lastExtremumTimestamp", $lastExtremumTimestamp);
        if($this->getNeuronet()) {

            $dateTime = new \Bitrix\Main\Type\DateTime();
            $inputSignals = $this->getInputSignalsByDatetime($dateTime);

            $outputSignals = fann_run($this->ann, $inputSignals);

            if($changed) {

                $fileNeuronet = $this->getFileNeuronet();
                fann_save($this->ann, $fileNeuronet);
            }

            fann_destroy($this->ann);
        }
        //var_dump($outputSignals);
        //var_dump(round($outputSignals[1] - $outputSignals[0], 2));
        return round($outputSignals[0] - $outputSignals[1], 2);
    }

    protected function getNeuronetNumberInputs(): int {

        $inputTickerIds = $this->getMultipleParamValue('INPUT_TICKERS');
        $inputPeriodCodes = $this->getMultipleParamValue('INPUT_PERIODS');
        $inputIndicatorIds = $this->getMultipleParamValue('INPUT_INDICATORS');

        // Количество входных нейронов (должно совпадать с данными)
        $numInput = count($inputTickerIds) *
            count($inputPeriodCodes) * (count($inputIndicatorIds) - 1);

        return $numInput;
    }
    protected function getNeuronet() {

        if (!$this->ann) {

            $fileNeuronet = $this->getFileNeuronet();
            $numInput = $this->getNeuronetNumberInputs();

            if (file_exists($fileNeuronet)) $this->ann = fann_create_from_file($fileNeuronet);
            else {

                $numLayers = 4;          // Количество слоев: входной, скрытый, выходной
                $numNeuronsHidden1 = min(342, intval($numInput * 0.7));
                $numNeuronsHidden2 = intval($numNeuronsHidden1 / 2);
                $numOutput = 2;          // Количество выходных нейронов (должно совпадать с данными)

                $this->ann = fann_create_standard($numLayers, $numInput, $numNeuronsHidden1, $numNeuronsHidden2, $numOutput);
                if ($this->ann) {

                    fann_set_activation_function_hidden($this->ann, FANN_SIGMOID_SYMMETRIC);
                    fann_set_activation_function_output($this->ann, FANN_SIGMOID_SYMMETRIC);

                    fann_set_training_algorithm($this->ann, FANN_TRAIN_RPROP);
                    // Параметры скорости обучения
                    fann_set_learning_rate($this->ann, 0.7);
                    fann_set_learning_momentum($this->ann, 0.9);

                    // Функция ошибки
                    fann_set_train_error_function($this->ann, FANN_ERRORFUNC_TANH);  // Для симметричных данных

                    // Параметры остановки
                    //fann_set_train_stop_function($this->ann, FANN_STOPFUNC_BIT);
                    //fann_set_bit_fail_limit($this->ann, 0.01);
                }
            }
        }

        return $this->ann;
    }

    protected function getInputSignalsByDatetime($dateTime) {

        $inputTickerIds = $this->getMultipleParamValue('INPUT_TICKERS');
        $inputPeriodCodes = $this->getMultipleParamValue('INPUT_PERIODS');
        $inputIndicatorIds = $this->getMultipleParamValue('INPUT_INDICATORS');

        $numInput = $this->getNeuronetNumberInputs();
        $inputSignals = array_fill(0, $numInput, 0);

        $whereEstimations = [
            'LOGIC' => 'OR'
        ];
        $estimations = \Kimet\Trade\Entities\Indicators\IndicatorEstimationsHistoryTable::getList([
            'select' => [
                'UF_INDICATOR_VARIANT',
                new  \Bitrix\Main\Entity\ExpressionField('MAX_DATETIME', 'MAX(UF_DATETIME)')
            ],
            'filter' => [
                'UF_INDICATOR_VARIANT' => $this->inputVariantIds,
                '<=UF_DATETIME' => $dateTime
            ],
            'group' => ['UF_INDICATOR_VARIANT'],
        ])->fetchAll();
        foreach ($estimations as $estimation) {

            $whereEstimations[] = [
                'UF_INDICATOR_VARIANT' => $estimation['UF_INDICATOR_VARIANT'],
                'UF_DATETIME' => $estimation['MAX_DATETIME']
            ];
        }

        $estimationsByIds = [];
        $estimations = \Kimet\Trade\Entities\Indicators\IndicatorEstimationsHistoryTable::getList([
            'select' => ['*'],
            'filter' => $whereEstimations,
        ])->fetchCollection();

        foreach ($estimations as $estimation)
            $estimationsByIds[$estimation->getUfIndicatorVariant()] = $estimation->getUfRate();

        $index = 0;
        foreach ($inputTickerIds as $inputTickerId) {

            $row = [];
            foreach ($inputPeriodCodes as $inputPeriodCode) {

                foreach ($inputIndicatorIds as $inputIndicatorId) {

                    $variantId = $this->inputVariantTreeIds[$inputTickerId][$inputPeriodCode][$inputIndicatorId];
                    $rate = array_key_exists($variantId, $estimationsByIds) ? $estimationsByIds[$variantId] : null;
                    if (!is_null($rate)) {

                        $indicator = $this->inputIndicators[$inputIndicatorId];
                        if ($indicator->getCode() == "exmo_direction") {

                            if($rate > 0 && $rate < 1) $inputSignals[$index] = 0.5;
                            else if($rate < 0 && $rate > -1) $inputSignals[$index] = -0.5;
                            else $inputSignals[$index] = $rate;

                        } else if ($indicator->getCode() == "exmo_minimum_value") {

                            if($rate > 0.7) $inputSignals[$index + 1] = -1;
                            else $inputSignals[$index + 1] = 0;

                        } else if ($indicator->getCode() == "exmo_maximum_value") {

                            if($rate > 0.7) $inputSignals[$index + 1] = 1;
                            else $inputSignals[$index + 1] = 0;
                        }
                    }
                }

                $index += 2;
            }
        }

        return $inputSignals;
    }

    protected function learning(): bool {

        $filePoints = $this->getFileWithPoints();
        $fileNeuronet = $this->getFileNeuronet();

        $changed = false;
        if($this->getNeuronet()) {

            $points = \Kimet\Trade\Data\Exmo\CandlesChart::fromFile($filePoints);
            foreach ($points as $point) {

                $dateTime = \Bitrix\Main\Type\DateTime::createFromTimestamp($point->getTimestamp());
                $startDateTime = new \Bitrix\Main\Type\DateTime("18.03.2026");

                if (!$point->getProcessed() && $dateTime > $startDateTime) {

                    $inputSignals = $this->getInputSignalsByDatetime($dateTime);
                    $outputSignals = [$point->isMinimum() ? 1 : 0, $point->isMaximum() ? 1 : 0];

                    /*var_dump($outputSignals);
                    var_dump($inputSignals);
                    exit;*/

                    fann_train($this->ann, $inputSignals, $outputSignals);
                    $point->setProcessed(true);
                    $changed = true;

                } else $point->setProcessed(true);
            }

            if($changed) $points->toFile($filePoints);
        }

        return $changed;
    }
    public static function getTimeRefresh(string $period): array
    {
        $return = match($period) {
            'M1' => [0, 1],
            'M5' => [0, 5],
            'M15' => [0, 15],
            'M30' => [0, 30],
            'M60' => [1, 0],
            'M120' => [2, 0],
            'M240' => [4, 0],
            'D' => [24, 0],
            'W' => [24, 0],
            'M' => [24, 60]
        };

        return $return;
    }
}