<?php

use Kimet\Trade\Application;

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$iblockId = Application::getEnvConfigParam("realty.iblocks.objects");
$entity = \Bitrix\Iblock\Model\Section::compileEntityByIblock($iblockId);

$developers = [];
$cities = [];

$cityObjects = $entity::getList([
    "select" => ["*", "UF_IS_CITY", "UF_URL"],
])->fetchCollection();

foreach ($cityObjects as $cityObject) {
    $cities[$cityObject->getId()] = $cityObject;
}

$realtyObjects = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
    'select' => ['ID', 'CODE', 'NAME', 'XML_ID', 'IBLOCK_SECTION_ID', 'DEVELOPER.ELEMENT', 'DEVELOPER.ELEMENT.EMAIL', 'DEVELOPER.ELEMENT.CONTACT', 'DEVELOPER.ELEMENT.CONTACT_NAME', 'DEVELOPER.ELEMENT.ATTACH_CODE'],
    'filter' => [
        'STATUS.VALUE' => 2056
    ]
])->fetchCollection();

foreach ($realtyObjects as $realtyObject) {

    $developerId = $realtyObject->getDeveloper()?->getElement()?->getId();
    if($developerId > 0) {

        $developers[$developerId]["DEVELOPER"] = $realtyObject->getDeveloper()->getElement();
        $developers[$developerId]["OBJECTS"][] = $realtyObject;
    }
}

$startDate = new \Bitrix\Main\Type\DateTime("14.08.2026");
$startDateTime = clone $startDate;
$startDateTime->add("8 hours");

$emailsInDay = 40;
$emailsCnt = 0;

foreach ($developers as $developerId => $developer) {

    $emailsCnt++;
    $xmlId = "start_" . $developer["DEVELOPER"]->getId();
    $email = \Bitrix\Iblock\Elements\ElementRealtyEmailsTable::getList([
        "filter" => ["XML_ID" => $xmlId]
    ])->fetchObject();

    if (!$email) {

        $data["COUNT_OBJECTS"] = count($developer["OBJECTS"]);
        $data["LIST_OBJECTS"] = '<ul>';
        foreach ($developer["OBJECTS"] as $object) {

            $city = $cities[$object->getIblockSectionId()];
            $data["LIST_OBJECTS"] .= ('<li><a href="https://mercadoor.ru'.$city->getUfUrl().'object/'.$object->getCode().'/">'.$object->getName().'</a></li>');
        }
        $data["LIST_OBJECTS"] .= '</ul>';
        $data["ATTACH_CODE"] = $developer["DEVELOPER"]->getAttachCode()->getValue();

        $email = \Bitrix\Iblock\Elements\ElementRealtyEmailsTable::createObject();
        $email->setXmlId($xmlId);
        $email->setActive(true);
        $email->setName("Старт продаж. ".$developer["DEVELOPER"]->getName());
        $email->setIblockSectionId(5203);
        $email->setInSections(true);
        $email->setEmail($developer["DEVELOPER"]->getEmail()->getValue());
        $email->setContact($developer["DEVELOPER"]->getContactName()->getValue());
        $email->setTemplate('MARKETING_REALTY_START_SALE');
        $email->setPreviewText(json_encode($data));
        $email->setDatetimeSend($startDateTime->format("Y-m-d H:i:s"));
        $result = $email->save();
    }

    if($emailsCnt % $emailsInDay == 0) {

        $startDate->add("1 day");
        $startDateTime = clone $startDate;
        $startDateTime->add("8 hours");

    } else $startDateTime->add("8 minutes");
}

?>