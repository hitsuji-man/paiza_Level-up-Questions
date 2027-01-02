<?php
    [$n, $k, $m] = array_map('intval', explode(' ', trim(fgets(STDIN))));

    $available = [];
    for ($i = 0; $i < $k; $i++) {
        $available[trim(fgets(STDIN))] = true;
    }

    $players = range(1, $n);
    $turn = 0;
    $last = null;

    for ($i = 0; $i < $m; $i++) {
        $word = trim(fgets(STDIN));
        $valid = isset($available[$word])
            && ($last === null || $word[0] === $last)
            && $word[-1] !== 'z';

        // 違反したときの発言も、以降は使えない。
        unset($available[$word]);

        if ($valid) {
            $last = $word[-1];
            $turn++;
        } else {
            // 脱落者を削除すると、次の人が同じ位置に繰り上がる。
            array_splice($players, $turn, 1);
            $last = null;
        }
        $turn %= count($players);
    }

    echo count($players), PHP_EOL;
    echo implode(PHP_EOL, $players), PHP_EOL;
