<?php

$review = "Товар ужасный, доставка ужасная!";
$clean = str_replace("ужасн", "отличн", $review);
echo $clean . "<br>";   // "Товар отличный, доставка отличная!"

$card = "4276123456789012";
$masked = str_repeat("*", 12) . mb_substr($card, -4);
echo $masked;   // ************9012