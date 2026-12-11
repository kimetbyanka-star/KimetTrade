<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);

?>
<div class="idea" id="<?echo $this->GetEditAreaId($arResult['ID'])?>">
    <div class="idea-content">
        <div class="d-flex justify-content-between align-items-center idea-item-header">
            <div class="d-flex justify-content-center me-2 idea-item-rating">
                <button data-id="<?=$arResult['ID']?>" class="btn btn-sm btn-success fs-6 me-2">
                    <i class="bi bi-hand-thumbs-up"></i>
                </button>
                <div class="bg-secondary text-white rounded px-2 py-1">
                     0 <?=\Kimet\Trade\Helpers\System\DateInterval::plural(0, ["голос", "голоса", "голосов"])?>
                </div>
            </div>
            <div class="d-flex">
                <?php
                $photoSrc = null;
                $nameAuthor = null;

                $userObject = \Kimet\Trade\Helpers\System\User::get($arResult["PROPERTIES"]["OWNER"]["VALUE"]);
                if($userObject) {

                    $photo = \Kimet\Trade\Helpers\System\User::getPhoto($userObject->getID(), 100, 100);
                    //$nameAuthor = \Kimet\Trade\Helpers\System\User::getNameFromUserArray($userObject);
                }

                ?>
                <div class="d-flex align-items-center idea-item-author">
                    <?php if($photo) { ?>
                        <div class="idea-author-avatar">
                            <a href="/blog/user/<?=$userObject["ID"]?>/"><img src="<?=$photo->getSrc()?>" alt="<?=$nameAuthor?>"></a>
                        </div>
                    <?php } ?>
                    <a class="idea-author-name" href="/blog/user/1/">
                        МаринаС
                    </a>
                </div>
                <?php
                $currentTime = new \Bitrix\Main\Type\DateTime();
                $interval = new \Kimet\Trade\Helpers\System\DateInterval(new \Bitrix\Main\Type\DateTime($arResult["TIMESTAMP_X"]), $currentTime);
                ?>
                <div class="idea-interval text-secondary">
                    <?=$interval->show()?>
                </div>
            </div>
        </div>
        <div class="mt-2 mb-4">
            <?echo $arResult["DETAIL_TEXT"];?>
        </div>
    </div>
</div>
