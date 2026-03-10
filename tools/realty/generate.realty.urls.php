<?

use Kimet\Trade\Application;
use Kimet\Trade\Entities\Content\RealtyObjectsStatTable;
use Bitrix\Main\Entity;

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("not_show_nav_chain", "Y");
$APPLICATION->SetTitle("ГЕНЕРАЦИЯ URL: НАШ.ДОМ.РФ");

$iblockId = Application::getEnvConfigParam("realty.iblocks.objects");

$entity = \Bitrix\Iblock\Model\Section::compileEntityByIblock($iblockId);
$regions = $entity::getList([
    "filter" => [
        "IBLOCK_ID" => $iblockId,
        "DEPTH_LEVEL" => 1
    ],
    'order' => ['NAME' => 'ASC']
])->fetchCollection();

foreach($regions as $region) {

    $maxCntElements = 0;
    $mainElement = null;

    $cities = $entity::getList([
        "select" => ["*", "CNT_ELEMENTS"],
        "filter" => [
            "IBLOCK_ID" => $iblockId,
            "IBLOCK_SECTION_ID" => $region->getId()
        ],
        'runtime' => [
            new Entity\ReferenceField(
                'ELEMENTS',
                '\Bitrix\Iblock\ElementTable',
                ['=this.ID' => 'ref.IBLOCK_SECTION_ID'],
                ['join_type' => 'LEFT']
            ),
            new Entity\ExpressionField('CNT_ELEMENTS', 'COUNT(%s)', 'ELEMENTS.ID')
        ]
    ])->fetchAll();
    foreach ($cities as $city) {

        if($city["CNT_ELEMENTS"] >= $maxCntElements) {

            $maxCntElements = $city["CNT_ELEMENTS"];
            $mainElement = $city;
        }

        $cityObject = $entity::getById($city["ID"])->fetchObject();
        $cityObject->setUfUrl("/realty/sales/".$region->getCode()."/".$city["CODE"]."/");
        $cityObject->save();
    }

    $region->setUfUrl("/realty/sales/".$region->getCode()."/".$mainElement["CODE"]."/");
    $region->save();
}

