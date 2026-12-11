<?php

namespace Kimet\Trade\Bots\Max\Callbacks\Realty;

use Kimet\Trade\Application;
use SergiX44\Nutgram\Nutgram;
use Bitrix\Highloadblock\HighloadBlockTable;
use Bitrix\Main\Loader;
use Kimet\Trade\Bots\Max\Callbacks\Callback;

include_once $_SERVER["DOCUMENT_ROOT"] . "/local/lib/bots/max/callbacks/Callback.php";

class RequestModerateCallback extends Callback {

    public function __construct(\BushlanovDev\MaxMessengerBot\Api $bot, \BushlanovDev\MaxMessengerBot\Models\Updates\MessageCallbackUpdate $request)
    {
        parent::__construct($bot, $request);

        $this->template = "realty\.request\.moderate\:{REQID}\:{YN}";
        $this->paramTypes = ['REQID' => 'int', 'YN' => 'bool'];

    }

    public function access(): bool {

        if(\Kimet\Trade\Bots\Max\Helpers\Bot::initCallbackChat($this->getRequest()))
            return \Kimet\Trade\Bots\Max\Helpers\Bot::isManagerChat();

        return false;
    }

    protected function call(): void
    {
        $reqID = $this->getParam("REQID");
        $yn = $this->getParam("YN");

        $requestObject = \Kimet\Trade\Entities\Content\RealtyObjectsRequestsTable::getById($reqID)->fetchObject();

        if($requestObject) {

            if($requestObject->getUfProcessed() == true) {

                $this->bot->sendMessage(
                    chatId: $this->chatId(),
                    text: 'Запрос уже обработан',
                );

            } else {

                if($yn == true) {

                    $iblockId = Application::getEnvConfigParam("realty.iblocks.objects");
                    $entity = \Bitrix\Iblock\Model\Section::compileEntityByIblock($iblockId);

                    $realtyObject = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
                        'select' => ['ID', 'CODE', 'NAME', 'XML_ID', 'IBLOCK_SECTION_ID', 'DEVELOPER.ELEMENT', 'DEVELOPER.ELEMENT.EMAIL', 'DEVELOPER.ELEMENT.CONTACT', 'DEVELOPER.ELEMENT.CONTACT_NAME', 'DEVELOPER.ELEMENT.ATTACH_CODE'],
                        'filter' => [
                            'ID' => $requestObject->getUfObjectId()
                        ]
                    ])->fetchObject();

                    $cityObject = $entity::getList([
                        "select" => ["*", "UF_IS_CITY", "UF_URL"],
                        "filter" => [
                            "ID" => $realtyObject->getIblockSectionId()
                        ]
                    ])->fetchObject();

                    $arEventFields = [
                        "OBJECT_URL"  => "https://mercadoor.ru".$cityObject->getUfUrl()."object/".$realtyObject->getCode()."/",
                        "OBJECT_NAME" => $realtyObject->getName(),
                        "ATTACH_CODE" => $realtyObject->getDeveloper()->getElement()->getAttachCode()->getValue(),
                        "CONTACT" => $realtyObject->getDeveloper()->getElement()->getContactName()->getValue(),
                        "CLIENT_NAME" => $requestObject->getUfName(),
                        "CLIENT_PHONE" => $requestObject->getUfPhone(),
                        "CLIENT_EMAIL" => $requestObject->getUfEmail(),
                        "CLIENT_COMMENT" => $requestObject->getUfComment(),
                        "EMAIL" => $realtyObject->getDeveloper()->getElement()->getEmail()->getValue()
                        //"EMAIL" => "promo@byanka.ru"
                    ];

                    $siteId = "s1";
                    \CEvent::Send("REALTY_REQUEST", $siteId, $arEventFields);

                    $requestObject->setUfModerated(true);
                    $requestObject->setUfSended(true);
                    $requestObject->setUfProcessed(true);

                } else {

                    $requestObject->setUfModerated(false);
                    $requestObject->setUfSended(false);
                    $requestObject->setUfProcessed(true);
                }

                $requestObject->save();

                $this->bot->sendMessage(
                    chatId: $this->chatId(),
                    text: 'Спасибо!'
                );
            }

        } else {

            $this->bot->sendMessage(
                chatId: $this->chatId(),
                text: 'Запрос не найден',
            );
        }
    }
}