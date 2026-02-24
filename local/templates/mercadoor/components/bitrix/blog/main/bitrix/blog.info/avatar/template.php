<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?
if(!empty($arResult))
{
	if(!empty($arResult["Avatar_FORMATED"]))
	{
		?>
        <div class="blog-sidebar-avatar mt-3">
        <?=$arResult["Avatar_FORMATED"]?>
        </div>
		<?
	}
}
?>	
