<?php
declare(strict_types=1);

function formatPrice(int|float $price): string
{
    return "$price руб.";
}

$data = "молоко:80, хлеб:45, сыр:320, яблоки:150, кофе:540";
foreach (explode(",", $data) as $item) {
    $parts = explode(":", trim($item));
    $names[] = $parts[0];
    $prices[] = (int)$parts[1];
}

$maxIdx = array_search(max($prices), $prices);
$minIdx = array_search(min($prices), $prices);

echo "Общая сумма: " . formatPrice(array_sum($prices)) . PHP_EOL;
echo "Самый дорогой товар: " . $names[$maxIdx] . " " . formatPrice($prices[$maxIdx]) . PHP_EOL;
echo "Самый дешевый товар: " . $names[$minIdx] . " " . formatPrice($prices[$minIdx]) . PHP_EOL;
echo "Средняя цена: " . formatPrice(round(array_sum($prices) / count($prices))) . PHP_EOL;

sort($names);
echo "Список товаров: " . implode(", ", $names) . PHP_EOL;