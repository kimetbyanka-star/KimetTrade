<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<div class="body-blog">
    <?$APPLICATION->IncludeComponent(
	"bitrix:blog.menu",
	"",
	Array(
			"BLOG_VAR"				=> $arResult["ALIASES"]["blog"],
			"POST_VAR"				=> $arResult["ALIASES"]["post_id"],
			"USER_VAR"				=> $arResult["ALIASES"]["user_id"],
			"PAGE_VAR"				=> $arResult["ALIASES"]["page"],
			"PATH_TO_BLOG"			=> $arResult["PATH_TO_BLOG"],
			"PATH_TO_USER"			=> $arResult["PATH_TO_USER"],
			"PATH_TO_BLOG_EDIT"		=> $arResult["PATH_TO_BLOG_EDIT"],
			"PATH_TO_BLOG_INDEX"	=> $arResult["PATH_TO_BLOG_INDEX"],
			"PATH_TO_DRAFT"			=> $arResult["PATH_TO_DRAFT"],
			"PATH_TO_POST_EDIT"		=> $arResult["PATH_TO_POST_EDIT"],
			"PATH_TO_USER_FRIENDS"	=> $arResult["PATH_TO_USER_FRIENDS"],
			"PATH_TO_USER_SETTINGS"	=> $arResult["PATH_TO_USER_SETTINGS"],
			"PATH_TO_GROUP_EDIT"	=> $arResult["PATH_TO_GROUP_EDIT"],
			"PATH_TO_CATEGORY_EDIT"	=> $arResult["PATH_TO_CATEGORY_EDIT"],
			"BLOG_URL"				=> $arResult["VARIABLES"]["blog"],
			"SET_NAV_CHAIN"			=> $arResult["SET_NAV_CHAIN"],
			"GROUP_ID" 				=> $arParams["GROUP_ID"],
		),
	$component
);?>
	<?if($USER->IsAuthorized() && CBlog::CanUserCreateBlog($USER->GetID()))
	{
		if(!CBlog::GetByOwnerID($USER->GetID(), $arParams["GROUP_ID"]))
		{
			?>
		<div class="blog-mainpage-create-blog">
		    <a href="<?=$arResult["PATH_TO_NEW_BLOG"]?>" class="btn btn-sm btn-outline-secondary"><?=GetMessage("BLOG_CREATE_BLOG")?></a>
		</div>
			<?
		}
	}

?>
</div>
<script>
function BXBlogTabShow(id, type)
{
	if(type == 'post')
	{
		
		document.getElementById('new-posts').style.display = 'inline';
		document.getElementById('popular-posts').style.display = 'inline';
		document.getElementById('commented-posts').style.display = 'inline';
		
		document.getElementById('new-posts-title').style.display = 'none';
		document.getElementById('popular-posts-title').style.display = 'none';
		document.getElementById('commented-posts-title').style.display = 'none';
		
		document.getElementById('new-posts-content').style.display = 'none';
		document.getElementById('popular-posts-content').style.display = 'none';
		document.getElementById('commented-posts-content').style.display = 'none';

		document.getElementById(id).style.display = 'none';
		document.getElementById(id+'-title').style.display = 'inline';
		document.getElementById(id+'-content').style.display = 'block';
	}
	else if(type == 'blog')
	{
		document.getElementById('new-blogs').style.display = 'inline-block';
		document.getElementById('popular-blogs').style.display = 'inline-block';
		
		document.getElementById('new-blogs-title').style.display = 'none';
		document.getElementById('popular-blogs-title').style.display = 'none';
		
		document.getElementById('new-blogs-content').style.display = 'none';
		document.getElementById('popular-blogs-content').style.display = 'none';

		document.getElementById(id).style.display = 'none';
		document.getElementById(id+'-title').style.display = 'inline-block';
		document.getElementById(id+'-content').style.display = 'block';
	}
	
}
</script>

<div class="row">
    <div class="col-12 col-sm-7 col-md-9 pb-5">

        <!-- Nav tabs -->
        <ul class="nav nav-tabs" id="blogsTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="new-tab" data-bs-toggle="tab" data-bs-target="#new" type="button" role="tab" aria-controls="new" aria-selected="true"><?=GetMessage("BC_NEW_POSTS_MES")?></button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="commented-tab" data-bs-toggle="tab" data-bs-target="#commented" type="button" role="tab" aria-controls="commented" aria-selected="false"><?=GetMessage("BC_COMMENTED_POSTS_MES")?></button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="popular-tab" data-bs-toggle="tab" data-bs-target="#popular" type="button" role="tab" aria-controls="popular" aria-selected="false"><?=GetMessage("BC_POPULAR_POSTS_MES")?></button>
            </li>
        </ul>

        <!-- Tab panes -->
        <div class="tab-content">
            <div class="tab-pane active" id="new" role="tabpanel" aria-labelledby="new-tab">
                <?
                $APPLICATION->IncludeComponent("bitrix:blog.new_posts", ".default", Array(
                    "MESSAGE_COUNT"		=> $arResult["MESSAGE_COUNT_MAIN"],
                    "MESSAGE_LENGTH"	=>	$arResult["MESSAGE_LENGTH"],
                    "PATH_TO_BLOG"		=>	$arResult["PATH_TO_BLOG"],
                    "PATH_TO_POST"		=>	$arResult["PATH_TO_POST"],
                    "PATH_TO_USER"		=>	$arResult["PATH_TO_USER"],
                    "PATH_TO_SMILE"		=>	$arResult["PATH_TO_SMILE"],
                    "CACHE_TYPE"		=>	$arResult["CACHE_TYPE"],
                    "CACHE_TIME"		=>	$arResult["CACHE_TIME"],
                    "BLOG_VAR"			=>	$arResult["ALIASES"]["blog"],
                    "POST_VAR"			=>	$arResult["ALIASES"]["post_id"],
                    "USER_VAR"			=>	$arResult["ALIASES"]["user_id"],
                    "PAGE_VAR"			=>	$arResult["ALIASES"]["page"],
                    "DATE_TIME_FORMAT"	=> $arResult["DATE_TIME_FORMAT"],
                    "GROUP_ID" 			=> $arParams["GROUP_ID"],
                    "SEO_USER"			=> $arParams["SEO_USER"],
                    "NAME_TEMPLATE" => $arParams["NAME_TEMPLATE"],
                    "SHOW_LOGIN" => $arParams["SHOW_LOGIN"],
                    "PATH_TO_CONPANY_DEPARTMENT" => $arParams["PATH_TO_CONPANY_DEPARTMENT"],
                    "PATH_TO_SONET_USER_PROFILE" => $arParams["PATH_TO_SONET_USER_PROFILE"],
                    "PATH_TO_MESSAGES_CHAT" => $arParams["PATH_TO_MESSAGES_CHAT"],
                    "PATH_TO_VIDEO_CALL" => $arParams["PATH_TO_VIDEO_CALL"],
                    "ALLOW_POST_CODE" => $arParams["ALLOW_POST_CODE"],
                    "SHOW_RATING" => $arParams["SHOW_RATING"],
                    "RATING_TYPE" => $arParams["RATING_TYPE"],
                ),
                    $component
                );
                ?>
            </div>
            <div class="tab-pane" id="commented" role="tabpanel" aria-labelledby="commented-tab">
                <?
                $APPLICATION->IncludeComponent("bitrix:blog.commented_posts", ".default", Array(
                    "MESSAGE_COUNT"		=> $arResult["MESSAGE_COUNT_MAIN"],
                    "MESSAGE_LENGTH"	=>	$arResult["MESSAGE_LENGTH"],
                    "PERIOD_DAYS"		=>	$arResult["PERIOD_DAYS"],
                    "PATH_TO_BLOG"		=>	$arResult["PATH_TO_BLOG"],
                    "PATH_TO_POST"		=>	$arResult["PATH_TO_POST"],
                    "PATH_TO_USER"		=>	$arResult["PATH_TO_USER"],
                    "PATH_TO_SMILE"		=>	$arResult["PATH_TO_SMILE"],
                    "CACHE_TYPE"		=>	$arResult["CACHE_TYPE"],
                    "CACHE_TIME"		=>	$arResult["CACHE_TIME"],
                    "BLOG_VAR"			=>	$arResult["ALIASES"]["blog"],
                    "POST_VAR"			=>	$arResult["ALIASES"]["post_id"],
                    "USER_VAR"			=>	$arResult["ALIASES"]["user_id"],
                    "PAGE_VAR"			=>	$arResult["ALIASES"]["page"],
                    "DATE_TIME_FORMAT"	=> $arResult["DATE_TIME_FORMAT"],
                    "GROUP_ID" 			=> $arParams["GROUP_ID"],
                    "SEO_USER"			=> $arParams["SEO_USER"],
                    "NAME_TEMPLATE" => $arParams["NAME_TEMPLATE"],
                    "SHOW_LOGIN" => $arParams["SHOW_LOGIN"],
                    "PATH_TO_CONPANY_DEPARTMENT" => $arParams["PATH_TO_CONPANY_DEPARTMENT"],
                    "PATH_TO_SONET_USER_PROFILE" => $arParams["PATH_TO_SONET_USER_PROFILE"],
                    "PATH_TO_MESSAGES_CHAT" => $arParams["PATH_TO_MESSAGES_CHAT"],
                    "PATH_TO_VIDEO_CALL" => $arParams["PATH_TO_VIDEO_CALL"],
                    "ALLOW_POST_CODE" => $arParams["ALLOW_POST_CODE"],
                    "SHOW_RATING" => $arParams["SHOW_RATING"],
                    "RATING_TYPE" => $arParams["RATING_TYPE"],
                ),
                    $component
                );
                ?>
            </div>
            <div class="tab-pane" id="popular" role="tabpanel" aria-labelledby="popular-tab">
                <?
                $APPLICATION->IncludeComponent("bitrix:blog.popular_posts", ".default", Array(
                    "MESSAGE_COUNT"		=> $arResult["MESSAGE_COUNT_MAIN"],
                    "MESSAGE_LENGTH"	=>	$arResult["MESSAGE_LENGTH"],
                    "PERIOD_DAYS"		=>	$arResult["PERIOD_DAYS"],
                    "PATH_TO_BLOG"		=>	$arResult["PATH_TO_BLOG"],
                    "PATH_TO_POST"		=>	$arResult["PATH_TO_POST"],
                    "PATH_TO_USER"		=>	$arResult["PATH_TO_USER"],
                    "PATH_TO_SMILE"		=>	$arResult["PATH_TO_SMILE"],
                    "CACHE_TYPE"		=>	$arResult["CACHE_TYPE"],
                    "CACHE_TIME"		=>	$arResult["CACHE_TIME"],
                    "BLOG_VAR"			=>	$arResult["ALIASES"]["blog"],
                    "POST_VAR"			=>	$arResult["ALIASES"]["post_id"],
                    "USER_VAR"			=>	$arResult["ALIASES"]["user_id"],
                    "PAGE_VAR"			=>	$arResult["ALIASES"]["page"],
                    "DATE_TIME_FORMAT"	=> $arResult["DATE_TIME_FORMAT"],
                    "GROUP_ID" 			=> $arParams["GROUP_ID"],
                    "SEO_USER"			=> $arParams["SEO_USER"],
                    "NAME_TEMPLATE" => $arParams["NAME_TEMPLATE"],
                    "SHOW_LOGIN" => $arParams["SHOW_LOGIN"],
                    "PATH_TO_CONPANY_DEPARTMENT" => $arParams["PATH_TO_CONPANY_DEPARTMENT"],
                    "PATH_TO_SONET_USER_PROFILE" => $arParams["PATH_TO_SONET_USER_PROFILE"],
                    "PATH_TO_MESSAGES_CHAT" => $arParams["PATH_TO_MESSAGES_CHAT"],
                    "PATH_TO_VIDEO_CALL" => $arParams["PATH_TO_VIDEO_CALL"],
                    "ALLOW_POST_CODE" => $arParams["ALLOW_POST_CODE"],
                    "SHOW_RATING" => $arParams["SHOW_RATING"],
                    "RATING_TYPE" => $arParams["RATING_TYPE"],
                ),
                    $component
                );
                ?>
            </div>
        </div>
	<?
	if($arResult["PATH_TO_HISTORY"] == '')
		$arResult["PATH_TO_HISTORY"] = htmlspecialcharsbx($APPLICATION->GetCurPage()."?".$arResult["ALIASES"]["page"]."=history");
	?>
	<noindex>
	<div style="text-align:right;"><a href="<?=$arResult["PATH_TO_HISTORY"]?>" rel="nofollow"><?=GetMessage("BC_ALL_POSTS")?></a></div>
	</noindex>
	
<?if(empty($arParams["GROUP_ID"]) || (is_array($arParams["GROUP_ID"]) && count($arParams["GROUP_ID"]) > 1))
{
	?>
	<div class="blog-tab-container">
		<div class="blog-tab-left"></div>
		<div class="blog-tab-right"></div>
		<div class="blog-tab">
			<span class="blog-tab-title"><?=GetMessage("BC_GROUPS")?></span>
		</div>	
	</div>
		<div class="blog-tab-content">
			<?
			$APPLICATION->IncludeComponent(
					"bitrix:blog.groups", 
					"", 
					Array(
							"GROUPS_COUNT"	=> 0,
							"COLS_COUNT"	=> 2,
							"GROUP_VAR"		=> $arResult["ALIASES"]["group_id"],
							"PAGE_VAR"		=> $arResult["ALIASES"]["page"],
							"PATH_TO_GROUP"	=> $arResult["PATH_TO_GROUP"],
							"CACHE_TYPE"	=> $arResult["CACHE_TYPE"],
							"CACHE_TIME"	=> $arResult["CACHE_TIME"],
							"GROUP_ID" 			=> $arParams["GROUP_ID"],
						),
					$component 
				);
			?>
		</div>
	<?
}
?>
</div>
    <div class="col-12 col-sm-5 col-md-3">
<?
if(IsModuleInstalled("search")):
?>
    <h3 class="pt-0 mb-1"><?=GetMessage("BC_SEARCH_TAG")?></h3>
	<div class="blog-content mb-3">
		<?
		$APPLICATION->IncludeComponent(
			"bitrix:search.tags.cloud",
			"",
			Array(
				"FONT_MAX" => 18, 
				"FONT_MIN" => 10,
				"COLOR_NEW" => $arParams["COLOR_NEW"],
				"COLOR_OLD" => $arParams["COLOR_OLD"],
				"ANGULARITY" => $arParams["ANGULARITY"], 
				"PERIOD_NEW_TAGS" => $arResult["PERIOD_NEW_TAGS"], 
				"SHOW_CHAIN" => "N", 
				"COLOR_TYPE" => $arParams["COLOR_TYPE"], 
				"WIDTH" => $arParams["WIDTH"], 
				"SEARCH" => "", 
				"TAGS" => "", 
				"SORT" => "NAME", 
				"PAGE_ELEMENTS" => "70", 
				"PERIOD" => $arParams["PERIOD"], 
				"URL_SEARCH" => $arResult["PATH_TO_SEARCH"], 
				"TAGS_INHERIT" => "N", 
				"CHECK_DATES" => "Y", 
				"arrFILTER" => Array("blog"), 
				"CACHE_TYPE" => "A", 
				"CACHE_TIME" => "3600" 
			),
			$component
		);
		?>
	</div>
<?endif?>
    <h3 class="mb-1"><?=GetMessage("BC_NEW_COMMENTS")?></h3>
	<div class="blog-content mb-3">
		<?
		$APPLICATION->IncludeComponent("bitrix:blog.new_comments", ".default", Array(
	"COMMENT_COUNT"		=> $arResult["MESSAGE_COUNT_MAIN"],
	"MESSAGE_LENGTH"	=>	$arResult["MESSAGE_LENGTH"],
	"PATH_TO_BLOG"		=>	$arResult["PATH_TO_BLOG"],
	"PATH_TO_POST"		=>	$arResult["PATH_TO_POST"],
	"PATH_TO_USER"		=>	$arResult["PATH_TO_USER"],
	"PATH_TO_SMILE"		=>	$arResult["PATH_TO_SMILE"],
	"CACHE_TYPE"		=>	$arResult["CACHE_TYPE"],
	"CACHE_TIME"		=>	$arResult["CACHE_TIME"],
	"BLOG_VAR"			=>	$arResult["ALIASES"]["blog"],
	"POST_VAR"			=>	$arResult["ALIASES"]["post_id"],
	"USER_VAR"			=>	$arResult["ALIASES"]["user_id"],
	"PAGE_VAR"			=>	$arResult["ALIASES"]["page"],
	"DATE_TIME_FORMAT"	=> $arResult["DATE_TIME_FORMAT"],
	"GROUP_ID" 			=> $arParams["GROUP_ID"],
	"SEO_USER"			=> $arParams["SEO_USER"],
	"NAME_TEMPLATE" => $arParams["NAME_TEMPLATE"],
	"SHOW_LOGIN" => $arParams["SHOW_LOGIN"],
	"PATH_TO_CONPANY_DEPARTMENT" => $arParams["PATH_TO_CONPANY_DEPARTMENT"],
	"PATH_TO_SONET_USER_PROFILE" => $arParams["PATH_TO_SONET_USER_PROFILE"],
	"PATH_TO_MESSAGES_CHAT" => $arParams["PATH_TO_MESSAGES_CHAT"],
	"PATH_TO_VIDEO_CALL" => $arParams["PATH_TO_VIDEO_CALL"],
	"ALLOW_POST_CODE" => $arParams["ALLOW_POST_CODE"],
	"NO_URL_IN_COMMENTS" => $arParams["NO_URL_IN_COMMENTS"],
	"NO_URL_IN_COMMENTS_AUTHORITY" => $arParams["NO_URL_IN_COMMENTS_AUTHORITY"],
	"SHOW_RATING" => $arParams["SHOW_RATING"],
	),
	$component 
);
		?>
	</div>
    <h3 class="mb-1"><?=GetMessage("BC_NEW_BLOGS")?></h3>
    <div class="blog-content mb-3">
        <?
        $APPLICATION->IncludeComponent(
            "bitrix:blog.new_blogs",
            "",
            Array(
                "BLOG_COUNT"	=> $arResult["BLOG_COUNT_MAIN"],
                "BLOG_VAR"		=> $arResult["ALIASES"]["blog"],
                "USER_VAR"		=> $arResult["ALIASES"]["user_id"],
                "PAGE_VAR"		=> $arResult["ALIASES"]["page"],
                "PATH_TO_BLOG"	=> $arResult["PATH_TO_BLOG"],
                "PATH_TO_USER"	=> $arResult["PATH_TO_USER"],
                "CACHE_TYPE"	=> $arResult["CACHE_TYPE"],
                "CACHE_TIME"	=> $arResult["CACHE_TIME"],
                "GROUP_ID" 			=> $arParams["GROUP_ID"],
                "SEO_USER"			=> $arParams["SEO_USER"],
                "NAME_TEMPLATE" => $arParams["NAME_TEMPLATE"],
                "SHOW_LOGIN" => $arParams["SHOW_LOGIN"],
                "PATH_TO_CONPANY_DEPARTMENT" => $arParams["PATH_TO_CONPANY_DEPARTMENT"],
                "PATH_TO_SONET_USER_PROFILE" => $arParams["PATH_TO_SONET_USER_PROFILE"],
                "PATH_TO_MESSAGES_CHAT" => $arParams["PATH_TO_MESSAGES_CHAT"],
                "PATH_TO_VIDEO_CALL" => $arParams["PATH_TO_VIDEO_CALL"],
            ),
            $component
        );
        ?>
    </div>
    <h3 class="mb-1"><?=GetMessage("BC_POPULAR_BLOGS")?></h3>
    <div class="blog-content mb-3">
        <?
        $APPLICATION->IncludeComponent(
            "bitrix:blog.popular_blogs",
            "",
            Array(
                "BLOG_COUNT"	=> $arResult["BLOG_COUNT_MAIN"],
                "PERIOD_DAYS"	=>	$arResult["PERIOD_DAYS"],
                "BLOG_VAR"		=> $arResult["ALIASES"]["blog"],
                "USER_VAR"		=> $arResult["ALIASES"]["user_id"],
                "PAGE_VAR"		=> $arResult["ALIASES"]["page"],
                "PATH_TO_BLOG"	=> $arResult["PATH_TO_BLOG"],
                "PATH_TO_USER"	=> $arResult["PATH_TO_USER"],
                "CACHE_TYPE"	=> $arResult["CACHE_TYPE"],
                "CACHE_TIME"	=> $arResult["CACHE_TIME"],
                "GROUP_ID"		=> $arParams["GROUP_ID"],
                "SEO_USER"		=> $arParams["SEO_USER"],
                "NAME_TEMPLATE" => $arParams["NAME_TEMPLATE"],
                "SHOW_LOGIN" => $arParams["SHOW_LOGIN"],
                "PATH_TO_CONPANY_DEPARTMENT" => $arParams["PATH_TO_CONPANY_DEPARTMENT"],
                "PATH_TO_SONET_USER_PROFILE" => $arParams["PATH_TO_SONET_USER_PROFILE"],
                "PATH_TO_MESSAGES_CHAT" => $arParams["PATH_TO_MESSAGES_CHAT"],
                "PATH_TO_VIDEO_CALL" => $arParams["PATH_TO_VIDEO_CALL"],
            ),
            $component
        );
        ?>
    </div>
	<?
	//if((!is_array($arParams["GROUP_ID"]) && IntVal($arParams["GROUP_ID"]) > 0) || (is_array($arParams["GROUP_ID"]) && count($arParams["GROUP_ID"]) == 1))
	//{
		if($arResult["PATH_TO_GROUP"] == '')
			$arResult["PATH_TO_GROUP"] = htmlspecialcharsbx($APPLICATION->GetCurPage()."?".$arResult["ALIASES"]["page"]."=group&".$arResult["ALIASES"]["group_id"]."=#group_id#");
		?>
		
		<div style="text-align:right;"><a href="<?=CComponentEngine::MakePathFromTemplate($arResult["PATH_TO_GROUP"], array("group_id" => "all"))?>"><?=GetMessage("BC_ALL_BLOGS")?></a></div>
		<?
	//}
	?>

	</div>
</div>

<?
if($arResult["SET_TITLE"]=="Y")
	$APPLICATION->SetTitle(GetMessage("BLOG_TITLE"));
?>