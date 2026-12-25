<?php
    [$n, $m] = array_map('intval', explode(" ", trim(fgets(STDIN))));

    for ($i = 0; $i < $m; $i++) {
        [$a, $b] = array_map('intval', explode(" ", trim(fgets(STDIN))));

        $seats = [];
        for ($j = 0; $j < $a; $j++) {
            // 最後の座席を超えたら1番に戻る
            $seats[] = ($b - 1 + $j) % $n + 1;
        }

        echo implode(" ", $seats) . "\n";
    }
