<?php
// Задание 6:
// Используя циклы, сформируйте массив четных чисел от 1 до 100.
// При выводе исключите числа, которые не делятся на 5.

$valuebersEven = [];
for ($counter = 1; $counter <= 100; $counter++) {
    if ($counter % 2 === 0) {
        $valuebersEven[] = $counter;
    }
}

echo "Четные числа, делящиеся на 5:<br>";
foreach ($valuebersEven as $value) {
    if ($value % 5 !== 0) {
        continue;
    }
    echo $value . "<br>";
}
