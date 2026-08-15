<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Ваши объекты");

use Kimet\Trade\Application;
use Bitrix\Main\Page\Asset;
use Kimet\Trade\Entities\Content\RealtyObjectsPhotosTable;

$permission = \Kimet\Trade\Permissions::get("realtyEdit");

Asset::getInstance()->addJs("/profile/realty/workspace.js");
Asset::getInstance()->addCss("/profile/realty/workspace.css");

Asset::getInstance()->addJs("/local/templates/mercadoor/assets/libs/swiper/swiper-bundle.min.js");
Asset::getInstance()->addCss("/local/templates/mercadoor/assets/libs/swiper/swiper-bundle.min.css");

Asset::getInstance()->addJs("/local/templates/mercadoor/js/zoneslider.js");

Asset::getInstance()->addCss("/local/templates/mercadoor/assets/libs/lightgallery/css/lightgallery-bundle.css");
//Asset::getInstance()->addJs("/local/templates/mercadoor/assets/libs/lightgallery/lightgallery.umd.js");
Asset::getInstance()->addJs("/local/templates/mercadoor/assets/libs/lightgallery/lightgallery.min.js");

Asset::getInstance()->addJs("/local/templates/mercadoor/assets/libs/lightgallery/plugins/thumbnail/lg-thumbnail.min.js");

Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/js/forms/jsonForm.js");
Asset::getInstance()->addCss(SITE_TEMPLATE_PATH."/js/forms/jsonForm.css");

?>
<?php if($permission->access()) { ?>
<div class="workspace-realty-edit">
    <?php
        $developerIds = [];
        $objectIds = [];
        $sections = [];

        $iblockId = Application::getEnvConfigParam("realty.iblocks.objects");
        $sectionEntity = \Bitrix\Iblock\Model\Section::compileEntityByIblock($iblockId);

        $developers = \Bitrix\Iblock\Elements\ElementRealtyDevelopersTable::getList([
                'select' => ['ID'],
                'filter' => ['ACTIVE' => 'Y', 'OWNER.VALUE' => $USER->GetID()]
        ])->fetchCollection();
        foreach ($developers as $developer) $developerIds[] = $developer['ID'];

        if(count($developerIds) > 0) {

            $nav = new \Bitrix\Main\UI\PageNavigation("nav");
            $nav->allowAllRecords(false)
                    ->setPageSize(50)
                    ->initFromUri();
            $realtyObjects = \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::getList([
                    'select' => ['ID', 'CODE', 'NAME', 'PREVIEW_PICTURE', 'XML_ID', 'IBLOCK_SECTION_ID', 'AVG_PRICE', 'SQUARE_LIVING', 'SHORT_ADDR', 'DATE_READY', 'INVEST_MERGE', 'IPOTEKA_MERGE', 'DEVELOPER.ELEMENT'],
                    'filter' => [
                            'STATUS.VALUE' => 2056,
                            'DEVELOPER.VALUE' => $developerIds
                    ],
                    "order" => ["SORT" => "ASC"],
                    "count_total" => true,
                    "offset" => $nav->getOffset(),
                    "limit" => $nav->getLimit()
            ]);
            $nav->setRecordCount($realtyObjects->getCount());
            $realtyObjectsCollection = $realtyObjects->fetchCollection();
            foreach ($realtyObjectsCollection as $realtyObject) {

                $objectIds[] = $realtyObject->getId();
                $sections[$realtyObject->getIblockSectionId()] = [];
            }

            if(count($sections) > 0) {

                $regionObjects = $sectionEntity::getList([
                        "select" => ["*", "UF_IS_CITY", "UF_STATS", "UF_PREV_STATS", 'UF_R_NAME', "UF_URL"],
                        "filter" => [
                                "IBLOCK_ID" => $iblockId,
                                "ID" => array_keys($sections)
                        ],
                ])->fetchCollection();

                foreach ($regionObjects as $regionObject) $sections[$regionObject->getId()] = $regionObject;
            }

            $photosByObjects = [];
            $photosCollection = RealtyObjectsPhotosTable::getList([
                    "filter" => ["UF_OBJECT_ID" => $objectIds]
            ])->fetchCollection();
            foreach ($photosCollection as $photo) {

                $photosByObjects[$photo->getUfObjectId()][] = $photo;
            }
        }
    ?>
    <div class="realty-objects">
    <?php
        foreach($realtyObjectsCollection as $realtyObject) {

            $photos = $photosByObjects[$realtyObject->getId()];
            $cityObject = $sections[$realtyObject->getIblockSectionId()];
        ?>
        <div class="card widget-card border-1 mb-3">
            <div class="card-body p-3">
                <div class="row">
                    <div class="col-12 col-sm-5 col-md-4 col-lg-3 col-xl-3">
                        <?php if($photos && count($photos) > 0) { ?>
                            <div class="realty-slider-outer">
                                <div class="realty-slider" data-id="<?=$realtyObject->getId()?>">
                                    <div class="slider-with-zones">
                                        <!-- Swiper -->
                                        <div class="swiper">
                                            <div class="swiper-wrapper">
                                                <?php
                                                $cnt = 0;
                                                foreach ($photos as $photo) {

                                                    if($cnt > 4) break;
                                                    $renderImage = CFile::ResizeImageGet($photo->getUfFile(), Array("width" => 400, "height" => 300), BX_RESIZE_IMAGE_PROPORTIONAL_ALT);
                                                    ?><div class="swiper-slide"><img src="<?=$renderImage["src"]?>" width="<?=($renderImage["width"] ? $renderImage["width"] : 400)?>" height="<?=($renderImage["height"] ? $renderImage["height"] : 300)?>" alt="<?=$realtyObject->getName()?>"></div><?php
                                                    $cnt++;
                                                }

                                                if($realtyObject->getPreviewPicture() > 0) {

                                                    $renderImage = CFile::ResizeImageGet($realtyObject->getPreviewPicture(), Array("width" => 400, "height" => 300), BX_RESIZE_IMAGE_PROPORTIONAL_ALT);
                                                    $cnt++;
                                                    ?>
                                                    <div class="swiper-slide"><img src="<?=$renderImage["src"]?>" width="<?=($renderImage["width"] ? $renderImage["width"] : 400)?>" height="<?=($renderImage["height"] ? $renderImage["height"] : 300)?>" alt="<?=$realtyObject->getName()?>"></div>
                                                    <?php
                                                }

                                                ?>
                                            </div>
                                            <!-- Счетчик -->
                                            <div class="slider-counter">
                                                <span class="slider-current-slide">1</span> / <span calss="slider-total-slides"><?=$cnt?></span>
                                            </div>
                                        </div>
                                        <!-- Зоны для наведения (полоски) -->
                                        <div class="slider-hover-zones"></div>
                                    </div>

                                    <!-- Индикаторы -->
                                    <div class="slider-custom-dots"></div>
                                </div>
                                <div class="slider-gallery-link p-2 pb-0 text-center"><button class="btn btn-sm btn-outline-secondary">Весь процесс строительства</button></div>
                            </div>
                        <?php } else if($realtyObject->getPreviewPicture() > 0) {

                            $renderImage = CFile::ResizeImageGet($realtyObject->getPreviewPicture(), Array("width" => 400, "height" => 300), BX_RESIZE_IMAGE_PROPORTIONAL_ALT);

                            ?>
                            <img src="<?=$renderImage["src"]?>" width="<?=($renderImage["width"] ? $renderImage["width"] : 400)?>" height="<?=($renderImage["height"] ? $renderImage["height"] : 300)?>" class="img-fluid rounded" alt="<?=$realtyObject->getName()?>">
                        <?php } ?>
                    </div>
                    <div class="col-12 col-sm-7 col-md-8 col-lg-9 col-xl-9">
                        <div class="row mb-3 mt-3 mt-sm-0">
                            <div class="col-auto mt-1">
                                <h5 class="card-title border-0 mt-0 mb-0 pb-0"><?=$realtyObject->getName()?></h5>
                                <?php if($realtyObject->getShortAddr()->getValue()) { ?>
                                    <div class="card-address mb-2 text-secondary"><small><?=$realtyObject->getShortAddr()->getValue()?></small></div>
                                <?php } ?>
                            </div>
                            <div class="col ms-auto text-end">
                                <button data-ajax-url="/profile/realty/ajax/contacts.php?oid=<?=$realtyObject->getId()?>&id=<?=$realtyObject->getDeveloper()->getElement()->getId()?>" class="btn btn-sm btn-outline-dark ajax-modal mb-2" data-entity="contacts" data-bs-toggle="modal" data-bs-target="#editDeveloperContactsModal">Редактировать контакты</button>
                                <a href="<?=$cityObject->getUfUrl()?>object/<?=$realtyObject->getCode()?>/" target="_blank" class="btn btn-sm btn-success mb-2">Просмотр объекта</a>
                            </div>
                        </div>

                        <div class="card-text">
                            <div class="row">
                                <div class="col-12 col-lg-6 mb-3 mb-lg-0">
                                    <?php if($realtyObject->getDateReady()->getValue()) {

                                        $dateReady = new \Bitrix\Main\Type\DateTime($realtyObject->getDateReady()->getValue(), "Y-m-d");
                                        ?>
                                        <div class="card-property"><p><span>Ожидаемая готовность</span><span><strong><?=$dateReady->format("d.m.Y")?></strong></span></p></div>
                                    <?php } ?>
                                    <?php if($realtyObject->getSquareLiving()->getValue()) { ?>
                                        <div class="card-property"><p><span>Общая площадь</span><span><strong><?=number_format($realtyObject->getSquareLiving()->getValue(), 0, '.', ' ')?></strong>  кв. м.</span></p></div>
                                    <?php } ?>
                                </div>
                                <div class="col-auto">
                                    <?php if($realtyObject->getAvgPrice()->getValue()) { ?><div class="p-3 pb-1 pt-1 bg-light rounded fs-6" style="line-height: 20px"><div><small>Средняя цена,  руб.</small></div><div style="text-align: center"><strong><?=number_format($realtyObject->getAvgPrice()->getValue(), 0, '.', ' ')?></strong></div></div><?php } ?>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button data-ajax-url="/profile/realty/ajax/plans.php?oid=<?=$realtyObject->getId()?>&id=<?=$realtyObject->getDeveloper()->getElement()->getId()?>" class="btn btn-sm btn-outline-dark ajax-modal mb-2" data-entity="plans" data-bs-toggle="modal" data-bs-target="#editObjectPlansModal">Типовые планировки</button>
                            <button data-ajax-url="/profile/realty/ajax/prices.php?oid=<?=$realtyObject->getId()?>&id=<?=$realtyObject->getDeveloper()->getElement()->getId()?>" class="btn btn-sm btn-outline-dark ajax-modal mb-2" data-callback="modalPricesInit" data-entity="prices" data-bs-toggle="modal" data-bs-target="#editObjectPricesModal">Ценовые предложения</button>
                            <button data-ajax-url="/profile/realty/ajax/flats.php?oid=<?=$realtyObject->getId()?>&id=<?=$realtyObject->getDeveloper()->getElement()->getId()?>" class="btn btn-sm btn-outline-dark ajax-modal mb-2" data-entity="flats" data-bs-toggle="modal" data-bs-target="#editObjectFlatsModal">Квартиры в продаже</button>
                            <button data-ajax-url="/profile/realty/ajax/statistics.php?oid=<?=$realtyObject->getId()?>&id=<?=$realtyObject->getDeveloper()->getElement()->getId()?>" class="btn btn-sm btn-outline-dark ajax-modal mb-2" data-entity="statistics" data-bs-toggle="modal" data-bs-target="#showObjectStatisticsModal">Статистика</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
    ?>
    </div>
    <?php
    $APPLICATION->IncludeComponent(
            "bitrix:main.pagenavigation",
            "",
            array(
                    "NAV_OBJECT" => $nav,
                    "SEF_MODE" => "Y",
                    "LIST_SELECTOR" => ".realty-objects"
            ),
            false
    );
    ?>
</div>
<div id="editDeveloperContactsModal" class="modal fade right">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Редактирование контактов</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="ajax-form-developer-contacts">
                </div>
            </div>
        </div>
    </div>
</div>

<div id="editObjectPlansModal" class="modal fade right">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Типовые планировки</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="ajax-form-object-plans">
                    <table class="table table-striped table-hover table-modal">
                        <tbody class="table-body-list-plans" data-body="plans">

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="editObjectPricesModal" class="modal fade right">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <a href="#" class="d-none btn-price-add"><i class="bi bi-chevron-left me-3"></i></a>
                <h5 class="modal-title">Ценовые предложения</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="block-list-object-prices">
                    <a href="#" class="btn btn-outline-success btn-sm btn-price-add">Новое предложение</a>
                    <div class="ajax-list-object-prices mt-3">
                    </div>
                </div>
                <div class="d-none block-form-object-prices">
                    <div class="ajax-form-object-prices">

                    </div>
                    <div class="d-none d-flex block-form-extra-btns">
                        <button type="button" class="btn btn-outline-secondary me-3 btn-more-add">Еще добавить</button>
                        <button type="button" class="btn btn-outline-secondary btn-price-add">К списку</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="editObjectFlatsModal" class="modal fade right">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Квартиры в продаже</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="block-list-object-flats">
                </div>
            </div>
        </div>
    </div>
</div>

<div id="showObjectStatisticsModal" class="modal fade right">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Статистика</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="block-list-object-statistics">
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function () {
        const workspace = new WorkspaceProfileEdit('.workspace-realty-edit');
        workspace.init();
    });
</script>
<?php } else $permission->error(); ?>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>