<?php
declare(strict_types=1);

$rub = 15000;
$usdRate = 92.5;
$eurRate = 99.8;
$fee = 0.02;


$availableUsd = round($rub / $usdRate, 2);
$availableEur = round($rub / $eurRate, 2);

$usdAfterFee = round($availableUsd - ($availableUsd * $fee), 2);
$eurAfterFee = round($availableEur - ($availableEur * $fee), 2);

if ($usdAfterFee < 100 || $eurAfterFee < 100) {
    echo "Сумма слишком мала для обмена" . PHP_EOL;
} else {
    echo "$rub руб. = $usdAfterFee долларов (с учётом комиссии)" . PHP_EOL;
    echo "$rub руб. = $eurAfterFee евро (с учётом комиссии)" . PHP_EOL;
}
