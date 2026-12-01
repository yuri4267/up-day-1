<?php
$price = 250;      // цена одного тетрадного блока, руб.
$count = 7;        // количество

$total     = $price * $count;        // итоговая сумма
$discount  = $total * 0.10;          // скидка 10%
$toPay     = $total - $discount;    // к оплате

echo "Сумма: $total руб.<br>";
echo "Скидка: $discount руб.<br>";
echo "К оплате: $toPay руб.<br>";
echo "Остаток от деления 7 на 3: " . (7 % 3);