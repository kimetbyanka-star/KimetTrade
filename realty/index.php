<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

LocalRedirect("/realty/ipoteka/"); die();

$APPLICATION->SetTitle("Анализ недвижимости. Ипотека против вклада. Что выгоднее?");
$APPLICATION->SetPageProperty("description", "Анализ недвижимости. Калькулятор рассчитывающий, что выгоднее: ипотека или копить на вкладе. Сравнение доходности и расходов по ипотеке и вкладу.");
$APPLICATION->SetPageProperty("keywords", "вклад, ипотека, недвижимость, анализ, калькулятор ипотеки, калькулятор вклада, сравнение ипотеки и вклада");

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");