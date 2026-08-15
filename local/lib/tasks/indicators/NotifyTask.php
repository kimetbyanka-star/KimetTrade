<?php

namespace Kimet\Trade\Tasks\Indicators;

use Bitrix\Main\Entity\ExpressionField;
use Kimet\Trade\Tasks\BaseTask;
use \Kimet\Trade\Application;
use CloudDark\OpenRouter\OpenRouter;
use SergiX44\Nutgram\Telegram\Properties\ParseMode;

class NotifyTask extends BaseTask
{
    public function execute(): bool
    {
        $indicator = $this->getParam('indicator');
        $indicatorVariant = $this->getParam('variant');

        $app = \Kimet\Trade\Application::getInstance();
        $bot = $app->getMaxBotInstance();

        $indicator = \Kimet\Trade\Indicators\CoreIndicator::getInstance($indicator);
        $indicator->initIndicatorVariant($indicatorVariant);
        $indicatorVariant = $indicator->getIndicatorVariant();
        $chatIds = $indicator->getSubcriptionChats();

        $actualRate = $indicator->getActualRate();

        foreach($chatIds as $chatId) {

            $bot->sendMessage(
                text: "Новое значение индикатора \"".$indicatorVariant->getName() ."\": <strong>".$actualRate."</strong>\n\n".
                        "Подробнее: ".$indicatorVariant->getUrl()?->getValue(),
                chat_id: $chatId/*,
                parse_mode: ParseMode::HTML,
                disable_web_page_preview: true*/
            );
        }

        return true;
    }
}