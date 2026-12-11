<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?

use Kimet\Trade\Helpers\System\DateInterval;

if (!$this->__component->__parent || empty($this->__component->__parent->__name) || $this->__component->__parent->__name != "bitrix:blog"):
	$GLOBALS['APPLICATION']->SetAdditionalCSS('/bitrix/components/bitrix/blog/templates/.default/style.css');
	$GLOBALS['APPLICATION']->SetAdditionalCSS('/bitrix/components/bitrix/blog/templates/.default/themes/blue/style.css');
endif;
?>
<?CUtil::InitJSCore(array("image"));?>
<div id="blog-posts-content">
<?
if(!empty($arResult["OK_MESSAGE"]))
{
	?>
	<div class="blog-notes blog-note-box">
		<div class="blog-note-text">
			<ul>
				<?
				foreach($arResult["OK_MESSAGE"] as $v)
				{
					?>
					<li><?=$v?></li>
					<?
				}
				?>
			</ul>
		</div>
	</div>
	<?
}
if(!empty($arResult["MESSAGE"]))
{
	?>
	<div class="blog-textinfo blog-note-box">
		<div class="blog-textinfo-text">
			<ul>
				<?
				foreach($arResult["MESSAGE"] as $v)
				{
					?>
					<li><?=$v?></li>
					<?
				}
				?>
			</ul>
		</div>
	</div>
	<?
}
if(!empty($arResult["ERROR_MESSAGE"]))
{
	?>
	<div class="blog-errors blog-note-box blog-note-error">
		<div class="blog-error-text">
			<ul>
				<?
				foreach($arResult["ERROR_MESSAGE"] as $v)
				{
					?>
					<li><?=$v?></li>
					<?
				}
				?>
			</ul>
		</div>
	</div>
	<?
}

if(
	is_array($arResult["POST"])
	&& !empty($arResult["POST"])
)
{
	foreach($arResult["POST"] as $ind => $CurPost)
	{
		?>
			<script>
			BX.viewImageBind(
				'blg-post-<?=$CurPost["ID"]?>',
				{showTitle: false},
				{tag:'IMG', attr: 'data-bx-image'}
			);
			</script>
        <div class="card blog-card mt-3 mb-3" id="blg-post-<?=$CurPost["ID"]?>">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <?php
                    $interval = new DateInterval(new \Bitrix\Main\Type\DateTime($CurPost["DATE_PUBLISH"]), new \Bitrix\Main\Type\DateTime());
                    ?>
                    <div class="block-time">
                        <div class="icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-clock" viewBox="0 0 16 16">
                                <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71V3.5z"/>
                                <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z"/>
                            </svg></div>
                        <div class="time"><?=$interval->show()?></div>
                    </div>
                    <div class="blog-author">
                        <?
                        if (COption::GetOptionString("blog", "allow_alias", "Y") == "Y" && array_key_exists("ALIAS", $CurPost["BlogUser"]) && $CurPost["BlogUser"]["ALIAS"] <> '')
                            $arTmpUser = array(
                                "NAME" => "",
                                "LAST_NAME" => "",
                                "SECOND_NAME" => "",
                                "LOGIN" => "",
                                "NAME_LIST_FORMATTED" => $CurPost["BlogUser"]["~ALIAS"],
                            );
                        elseif ($CurPost["urlToBlog"] <> '' || $CurPost["urlToAuthor"] <> '')
                            $arTmpUser = array(
                                "NAME" => $CurPost["arUser"]["~NAME"],
                                "LAST_NAME" => $CurPost["arUser"]["~LAST_NAME"],
                                "SECOND_NAME" => $CurPost["arUser"]["~SECOND_NAME"],
                                "LOGIN" => $CurPost["arUser"]["~LOGIN"],
                                "NAME_LIST_FORMATTED" => "",
                            );
                        ?>
                        <?if($arParams["SEO_USER"] == "Y"):?>
                        <noindex>
                            <?endif;?>
                            <?
                            $GLOBALS["APPLICATION"]->IncludeComponent("bitrix:main.user.link",
                                'blog',
                                array(
                                    "ID" => $CurPost["arUser"]["ID"],
                                    "HTML_ID" => "blog_blog_".$CurPost["arUser"]["ID"],
                                    "NAME" => $arTmpUser["NAME"],
                                    "LAST_NAME" => $arTmpUser["LAST_NAME"],
                                    "SECOND_NAME" => $arTmpUser["SECOND_NAME"],
                                    "LOGIN" => $arTmpUser["LOGIN"],
                                    "NAME_LIST_FORMATTED" => $arTmpUser["NAME_LIST_FORMATTED"],
                                    "USE_THUMBNAIL_LIST" => "Y",
                                    "THUMBNAIL_LIST_SIZE" => 20,
                                    "PROFILE_URL" => $CurPost["urlToAuthor"],
                                    "PROFILE_URL_LIST" => $CurPost["urlToBlog"],
                                    "PATH_TO_SONET_MESSAGES_CHAT" => $arParams["~PATH_TO_MESSAGES_CHAT"],
                                    "PATH_TO_VIDEO_CALL" => $arParams["~PATH_TO_VIDEO_CALL"],
                                    "DATE_TIME_FORMAT" => $arParams["DATE_TIME_FORMAT"],
                                    "SHOW_YEAR" => $arParams["SHOW_YEAR"],
                                    "CACHE_TYPE" => $arParams["CACHE_TYPE"],
                                    "CACHE_TIME" => $arParams["CACHE_TIME"],
                                    "NAME_TEMPLATE" => $arParams["NAME_TEMPLATE"],
                                    "SHOW_LOGIN" => $arParams["SHOW_LOGIN"],
                                    "PATH_TO_CONPANY_DEPARTMENT" => $arParams["~PATH_TO_CONPANY_DEPARTMENT"],
                                    "PATH_TO_SONET_USER_PROFILE" => $arParams["~PATH_TO_SONET_USER_PROFILE"],
                                    "INLINE" => "N",
                                    "SEO_USER" => $arParams["SEO_USER"],
                                ),
                                false,
                                array("HIDE_ICONS" => "Y")
                            );
                            ?>
                            <?if($arParams["SEO_USER"] == "Y"):?>
                        </noindex>
                    <?endif;?>
                    </div>
                </div>
                <div class="mt-2 mb-3 fs-5"><a href="<?=$CurPost["urlToPost"]?>" title="<?=$CurPost["TITLE"]?>"><?=$CurPost["TITLE"]?></a></div>
				<div class="blog-post-content">
					<?=\Kimet\Trade\Helpers\System\InlineWidgetCode::render((string)$CurPost["TEXT_FORMATED"])?>
					<?
					if ($CurPost["CUT"] == "Y")
					{
						?><p><a class="blog-postmore-link" href="<?=$CurPost["urlToPost"]?>"><?=GetMessage("BLOG_BLOG_BLOG_MORE")?></a></p><?
					}
					?>
					<?if(!empty($CurPost["arImages"]))
					{
						?>
						<div class="feed-com-files">
							<div class="feed-com-files-title"><?=GetMessage("BLOG_PHOTO")?></div>
							<div class="feed-com-files-cont">
								<?
								foreach($CurPost["arImages"] as $val)
								{
									?><span class="feed-com-files-photo"><img src="<?=$val["small"]?>" alt="" border="0" data-bx-image="<?=$val["full"]?>"></span><?
								}
								?>
							</div>
						</div>
						<?
					}?>
					<?if($CurPost["POST_PROPERTIES"]["SHOW"] == "Y"):
						$eventHandlerID = false;
						$eventHandlerID = AddEventHandler('main', 'system.field.view.file', Array('CBlogTools', 'blogUFfileShow'));
						?>
						<?foreach ($CurPost["POST_PROPERTIES"]["DATA"] as $FIELD_NAME => $arPostField):?>
						<?if(!empty($arPostField["VALUE"])):?>
						<div>
						<?=($FIELD_NAME=='UF_BLOG_POST_DOC' ? "" : "<b>".$arPostField["EDIT_FORM_LABEL"].":</b>&nbsp;")?>
							<?$APPLICATION->IncludeComponent(
								"bitrix:system.field.view",
								$arPostField["USER_TYPE"]["USER_TYPE_ID"],
								array("arUserField" => $arPostField), null, array("HIDE_ICONS"=>"Y"));?>
						</div>
						<?endif;?>
						<?endforeach;?>
						<?
						if ($eventHandlerID !== false && ( intval($eventHandlerID) > 0 ))
							RemoveEventHandler('main', 'system.field.view.file', $eventHandlerID);
					endif;?>
				</div>

                <?
                if(array_key_exists("USE_SHARE", $arParams) && $arParams["USE_SHARE"] == "Y")
                {
                    ?>
                    <div class="blog-post-share" style="float: right;">
                        <noindex>
                        <?
                        $APPLICATION->IncludeComponent("bitrix:main.share", "", array(
                                "HANDLERS" => $arParams["SHARE_HANDLERS"],
                                "PAGE_URL" => htmlspecialcharsback($CurPost["urlToPost"]),
                                "PAGE_TITLE" => htmlspecialcharsback($CurPost["TITLE"]),
                                "SHORTEN_URL_LOGIN" => $arParams["SHARE_SHORTEN_URL_LOGIN"],
                                "SHORTEN_URL_KEY" => $arParams["SHARE_SHORTEN_URL_KEY"],
                                "ALIGN" => "right",
                                "HIDE" => $arParams["SHARE_HIDE"],
                            ),
                            $component,
                            array("HIDE_ICONS" => "Y")
                        );
                        ?>
                        </noindex>
                    </div>
                    <?
                }
                ?>
                <div class="d-flex gap-3 card-meta">
                    <div class="item views">
                        <div class="icon"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16">
                                <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13 13 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5s3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5s-3.879-1.168-5.168-2.457A13 13 0 0 1 1.172 8z"/>
                                <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0"/>
                            </svg></div>
                        <div class="number"><?=intval($CurPost["VIEWS"])?></div>
                    </div>
                    <?if($CurPost["ENABLE_COMMENTS"] == "Y"):?>
                        <div class="item comments">
                            <div class="icon"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-card-list" viewBox="0 0 16 16">
                                    <path d="M14.5 3a.5.5 0 0 1 .5.5v9a.5.5 0 0 1-.5.5h-13a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h13zm-13-1A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h13a1.5 1.5 0 0 0 1.5-1.5v-9A1.5 1.5 0 0 0 14.5 2h-13z"/>
                                    <path d="M5 8a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7A.5.5 0 0 1 5 8zm0-2.5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5zm0 5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5zm-1-5a.5.5 0 1 1-1 0 .5.5 0 0 1 1 0zM4 8a.5.5 0 1 1-1 0 .5.5 0 0 1 1 0zm0 2.5a.5.5 0 1 1-1 0 .5.5 0 0 1 1 0z"/>
                                </svg></div>
                            <div class="number"><a href="<?=$CurPost["urlToPost"]?>#comments" class="text-decoration-none"><?=intval($CurPost["NUM_COMMENTS"])?></a></div>
                        </div>
                    <?endif;?>
                    <?if ($arParams["SHOW_RATING"] == "Y"):?>
                    <div class="item votes">
                    <?
                    $APPLICATION->IncludeComponent(
                            "bitrix:rating.vote", $arParams["RATING_TYPE"],
                            Array(
                                    "ENTITY_TYPE_ID" => "BLOG_POST",
                                    "ENTITY_ID" => $CurPost["ID"],
                                    "OWNER_ID" => $CurPost["arUser"]["ID"],
                                    "USER_VOTE" => $arResult["RATING"][$CurPost["ID"]]["USER_VOTE"],
                                    "USER_HAS_VOTED" => $arResult["RATING"][$CurPost["ID"]]["USER_HAS_VOTED"],
                                    "TOTAL_VOTES" => $arResult["RATING"][$CurPost["ID"]]["TOTAL_VOTES"],
                                    "TOTAL_POSITIVE_VOTES" => $arResult["RATING"][$CurPost["ID"]]["TOTAL_POSITIVE_VOTES"],
                                    "TOTAL_NEGATIVE_VOTES" => $arResult["RATING"][$CurPost["ID"]]["TOTAL_NEGATIVE_VOTES"],
                                    "TOTAL_VALUE" => $arResult["RATING"][$CurPost["ID"]]["TOTAL_VALUE"],
                                    "PATH_TO_USER_PROFILE" => $arParams["~PATH_TO_USER"],
                            ),
                            $component,
                            array("HIDE_ICONS" => "Y")
                    );?>
                    </div>
                    <?endif;?>
                </div>
                <?php if($CurPost["urlToHide"] <> '' || $CurPost["urlToEdit"] <> '' || $CurPost["urlToDelete"] <> '') { ?>
                <div class="d-flex card-actions mt-2">
                    <?if($CurPost["urlToHide"] <> ''):?>
                        <span class="blog-post-hide-link"><a href="javascript:if(confirm('<?=GetMessage("BLOG_MES_HIDE_POST_CONFIRM")?>')) window.location='<?=$CurPost["urlToHide"]."&".bitrix_sessid_get()?>'"><span class="blog-post-link-caption"><?=GetMessage("BLOG_MES_HIDE")?></span></a></span>
                    <?endif;?>
                    <?if($CurPost["urlToEdit"] <> ''):?>
                        <span class="blog-post-edit-link"><a href="<?=$CurPost["urlToEdit"]?>"><span class="blog-post-link-caption"><?=GetMessage("BLOG_MES_EDIT")?></span></a></span>
                    <?endif;?>
                    <?if($CurPost["urlToDelete"] <> ''):?>
                        <span class="blog-post-delete-link"><a href="javascript:if(confirm('<?=GetMessage("BLOG_MES_DELETE_POST_CONFIRM")?>')) window.location='<?=$CurPost["urlToDelete"]."&".bitrix_sessid_get()?>'"><span class="blog-post-link-caption"><?=GetMessage("BLOG_MES_DELETE")?></span></a></span>
                    <?endif;?>
                </div>
                <?php } ?>

                <?
                if(!empty($CurPost["CATEGORY"]))
                {
                    ?>
            <div class="blog-post-tag">
                <noindex>
                    <?php
                    echo "<span>".GetMessage("BLOG_BLOG_BLOG_CATEGORY")."</span>";
                    $i=0;
                    foreach($CurPost["CATEGORY"] as $v)
                    {
                        if($i!=0)
                            echo ",";
                        ?> <a href="<?=$v["urlToCategory"]?>" rel="nofollow"><?=$v["NAME"]?></a><?
                        $i++;
                    }
                    ?>
                </noindex>
            </div>
                    <?php
                }
                ?>
			</div>
        </div>
		<?
	}

	if($arResult["NAV_STRING"] <> '')
	{
		echo $arResult["NAV_STRING"];
	}
}
elseif(!empty($arResult["BLOG"]))
{
	echo GetMessage("BLOG_BLOG_BLOG_NO_AVAIBLE_MES");
}
?></div>