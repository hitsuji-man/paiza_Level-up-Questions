<?php
    [$n, $k, $m] = array_map('intval', explode(' ', trim(fgets(STDIN))));

    $words = [];
    for ($i = 0; $i < $k; $i++) {
        $words[trim(fgets(STDIN))] = true;
    }

    $alive = array_fill(0, $n, true);
    $aliveCount = $n;
    $bef = '';
    $player = 0;

    for ($i = 0; $i < $m; $i++) {
        // 脱落した人を飛ばす
        while (!$alive[$player]) {
            $player = ($player + 1) % $n;
        }

        $s = trim(fgets(STDIN));
        $violateRule13 = !isset($words[$s]);
        $violateRule2 = $bef !== '' && $bef[-1] !== $s[0];
        $violateRule4 = $s[-1] === 'z';

        if ($violateRule13 || $violateRule2 || $violateRule4) {
            $alive[$player] = false;
            $aliveCount--;
            $bef = '';
        } else {
            // 正しく発言できた単語だけを使用済みにする
            unset($words[$s]);
            $bef = $s;
        }

        $player = ($player + 1) % $n;
    }

    echo $aliveCount, PHP_EOL;
    foreach ($alive as $index => $isAlive) {
        if ($isAlive) {
            echo $index + 1, PHP_EOL;
        }
    }
