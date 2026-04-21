<?php
// Задание 11:
// Создайте сценарий базовой аутентификации.
// Сценарий должен проверять учетные данные и принимать решение о допуске / недопуске.

$authUser = 'admin';
$authPass = 'megapass';

$inputUser = $_SERVER['PHP_AUTH_USER'] ?? null;
$inputPass = $_SERVER['PHP_AUTH_PW'] ?? null;

if ($inputUser !== $authUser || $inputPass !== $authPass) {
    header('WWW-Authenticate: Basic realm="Protected Area"');
    header('HTTP/1.0 401 Unauthorized');
    echo 'Доступ запрещен';
    exit;
}

echo "Добро пожаловать, $inputUser!";
