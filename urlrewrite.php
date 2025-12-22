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
    2 =>
        array (
            'CONDITION' => '#^/blog/#',
            'RULE' => '',
            'ID' => 'bitrix:blog',
            'PATH' => '/blog/index.php',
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
);
