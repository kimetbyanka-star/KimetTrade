<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
header( "Content-Type: text/xml; charset=utf-8" );

CModule::IncludeModule("blog");

?>
<?=('<?xml version="1.0" encoding="UTF-8"?>')?>
<urlset xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <?php
    $arPosts = [];
    $SORT = ["DATE_PUBLISH" => "ASC", "NAME" => "ASC"];
    $arFilter = [
            "PUBLISH_STATUS" => 'P'
    ];
    $dbPosts = \CBlogPost::GetList(
            $SORT,
            $arFilter
    );

    $blogIds = [];
    while ($arPost = $dbPosts->Fetch()) {

        $blogIds[$arPost["BLOG_ID"]] = $arPost["BLOG_ID"];
        $arPosts[] = $arPost;
    }

    $arBlogs = [];
    $dbBlogs = \CBlog::GetList(
            [],
            ["ID" => $blogIds]
    );
    while ($arBlog = $dbBlogs->Fetch()) $arBlogs[$arBlog["ID"]] = $arBlog;

    ?>
    <?php foreach($arPosts as $arPost) {

        $arBlog = $arBlogs[$arPost["BLOG_ID"]];
        $date = new \Bitrix\Main\Type\DateTime($arPost["DATE_PUBLISH"], "d.m.Y H:i:s");
        $arBlogs[$arPost["BLOG_ID"]]["DATETIME"] = $date;
        ?>
    <url>
        <loc>https://mercadoor.ru/blog/<?=$arBlog["URL"]?>/<?=$arPost["CODE"]?>/</loc>
        <lastmod><?=$date->format("Y-m-d\TH:i:00+03:00")?></lastmod>
    </url>
    <?php } ?>
    <?php foreach($arBlogs as $arBlog) { ?>
    <url>
        <loc>https://mercadoor.ru/blog/<?=$arBlog["URL"]?>/</loc>
        <lastmod><?=$arBlog["DATETIME"]->format("Y-m-d\TH:i:00+03:00")?></lastmod>
    </url>
    <?php } ?>
</urlset>
