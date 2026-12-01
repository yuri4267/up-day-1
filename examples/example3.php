<?php
$points = 95;   // баллы студента за тест

if ($points >= 90) {
    $grade = "5 (отлично)";
} elseif ($points >= 75) {
    $grade = "4 (хорошо)";
} elseif ($points >= 50) {
    $grade = "3 (удовлетворительно)";
} else {
    $grade = "2 (неудовлетворительно)";
}

echo "Баллы: $points. Оценка: $grade";