<?php
$_SERVER["DOCUMENT_ROOT"] = realpath(__DIR__ . '/..');
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use GO\Scheduler;

$scheduler = new Scheduler();

$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/core/robot.errors.alert.php')->at('0 * * * *');

$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/news/robot.tasks.init.php')->at('*/45 * * * *');
$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/news/robot.tasks.estimation.init.php')->at('* * * * *');
$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/news/robot.tasks.estimation.rate.php')->at('*/10 * * * *');

$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/indicators/robot.indicators.recalc.php')->at('0 1 * * *');

$scheduler->run();

//echo $scheduler->getVerboseOutput();