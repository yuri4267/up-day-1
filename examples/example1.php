<?php
$name = "  иВАН пЕТРОВ  ";

$name = trim($name);                       // убрали пробелы: "иВАН пЕТРОВ"
$name = mb_strtolower($name);             // "иван петров"
$name = mb_convert_case($name, MB_CASE_TITLE); // "Иван Петров"

echo "Имя: $name<br>";
echo "Длина имени: " . mb_strlen($name) . " символов<br>";
echo "Инициалы: " . mb_substr($name, 0, 1) . ".";