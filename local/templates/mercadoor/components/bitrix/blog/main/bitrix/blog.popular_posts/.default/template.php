<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?

use Kimet\Trade\Helpers\System\DateInterval;

if (!$this->__component->__parent || empty($this->__component->__parent->__name) || $this->__component->__parent->__name != "bitrix:blog"):
	$GLOBALS['APPLICATION']->SetAdditionalCSS('/bitrix/components/bitrix/blog/templates/.default/style.css');
	$GLOBALS['APPLICATION']->SetAdditionalCSS('/bitrix/components/bitrix/blog/templates/.default/themes/blue/style.css');
endif;
?>
<?
if(empty($arResult))
    echo '<div class="alert alert-danger mt-3">'.GetMessage("SONET_BLOG_EMPTY").'</div>';

foreach($arResult as $arPost)
{
    ?>
    <div class="card blog-card mt-3 mb-3">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <?php
                $interval = new DateInterval(new \Bitrix\Main\Type\DateTime($arPost["DATE_PUBLISH"]), new \Bitrix\Main\Type\DateTime());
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
                    if (COption::GetOptionString("blog", "allow_alias", "Y") == "Y" && ($arPost["urlToBlog"] <> '' || $arPost["urlToAuthor"] <> '') && array_key_exists("BLOG_USER_ALIAS", $arPost) && $arPost["BLOG_USER_ALIAS"] <> '')
                        $arTmpUser = array(
                            "NAME" => "",
                            "LAST_NAME" => "",
                            "SECOND_NAME" => "",
                            "LOGIN" => "",
                            "NAME_LIST_FORMATTED" => $arPost["~BLOG_USER_ALIAS"],
                        );
                    elseif ($arPost["urlToBlog"] <> '' || $arPost["urlToAuthor"] <> '')
                        $arTmpUser = array(
                            "NAME" => $arPost["~AUTHOR_NAME"],
                            "LAST_NAME" => $arPost["~AUTHOR_LAST_NAME"],
                            "SECOND_NAME" => $arPost["~AUTHOR_SECOND_NAME"],
                            "LOGIN" => $arPost["~AUTHOR_LOGIN"],
                            "NAME_LIST_FORMATTED" => "",
                        );
                    ?>
                    <?
                    $GLOBALS["APPLICATION"]->IncludeComponent("bitrix:main.user.link",
                        'blog',
                        array(
                            "ID" => $arPost["AUTHOR_ID"],
                            "HTML_ID" => "blog_popular_posts_".$arPost["AUTHOR_ID"],
                            "NAME" => $arTmpUser["NAME"],
                            "LAST_NAME" => $arTmpUser["LAST_NAME"],
                            "SECOND_NAME" => $arTmpUser["SECOND_NAME"],
                            "LOGIN" => $arTmpUser["LOGIN"],
                            "NAME_LIST_FORMATTED" => $arTmpUser["NAME_LIST_FORMATTED"],
                            "USE_THUMBNAIL_LIST" => "Y",
                            "THUMBNAIL_LIST_SIZE" => 20,
                            "PROFILE_URL" => $arPost["urlToAuthor"],
                            "PROFILE_URL_LIST" => $arPost["urlToBlog"],
                            "PATH_TO_SONET_MESSAGES_CHAT" => $arParams["~PATH_TO_MESSAGES_CHAT"],
                            "PATH_TO_VIDEO_CALL" => $arParams["~PATH_TO_VIDEO_CALL"],
                            "DATE_TIME_FORMAT" => $arParams["DATE_TIME_FORMAT"],
                            "SHOW_YEAR" => $arParams["SHOW_YEAR"],
                            "CACHE_TYPE" => $arParams["CACHE_TYPE"],
                            "CACHE_TIME" => $arParams["CACHE_TIME"],
                            "NAME_TEMPLATE" => $arParams["NAME_TEMPLATE"],
                            "SHOW_LOGIN" => $arParams["SHOW_LOGIN"],
                            "PATH_TO_CONPANY_DEPARTMENT" => $arParams["~PATH_TO_CONPANY_DEPARTMENT"],
                            "PATH_TO_SONET_USER_PROFILE" => ($arParams["USE_SOCNET"] == "Y" ? $arParams["~PATH_TO_USER"] : $arParams["~PATH_TO_SONET_USER_PROFILE"]),
                            "INLINE" => "N",
                            "SEO_USER" => $arParams["SEO_USER"],
                        ),
                        false,
                        array("HIDE_ICONS" => "Y")
                    );
                    ?>
                </div>
            </div>
            <div class="mt-2 mb-3 fs-5"><a href="<?=$arPost["urlToPost"]?>"><?echo $arPost["TITLE"]; ?></a></div>
            <div class="card-text"><?=\Kimet\Trade\Helpers\System\InlineWidgetCode::render((string)$arPost["TEXT_FORMATED"])?></div>
            <div class="d-flex gap-3 card-meta">
                <div class="item views">
                    <div class="icon"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16">
                            <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13 13 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5s3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5s-3.879-1.168-5.168-2.457A13 13 0 0 1 1.172 8z"/>
                            <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0"/>
                        </svg></div>
                    <div class="number"><?=$arPost["VIEWS"]?></div>
                </div>
                <div class="item comments">
                    <div class="icon"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-card-list" viewBox="0 0 16 16">
                            <path d="M14.5 3a.5.5 0 0 1 .5.5v9a.5.5 0 0 1-.5.5h-13a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h13zm-13-1A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h13a1.5 1.5 0 0 0 1.5-1.5v-9A1.5 1.5 0 0 0 14.5 2h-13z"/>
                            <path d="M5 8a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7A.5.5 0 0 1 5 8zm0-2.5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5zm0 5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5zm-1-5a.5.5 0 1 1-1 0 .5.5 0 0 1 1 0zM4 8a.5.5 0 1 1-1 0 .5.5 0 0 1 1 0zm0 2.5a.5.5 0 1 1-1 0 .5.5 0 0 1 1 0z"/>
                        </svg></div>
                    <div class="number"><?=$arPost["NUM_COMMENTS"]?></div>
                </div>
                <?if ($arParams["SHOW_RATING"] == "Y"):?>
                    <div class="item votes">
                        <?
                        $APPLICATION->IncludeComponent(
                            "bitrix:rating.vote", $arParams["RATING_TYPE"],
                            Array(
                                "ENTITY_TYPE_ID" => "BLOG_POST",
                                "ENTITY_ID" => $arPost["ID"],
                                "OWNER_ID" => $arPost["AUTHOR_ID"],
                                "USER_VOTE" => $arResult[0]["RATING"][$arPost["ID"]]["USER_VOTE"],
                                "USER_HAS_VOTED" => $arResult[0]["RATING"][$arPost["ID"]]["USER_HAS_VOTED"],
                                "TOTAL_VOTES" => $arResult[0]["RATING"][$arPost["ID"]]["TOTAL_VOTES"],
                                "TOTAL_POSITIVE_VOTES" => $arResult[0]["RATING"][$arPost["ID"]]["TOTAL_POSITIVE_VOTES"],
                                "TOTAL_NEGATIVE_VOTES" => $arResult[0]["RATING"][$arPost["ID"]]["TOTAL_NEGATIVE_VOTES"],
                                "TOTAL_VALUE" => $arResult[0]["RATING"][$arPost["ID"]]["TOTAL_VALUE"],
                                "PATH_TO_USER_PROFILE" => $arParams["~PATH_TO_USER"],
                            ),
                            $component,
                            array("HIDE_ICONS" => "Y")
                        );?>
                    </div>
                <?endif;?>
            </div>
        </div>
    </div>
    <?
}
?>
