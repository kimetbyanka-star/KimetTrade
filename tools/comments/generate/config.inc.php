<?php

global $arConfig;

$lastMonth = new \Bitrix\Main\Type\DateTime();
$lastMonth->add('-1 month');

$lastWeek = new \Bitrix\Main\Type\DateTime();
$lastWeek->add('-7 days');

$arConfig = [
    "entityTypes" => [
        "iblock-element:realty-objects" => [
            "id" => "iblock-element:realty-objects",
            "entityType" => "iblock-element",
            "class" => \Bitrix\Iblock\Elements\ElementRealtyObjectsTable::class,
            "name" => "Объекты недвижимости",
            "select" => ["ID", "NAME", "DETAIL_TEXT"],
            "filter" => [
                "ACTIVE" => "Y",
                'STATUS.VALUE' => 2056,
            ],
            "getUrl" => function($id) {
                $dbElement = CIBlockElement::GetByID($id);
                if ($arElement = $dbElement->GetNext()) return $arElement['DETAIL_PAGE_URL'];
                return null;
            },
            "getContent" => function($item) {
                return $item['DETAIL_TEXT'];
            },
            "getPrompt" => function($url, $name, $content, $style, $styleDescription) {
                return "Придумай комментарий объекты недвижимости \"".$name."\" по ссылке ".$url.".\n".
                    "Комментарий должен быть написан в стиле: ".$style.".\n".
                    "Подробное описание стиля: \n".$styleDescription."\n".
                    "Добавь в ответ немного синтаксических и грамматических ошибок, чтобы комментарий выглядел естественно.\n".
                    "Никогда не делай весь комментарий заглавными буквами для стиля эмоционал, только небольшую часть.\n".
                    "Комментарий в пределах 100 слов. Стиль более разговорный.";
            }
        ],
        "iblock-element:market-reviews" => [
            "id" => "iblock-element:market-reviews",
            "entityType" => "iblock-element",
            "class" => \Bitrix\Iblock\Elements\ElementMarketReviewsTable::class,
            "name" => "Обзоры рынка",
            "select" => ["ID", "NAME", "DETAIL_TEXT"],
            "filter" => [
                "ACTIVE" => "Y",
                '>=DATE_CREATE' => $lastWeek
            ],
            "getUrl" => function($id) {
                $dbElement = CIBlockElement::GetByID($id);
                if ($arElement = $dbElement->GetNext()) return $arElement['DETAIL_PAGE_URL'];
                return null;
            },
            "getContent" => function($item) {
                return $item['DETAIL_TEXT'];
            },
            "getPrompt" => function($url, $name, $content, $style, $styleDescription) {
                return "Придумай комментарий к обзору рынка \"".$name."\" по ссылке ".$url.".\n".
                    "Содержание обзора: ".strip_tags($content)."\n".
                    "Комментарий должен быть написан в стиле: ".$style.".\n".
                    "Подробное описание стиля: \n".$styleDescription."\n".
                    "Добавь в ответ немного синтаксических и грамматических ошибок, чтобы комментарий выглядел естественно.\n".
                    "Никогда не делай весь комментарий заглавными буквами для стиля эмоционал, только небольшую часть.\n".
                    "Комментарий в пределах 100 слов. Стиль более разговорный.";
            }
        ],
        /*"iblock-element:tickers" => [
            "id" => "iblock-element:tickers",
            "class" => \Bitrix\Iblock\Elements\ElementTickersTable::class,
            "name" => "Тикеры",
            "filter" => [
                "ACTIVE" => "Y"
            ]
        ],
        "iblock-element:indicators" => [
            "id" => "iblock-element:indicators",
            "class" => \Bitrix\Iblock\Elements\ElementIndicatorsTable::class,
            "name" => "Индикаторы",
            "filter" => [
                "ACTIVE" => "Y"
            ]
        ],
        "iblock-element:indicator-variants" => [
            "id" => "iblock-element:indicator-variants",
            "class" => \Bitrix\Iblock\Elements\ElementIndicatorVariantsTable::class,
            "name" => "Варианты индикаторов",
            "filter" => [
                "ACTIVE" => "Y"
            ]
        ],
        "blogs" => [
            "id" => "blogs",
            "class" => \Bitrix\Blog\Item\Post::class,
            "name" => "Блоги",
            "filter" => [
                "ACTIVE" => "Y"
            ]
        ]*/
    ]
];
