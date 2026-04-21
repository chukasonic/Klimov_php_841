<?php
// Задание 7:
// Создайте массив с элементами Name, Address, Phone, Mail и заполните его.
// С помощью foreach выведите: «элемент: значение».

$contactData = [
    'Name' => 'Ivan Ivanov',
    'Address' => 'Moscow, Lenina 10',
    'Phone' => '+7-900-123-45-67',
    'Mail' => 'ivan@example.com',
];

foreach ($contactData as $fieldName => $fieldValue) {
    echo "$fieldName: $fieldValue<br>";
}
