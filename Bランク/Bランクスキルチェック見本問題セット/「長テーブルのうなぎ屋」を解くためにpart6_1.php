<?php
    $n = (int) trim(fgets(STDIN));
    [$a, $b] = array_map('intval', explode(" ", trim(fgets(STDIN))));
    $seats = array_map('intval', explode(" ", trim(fgets(STDIN))));

    for ($i = 0; $i < $a; $i++) {
        // 座席番号を0始まりの添字に変換し、末尾を超えたら先頭に戻る
        $index = ($b - 1 + $i) % $n;

        if ($seats[$index] === 1) {
            echo "No\n";
            exit;
        }

        $seats[$index] = 1;
    }

    echo "Yes\n";
    echo implode(" ", $seats) . "\n";
