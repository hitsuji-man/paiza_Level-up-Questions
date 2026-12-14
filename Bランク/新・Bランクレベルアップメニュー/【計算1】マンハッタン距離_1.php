<?php // 標準入力から地点の座標を読み取り、2 種類の距離で順位を求める。

[$px, $py] = array_map('intval', explode(' ', trim(fgets(STDIN)))); // 基準地点 P の x 座標と y 座標を整数で読み取る。
$n = (int) trim(fgets(STDIN)); // 比較する地点の数を読み取る。

$euclidean = []; // ユークリッド距離の二乗と地点番号を格納する配列を用意する。
$manhattan = []; // マンハッタン距離と地点番号を格納する配列を用意する。

for ($i = 1; $i <= $n; $i++) { // 地点番号 1 から N まで順に処理する。
    [$x, $y] = array_map('intval', explode(' ', trim(fgets(STDIN)))); // 地点 i の座標を整数で読み取る。
    $dx = $x - $px; // 基準地点 P との x 座標の差を求める。
    $dy = $y - $py; // 基準地点 P との y 座標の差を求める。

    // 距離、地点番号の順に比較できるように格納する。
    $euclidean[] = [$dx * $dx + $dy * $dy, $i]; // 平方根を取っても順位は同じなので、距離の二乗を使う。
    $manhattan[] = [abs($dx) + abs($dy), $i]; // 座標の差の絶対値を足してマンハッタン距離を求める。
}

sort($euclidean); // ユークリッド距離の二乗の昇順に並べ、同じ値なら地点番号の昇順に並べる。
sort($manhattan); // マンハッタン距離の昇順に並べ、同じ値なら地点番号の昇順に並べる。

foreach ([$euclidean, $manhattan] as $ranking) { // ユークリッド距離、マンハッタン距離の順に順位表を処理する。
    for ($i = 0; $i < 3; $i++) { // 順位表の先頭から 3 件を取り出す。
        echo $ranking[$i][1], PHP_EOL; // 各要素の 2 番目にある地点番号を 1 行ずつ出力する。
    }
}
