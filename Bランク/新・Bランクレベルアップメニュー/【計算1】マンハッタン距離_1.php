<?php

[$px, $py] = array_map('intval', explode(' ', trim(fgets(STDIN))));
$n = (int) trim(fgets(STDIN));

$euclidean = [];
$manhattan = [];

for ($i = 1; $i <= $n; $i++) {
    [$x, $y] = array_map('intval', explode(' ', trim(fgets(STDIN))));
    $dx = $x - $px;
    $dy = $y - $py;

    // 距離、地点番号の順に比較できるように格納する。
    $euclidean[] = [$dx * $dx + $dy * $dy, $i];
    $manhattan[] = [abs($dx) + abs($dy), $i];
}

sort($euclidean);
sort($manhattan);

foreach ([$euclidean, $manhattan] as $ranking) {
    for ($i = 0; $i < 3; $i++) {
        echo $ranking[$i][1], PHP_EOL;
    }
}
