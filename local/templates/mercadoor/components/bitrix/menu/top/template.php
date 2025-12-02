<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?if (!empty($arResult)):?>
<ul class="navbar-nav me-auto mb-2 mb-lg-0">
<? foreach($arResult as $arItem):
	if($arParams["MAX_LEVEL"] == 1 && $arItem["DEPTH_LEVEL"] > 1) 
		continue;
?>
    <li class="nav-item">
        <a class="nav-link<?php if($arItem["SELECTED"]) { ?> active<?php } ?>" aria-current="page" href="<?=$arItem["LINK"]?>"><?=$arItem["TEXT"]?></a>
    </li>
<?endforeach?>
</ul>
<?endif?>