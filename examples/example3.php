<?php

$marks = [5, 4, 3, 5, 2, 4, 5, 3, 4];

$count = count($marks);
$avg = array_sum($marks) / $count;

echo "Оценок: $count<br>";
echo "Средний балл: " . round($avg, 2) . "<br>";
echo "Лучшая: " . max($marks) . ", худшая: " . min($marks) . "<br>";

if (in_array(2, $marks)) {
    echo "В классе есть двойки!<br>";
}

rsort($marks);
echo "По убыванию: " . implode(", ", $marks);