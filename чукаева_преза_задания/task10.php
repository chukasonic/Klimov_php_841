<?php
// Задание 10:
// Напишите сценарий, который каждые 5 секунд перегружает страницу,
// и выводит текущее время при каждой перезагрузке.

$refreshSeconds = 5;
header("Refresh: $refreshSeconds");

date_default_timezone_set('Europe/Moscow');
echo "Страница обновляется каждые $refreshSeconds секунд.<br>";
echo "Текущее время: " . date('H:i:s');
