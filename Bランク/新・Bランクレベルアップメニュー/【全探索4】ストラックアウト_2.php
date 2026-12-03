<?php

function search(array $order, int &$maxBonus, array $bingoPairs, array $bonuses): void
{
    if (count($order) === 9) {
        $opened = array_fill(1, 9, false);
        $totalBonus = 0;
        foreach ($order as $panel) {
            $newBingos = 0;
            // 今回のパネルと同じ列にある、残り2枚の状態を調べる。
            foreach ($bingoPairs[$panel] as [$first, $second]) {
                if ($opened[$first] && $opened[$second]) {
                    $newBingos++;
                }
            }
            $totalBonus += $bonuses[$panel][$newBingos];
            $opened[$panel] = true;
        }
        $maxBonus = max($maxBonus, $totalBonus);
        return;
    }

    for ($panel = 1; $panel <= 9; $panel++) {
        if (in_array($panel, $order, true)) {
            continue;
        }
        $order[] = $panel;
        search($order, $maxBonus, $bingoPairs, $bonuses);
        array_pop($order);
    }
}

// 9枚すべて倒すので、基本点の合計は順番によらない。
$baseScore = 0;
for ($row = 0; $row < 3; $row++) {
    $scores = array_map('intval', preg_split('/\s+/', trim(fgets(STDIN))));
    $baseScore += array_sum($scores);
}

$bonuses = [];
for ($panel = 1; $panel <= 9; $panel++) {
    $scores = array_map('intval', preg_split('/\s+/', trim(fgets(STDIN))));
    $bonuses[$panel] = array_merge([0], $scores);
}

$bingoLines = [
    [1, 2, 3], [4, 5, 6], [7, 8, 9],
    [1, 4, 7], [2, 5, 8], [3, 6, 9],
    [1, 5, 9], [3, 5, 7],
];

$bingoPairs = array_fill(1, 9, []);
foreach ($bingoLines as [$first, $second, $third]) {
    $bingoPairs[$first][] = [$second, $third];
    $bingoPairs[$second][] = [$first, $third];
    $bingoPairs[$third][] = [$first, $second];
}

$maxBonus = 0;
search([], $maxBonus, $bingoPairs, $bonuses);
echo ($baseScore + $maxBonus) . PHP_EOL;
