<?php
    $n = (int) trim(fgets(STDIN));
    [$a, $b] = array_map('intval', explode(" ", trim(fgets(STDIN))));
    $table = array_map('intval', explode(" ", trim(fgets(STDIN))));

    for ($i = $b; $i < $b + $a; $i++) {
        // 最後の座席を超えたら1番に戻る
        if ($i > $n) {
            $pos = $i - $n;
        } else {
            $pos = $i;
        }

        // 座席番号は1始まり、配列の添字は0始まり
        if ($table[$pos - 1] === 1) {
            echo "No\n";
            exit;
        } else {
            $table[$pos - 1] = 1;
        }
    }

    echo "Yes\n";
    for ($i = 0; $i < $n; $i++) {
        if ($i > 0) {
            echo " ";
        }
        echo $table[$i];
    }
    echo "\n";
