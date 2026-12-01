<?php
declare(strict_types=1);

$login = "shaumyan";
$part1 = mb_substr(mb_strtoupper($login), 0, 3);
$part2 = rand(100, 999);

$symbols = ["!", "#", "$", "%"];
$part3 = $symbols[array_rand($symbols)];

$password = $part1 . $part2 . $part3;
$passLen = mb_strlen($password);

echo "Пароль: " . $password . PHP_EOL . "Длина пароля: " . $passLen . PHP_EOL;

if ($passLen < 8) {
    $password = str_pad($password, 8, "!");
}

echo "Итоговый пароль: " . mb_substr($password, 0, 2) . str_repeat("*", mb_strlen($password) - 2) . PHP_EOL;