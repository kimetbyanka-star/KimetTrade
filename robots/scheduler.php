<?php
$_SERVER["DOCUMENT_ROOT"] = realpath(__DIR__ . '/..');
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use GO\Scheduler;

$scheduler = new Scheduler();

//$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/core/robot.errors.alert.php')->at('0 * * * *');

$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/news/robot.tasks.init.php')->at('*/45 * * * *');
$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/news/robot.tasks.estimation.init.php')->at('* * * * *');
$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/news/robot.tasks.estimation.rate.php')->at('*/2 * * * *');

$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/interfax/robot.tasks.init.php')->at('*/30 * * * *');

$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/indicators/robot.indicators.recalc.php')->at('* * * * *');

$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/products/robot.products.prices.reload.php')->at('*/6 * * * *');

$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/moex/history.daily.3months.php')->at('0 7 * * *');

//$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/exmo/history.daily.60frames.m5.php')->at('* * * * *');
//$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/exmo/history.daily.60frames.m15.php')->at('*/4 * * * *');
//$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/exmo/history.daily.60frames.m30.php')->at('*/9 * * * *');
//$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/exmo/history.daily.60frames.m60.php')->at('*/19 * * * *');
//$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/exmo/history.daily.60frames.m120.php')->at('0 * * * *');
//$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/exmo/history.daily.60frames.m240.php')->at('0 * * * *');
//$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/exmo/history.daily.60frames.d.php')->at('0 * * * *');
//$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/exmo/history.daily.60frames.w.php')->at('0 * * * *');
//$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/exmo/history.daily.60frames.m.php')->at('0 * * * *');

$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/system/robot.system.clear.php')->at('*/30 * * * *');
$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/system/robot.system.candles.cache.php')->at('* * * * *');
$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/moex/moex.reload.bonds.php')->at('0 */1 * * *');

//$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/tbank/history.60frames.m5.php')->at('* * * * *');
//$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/tbank/history.60frames.m15.php')->at('*/4 * * * *');
//$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/tbank/history.60frames.m30.php')->at('*/9 * * * *');
//$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/tbank/history.60frames.m60.php')->at('*/19 * * * *');
//$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/tbank/history.60frames.m120.php')->at('0 * * * *');
//$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/tbank/history.60frames.m240.php')->at('0 * * * *');
//$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/tbank/history.60frames.d.php')->at('0 * * * *');
//$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/tbank/history.60frames.w.php')->at('0 * * * *');
//$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/tbank/history.60frames.m.php')->at('0 * * * *');

$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/stats/cbr.avg.proc.stav.php')->at('0 0 * * *');
$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/stats/cbr.inflation.php')->at('0 0 * * *');
$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/stats/realty.stats.php')->at('0 0 1 * *');

$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/realty/realty.similar.objects.php')->at('0 0 2 * *');

$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/system/robot.system.remove.files.php')->at('0 0 * * *');

$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/realty/realty.resort.php')->at('0 */8 * * *');

$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/realty/realty.subscribe.php')->at('*/8 * * * *');

$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/realty/realty.ai.rate.php')->at('*/30 * * * *');
$scheduler->php($_SERVER['DOCUMENT_ROOT'].'/robots/news/robot.ai.news.day.php')->at('0 8-21 * * *');

$scheduler->run();

echo $scheduler->getVerboseOutput();