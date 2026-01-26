<?php
exit;
$_SERVER["DOCUMENT_ROOT"] = '/home/bitrix/ext_www/trade.bigorent.ru';
$url = $_SERVER["DOCUMENT_ROOT"].'/bitrix/bitrix.php orm:annotate';
$env = [
    'REQUEST_METHOD' => 'GET',
    'SCRIPT_FILENAME' => $url,
];

$service_port = 9000;
$address = 'unix:///var/run/php810.socket';

$socket = stream_socket_client($address, $errno, $errst);
//ОТКРЫТИЕ СОЕДИНЕНИЯ
//запрос на начало сессии с php-fpm
//параметры в пордке следования версия, тип записи (что эта запись будет делать), id запроса, длинна тела записи, длинна данных для выравнивания
fwrite($socket, pack('CCnnCx', 1, 1, 1, 8, 0));

//тело записи для открытия соединения
//параметры роль, флаг управляющий закрытыием соединения
fwrite($socket, pack('nCxxxxx', 1, 0));

$keyValueFcgiString = '';

foreach ($env as $key => $value) {
//длинна разных по длинне значений кодируется по разному
//если меньше 128 байт то одним байтом если больше то четырьмя
    $keyLen = strlen($key);
    $lenKeyChar = $keyLen < 128 ? chr($keyLen) : pack('N', $keyLen);

    $valLen = strlen($value);
    $valLenChar = $valLen < 128 ? chr($valLen) : pack('N', $valLen);

    $keyValueFcgiString .= $lenKeyChar . $valLenChar . $key . $value;
}

//следующая запись, тут уже будем передавать в php-fpm параметры в каком окружении и какой скрипт мы хотим запустить
//из особенностей опишу параметры которые передаю
//1-версия (по старому), 4-тип записи (новое, означает передачу пар имя-значение FCGI_PARAMS), id запроса (тот же), длинна тела записи (длинна моих пар ключ-значение), длинна данных для выравнивания
fwrite($socket, pack('CCnnCx', 1, 4, 1, strlen($keyValueFcgiString), 0));

//отправляем пары ключ значение на сервер
fwrite($socket, $keyValueFcgiString);

//финишируем запрос
fwrite($socket, pack('CCnnCx', 1, 4, 1, 0, 0));

$buf = '';
$arrData = [];
$len = 8;

while ($len) {
    fread($socket, $buf, 1, MSG_WAITALL); //получаем данные по 1 байту и пишем их в массив
    $arrData[] = $buf;
    $len--;
}
var_dump($arrData); exit;
//интерпритируем заголовок в соответствии с форматом 'CCnnCx'
$protocol = unpack('C', $arrData[0]);
$type = unpack('C', $arrData[1]);
$id = unpack('n', $arrData[2] . $arrData[3]);
$dataLen = unpack('n', $arrData[4] . $arrData[5])[1]; //длинна данных в ответе, их нам надо будет получить после заголовка (unpack возвращает массив, по этому там индекс)
$foo = unpack('C', $arrData[6]);

$buf2 = '';
$result = [];

while ($dataLen) {
    fread($socket, $buf2, 1, MSG_WAITALL);
    $result[] = $buf2;
    $dataLen--;
}

var_dump(implode('', $result)); //тут будет то что отдас искомый скрипт

socket_close($socket);