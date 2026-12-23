<?php
    $n = (int) trim(fgets(STDIN));
    [$a, $b] = explode(" ", trim(fgets(STDIN)));

    $seats = [];
    for ($i = 0; $i < $a; $i++) {
        // 剰余演算子 % を使うことで、最後の座席から1番に戻れる
        $seats[] = ($b - 1 + $i) % $n + 1;
    }

    echo implode(" ", $seats) . "\n";
