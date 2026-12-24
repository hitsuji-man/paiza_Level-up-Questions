<?php
    $n = (int) trim(fgets(STDIN));
    [$a, $b] = array_map('intval', explode(" ", trim(fgets(STDIN))));

    for ($i = $b; $i < $b + $a; $i++) {
        // 2人目以降は座席番号の前に空白を入れる
        if ($i > $b) {
            echo " ";
        }

        // 最後の座席を超えたら1番に戻る
        if ($i > $n) {
            echo $i - $n;
        } else {
            echo $i;
        }
    }

    echo "\n";