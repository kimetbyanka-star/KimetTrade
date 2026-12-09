<?php
$arUrlRewrite=array (
    0 =>
        array (
            'CONDITION' => '#^/prices/basket/(.*)/#',
            'RULE' => 'code=$1',
            'ID' => NULL,
            'PATH' => '/prices/basket/index.php',
            'SORT' => 100,
        ),
    1 =>
        array (
            'CONDITION' => '#^/fonds/ticker/(.*)/#',
            'RULE' => 'code=$1',
            'ID' => NULL,
            'PATH' => '/fonds/ticker/index.php',
            'SORT' => 200,
        ),
    2 =>
        array (
            'CONDITION' => '#^/blog/#',
            'RULE' => '',
            'ID' => 'bitrix:blog',
            'PATH' => '/blog/index.php',
            'SORT' => 300,
        ),
    3 =>
        array (
            'CONDITION' => '#^/crypto/ticker/(.*)/#',
            'RULE' => 'code=$1',
            'ID' => NULL,
            'PATH' => '/crypto/ticker/index.php',
            'SORT' => 400,
        ),
    4 =>
        array (
            'CONDITION' => '#^/realty/sales/(.*)/(.*)/object/(.*)/#',
            'RULE' => 'region=$1&city=$2&object=$3',
            'ID' => NULL,
            'PATH' => '/realty/sales/object/index.php',
            'SORT' => 500,
        ),
    5 =>
        array (
            'CONDITION' => '#^/realty/sales/(.*)/(.*)/nav/(.*)/#',
            'RULE' => 'region=$1&city=$2',
            'ID' => NULL,
            'PATH' => '/realty/sales/index.php',
            'SORT' => 500,
        ),
    6 =>
        array (
            'CONDITION' => '#^/realty/sales/(.*)/(.*)/#',
            'RULE' => 'region=$1&city=$2',
            'ID' => NULL,
            'PATH' => '/realty/sales/index.php',
            'SORT' => 500,
        ),
    7 =>
        array (
            'CONDITION' => '#^/content/reviews/#',
            'RULE' => '',
            'ID' => 'bitrix:news',
            'PATH' => '/content/reviews/index.php',
            'SORT' => 500,
        ),
    8 =>
        array (
            'CONDITION' => '#^/bonds/(.*)/ticker/(.*)/#',
            'RULE' => 'section=$1&code=$2',
            'ID' => NULL,
            'PATH' => '/bonds/ticker/index.php',
            'SORT' => 600,
        ),
    9 =>
        array (
            'CONDITION' => '#^/bonds/(.*)/#',
            'RULE' => 'section=$1',
            'ID' => NULL,
            'PATH' => '/bonds/index.php',
            'SORT' => 700,
        ),
    10 =>
        array (
            'CONDITION' => '#^/content/ideas/#',
            'RULE' => '',
            'ID' => 'bitrix:news',
            'PATH' => '/content/ideas/index.php',
            'SORT' => 500,
        ),

);
