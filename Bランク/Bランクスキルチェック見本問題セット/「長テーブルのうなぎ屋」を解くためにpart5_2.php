<?php
    [$n, $m] = array_map('intval', explode(" ", trim(fgets(STDIN))));

    for ($i = 0; $i < $m; $i++) {
        [$a, $b] = array_map('intval', explode(" ", trim(fgets(STDIN))));

        for ($j = $b; $j < $b + $a; $j++) {
            // 2人目以降は座席番号の前に空白を入れる
            if ($j > $b) {
                echo " ";
            }

            // 最後の座席を超えたら1番に戻る
            if ($j > $n) {
                echo $j - $n;
            } else {
                echo $j;
            }
        }

        echo "\n";
    }
