<?php
$dice = rand(1, 6);                    // случайное число от 1 до 6
echo "На кубике выпало: $dice<br>";

$price = 199.99;
echo "Округление: " . round($price) . "<br>";      // 200
echo "Вверх: " . ceil($price) . ", вниз: " . floor($price) . "<br>";

echo "Сегодня: " . date("d.m.Y") . "<br>";
echo "Время: " . date("H:i") . "<br>";

// Собственная функция: объявляем один раз — вызываем много раз
function square($x) {
    return $x * $x;
}
echo "Квадрат 9: " . square(9);