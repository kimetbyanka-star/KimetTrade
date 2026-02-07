<?php

namespace Kimet\Trade\Tasks\Indicators;

use Bitrix\Main\Entity\ExpressionField;
use Kimet\Trade\Tasks\BaseTask;
use \Kimet\Trade\Application;
use CloudDark\OpenRouter\OpenRouter;

class ExecuteTask extends BaseTask
{
    public function execute(): bool
    {
        $indicator = $this->getParam('indicator');
        $indicatorVariant = $this->getParam('variant');

        $indicator = \Kimet\Trade\Indicators\CoreIndicator::getInstance($indicator);
        $indicator->initIndicatorVariant($indicatorVariant);
        $indicator->execute();

        if($indicator->needNotify() === true) {

            $type = 'execute';
            $data = [
                'command' => \Kimet\Trade\Tasks\Indicators\NotifyTask::class,
                'params' => [
                    'indicator' => $this->getParam('indicator'),
                    'variant' => $this->getParam('variant')
                ]
            ];

            $this->queueTask(Application::getQueuesBrokerExchange('indicators'), $type, $data, true);
        }

        return true;
    }
}