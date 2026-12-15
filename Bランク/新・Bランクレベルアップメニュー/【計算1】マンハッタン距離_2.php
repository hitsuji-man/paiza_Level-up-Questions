<?php // 地点を読み取るたびに、2 種類の距離それぞれの上位 3 件を更新する。

function updateTopThree(array &$ranking, int $distance, int $pointNumber): void { // 地点を距離順の上位 3 件に挿入する。
    for ($rank = 0; $rank < count($ranking); $rank++) { // 現在の上位候補を近い順に調べる。
        if ($distance < $ranking[$rank][0]) { // 同距離では、先に読み込んだ番号の小さい地点を優先する。
            break; // 初めて既存の候補より近くなった位置に挿入する。
        }
    }

    if ($rank < 3) { // 挿入位置が上位 3 件に入る場合だけ更新する。
        array_splice($ranking, $rank, 0, [[$distance, $pointNumber]]); // 距離と地点番号の組を挿入する。
        if (count($ranking) > 3) { // 候補が 4 件になったら末尾を取り除く。
            array_pop($ranking); // 最も順位が低い地点を除く。
        }
    }
}

[$px, $py] = array_map('intval', explode(' ', trim(fgets(STDIN)))); // 基準地点 P の座標を読み取る。
$n = (int) trim(fgets(STDIN)); // 比較する地点の数を読み取る。
$euclidean = []; // ユークリッド距離の二乗で順位を管理する。
$manhattan = []; // マンハッタン距離で順位を管理する。

for ($i = 1; $i <= $n; $i++) { // 地点を番号の小さい順に読み取る。
    [$x, $y] = array_map('intval', explode(' ', trim(fgets(STDIN)))); // 地点 i の座標を読み取る。
    $dx = $x - $px; // x 座標の差を求める。
    $dy = $y - $py; // y 座標の差を求める。
    updateTopThree($euclidean, $dx * $dx + $dy * $dy, $i); // 距離の二乗でユークリッド距離の順位を更新する。
    updateTopThree($manhattan, abs($dx) + abs($dy), $i); // 座標の差の絶対値の和でマンハッタン距離の順位を更新する。
}

foreach ([$euclidean, $manhattan] as $ranking) { // ユークリッド距離、マンハッタン距離の順に処理する。
    foreach ($ranking as [, $pointNumber]) { // 距離と地点番号の組から地点番号を取り出す。
        echo $pointNumber, PHP_EOL; // 地点番号を近い順に 1 行ずつ出力する。
    }
}
