<?

use Kimet\Trade\Application;
use Ramsey\Uuid\Uuid;

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("not_show_nav_chain", "Y");
$APPLICATION->SetTitle("НЕДВИЖИМОСТЬ: ГЕНЕРАЦИЯ КОДОВ ЗАСТРОЙЩИКОВ");

$realtyDevelopers = \Bitrix\Iblock\Elements\ElementRealtyDevelopersTable::getList([
    'select' => ['ID', 'ATTACH_CODE'],
    'filter' => ['ACTIVE' => 'Y', 'ATTACH_CODE.VALUE' => '']
])->fetchCollection();

foreach ($realtyDevelopers as $developer) {

    echo $developer->getId()." ";
    $uuid = Uuid::uuid4();
    $developer->setAttachCode($uuid);
    $developer->save();
}