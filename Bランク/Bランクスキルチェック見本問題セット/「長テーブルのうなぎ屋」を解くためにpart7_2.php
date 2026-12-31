<?php
    [$n, $m] = fscanf(STDIN, "%d %d");

    $vacant = array_fill(0, $n, true);

    for ($group = 0; $group < $m; $group++) {
        [$a, $b] = fscanf(STDIN, "%d %d");

        // 座席番号 n は添字 0 に対応し、その次は添字 1 に戻る。
        $canSit = true;
        for ($i = $b; $i < $b + $a; $i++) {
            if (!$vacant[$i % $n]) {
                $canSit = false;
                break;
            }
        }

        if (!$canSit) {
            continue;
        }

        // 全員分の空席がある場合だけ、座席を使用済みにする。
        for ($i = $b; $i < $b + $a; $i++) {
            $vacant[$i % $n] = false;
        }
    }

    $ans = 0;
    foreach ($vacant as $isVacant) {
        if (!$isVacant) {
            $ans++;
        }
    }

    echo $ans . "\n";
