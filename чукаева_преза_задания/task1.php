<?php
// Задание 1:
// Создайте файл 1-1.php, содержащий 5 разных переменных, присвойте значения разного типа,
// и с помощью gettype() выведите тип каждой переменной.

$valueInt = 42;
$valueFloat = 3.14;
$valueString = "PHP";
$valueBool = true;
$valueArray = [1, 2, 3];

echo "varInt: " . gettype($valueInt) . "<br>";
echo "varFloat: " . gettype($valueFloat) . "<br>";
echo "varString: " . gettype($valueString) . "<br>";
echo "varBool: " . gettype($valueBool) . "<br>";
echo "varArray: " . gettype($valueArray) . "<br>";
