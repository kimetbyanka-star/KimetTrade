<?php
exit;
shell_exec('php81 '.$_SERVER["DOCUMENT_ROOT"].'/bitrix/bitrix.php orm:annotate -m all');

?>