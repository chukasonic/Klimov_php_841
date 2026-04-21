<?php
// Задание 9:
// С помощью cookie реализуйте запоминание количества посещений страницы пользователем.

$visitCount = isset($_COOKIE['visits']) ? (int)$_COOKIE['visits'] : 0;
$visitCount++;

setcookie('visits', (string)$visitCount, time() + 3600 * 24 * 30);

echo "Количество посещений: $visitCount";
