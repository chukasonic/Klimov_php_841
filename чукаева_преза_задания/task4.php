<?php
// Задание 4:
// Создайте файл 1-4.php, содержащий 2 переменные с одинаковым типом значений.
// Используя тернарный оператор сравнения, проведите исследование на возвращаемые результаты.

$leftValue = 10;
$rightValue = 20;

$isEqual = ($leftValue == $rightValue) ? 'TRUE' : 'FALSE';
$isGreater = ($leftValue > $rightValue) ? 'TRUE' : 'FALSE';
$isLower = ($leftValue < $rightValue) ? 'TRUE' : 'FALSE';

echo "x == y: $isEqual<br>";
echo "x > y: $isGreater<br>";
echo "x < y: $isLower<br>";
