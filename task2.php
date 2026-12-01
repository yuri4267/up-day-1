<?php
declare(strict_types=1);

$fizzCount = 0;
for ($i = 1; $i <= 30; $i++) {
    if ($i % 3 === 0 && $i % 5 === 0) {
        echo "FizzBuzz" . PHP_EOL;
    } elseif ($i % 3 === 0) {
        echo "Fizz" . PHP_EOL;
        $fizzCount++;
    } elseif ($i % 5 === 0) {
        echo "Buzz" . PHP_EOL;
    } else {
        echo $i % 2 === 0 ? "$i (четное)" . PHP_EOL : "$i (нечетное)" . PHP_EOL;
    }
}

echo "Счетчик Fizz: $fizzCount" . PHP_EOL;