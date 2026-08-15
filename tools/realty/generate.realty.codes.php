<?

use Kimet\Trade\Application;
use Kimet\Trade\Entities\Content\RealtyObjectsStatTable;

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("not_show_nav_chain", "Y");
$APPLICATION->SetTitle("ПЕРЕСЧЕТ СТАТИСТИКИ: НАШ.ДОМ.РФ");

$iblockId = Application::getEnvConfigParam("realty.iblocks.objects");

$entity = \Bitrix\Iblock\Model\Section::compileEntityByIblock($iblockId);
$cities = $entity::getList([
    "filter" => [
        "IBLOCK_ID" => $iblockId
    ],
    'order' => ['NAME' => 'ASC']
])->fetchCollection();

foreach ($cities as $city) {

    $arParams = array("replace_space" => "-","replace_other" => "-");
    $code = strtolower(Cutil::translit($city->getName(), "ru", $arParams));

    $city->setCode($code);
    $city->save();
}

$realtyObjects = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
    'select' => ['ID', 'NAME'],
    "order" => ["SORT" => "ASC"],
])->fetchCollection();

foreach ($realtyObjects as $realtyObject) {

    $arParams = array("replace_space" => "-","replace_other" => "-");
    $code = strtolower(Cutil::translit($realtyObject->getName(), "ru", $arParams))."-".$realtyObject->getId();
    $realtyObject->setCode($code);
    $realtyObject->save();
}