<?php
    [$n, $m] = explode(" ", trim(fgets(STDIN)));
    $occupied = array_fill(0, $n, false);
    $total = 0;

    for ($i = 0; $i < $m; $i++) {
        [$a, $b] = explode(" ", trim(fgets(STDIN)));
        $seats = [];

        for ($j = 0; $j < $a; $j++) {
            // 座席番号を0始まりに変換し、最後の席の次は先頭に戻る。
            $seat = ($b - 1 + $j) % $n;
            if ($occupied[$seat]) {
                continue 2;
            }
            $seats[] = $seat;
        }

        // 全員分の空席を確認できたら、まとめて着席する。
        foreach ($seats as $seat) {
            $occupied[$seat] = true;
        }
        $total += $a;
    }

    echo $total . "\n";
