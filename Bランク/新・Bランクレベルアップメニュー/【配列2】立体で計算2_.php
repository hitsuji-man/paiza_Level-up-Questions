<?php // 縦・横・奥行き・斜めの列の和の最大値を求める。
    $n = (int) trim(fgets(STDIN)); // 立方体の一辺の長さを読む。
    $last = $n - 1; // 各添字の最大値を求める。
    $a = []; // 入力を $a[層][行][列] に格納する。
    $ans = 0; // 要素はすべて正なので、最大値を 0 で初期化する。

    for ($layer = 0; $layer < $n; $layer++) { // 手前の層から順に読む。
        for ($row = 0; $row < $n; $row++) { // 各層を上の行から順に読む。
            $values = preg_split('/\s+/', trim(fgets(STDIN))); // 1行を空白で分割する。
            $a[$layer][$row] = array_map('intval', $values); // 行の各要素を整数にする。
        } // この層の全行を読み終える。
    } // 全層を読み終える。

    for ($i = 0; $i < $n; $i++) { // 固定する2つの添字のうち、1つ目を選ぶ。
        for ($j = 0; $j < $n; $j++) { // 固定する2つの添字のうち、2つ目を選ぶ。
            $horizontal = array_sum($a[$i][$j]); // 層と行を固定し、列方向に足す。
            $vertical = 0; // 行方向の和を初期化する。
            $depth = 0; // 奥行き方向の和を初期化する。

            for ($k = 0; $k < $n; $k++) { // 残り1つの添字を動かす。
                $vertical += $a[$i][$k][$j]; // 層と列を固定し、行方向に足す。
                $depth += $a[$k][$i][$j]; // 行と列を固定し、奥行き方向に足す。
            } // 縦と奥行きの列をそれぞれ1本ずつ足し終える。

            $ans = max($ans, $horizontal, $vertical, $depth); // 3本の和で最大値を更新する。
        } // 固定する2つ目の添字の候補を調べ終える。
    } // 軸に沿うすべての列を調べ終える。

    for ($fixed = 0; $fixed < $n; $fixed++) { // 各向きの断面を1枚ずつ選ぶ。
        $layerDown = $layerUp = 0; // 層を固定した断面の対角線2本の和。
        $rowDown = $rowUp = 0; // 行を固定した断面の対角線2本の和。
        $columnDown = $columnUp = 0; // 列を固定した断面の対角線2本の和。

        for ($i = 0; $i < $n; $i++) { // 各対角線の N 個の位置を順にたどる。
            $reverse = $last - $i; // $i が増えると、この添字は N - 1 から 0 へ減る。
            $layerDown += $a[$fixed][$i][$i]; // 層を固定し、行と列を増やす。
            $layerUp += $a[$fixed][$reverse][$i]; // 層を固定し、行を減らして列を増やす。
            $rowDown += $a[$i][$fixed][$i]; // 行を固定し、層と列を増やす。
            $rowUp += $a[$reverse][$fixed][$i]; // 行を固定し、層を減らして列を増やす。
            $columnDown += $a[$i][$i][$fixed]; // 列を固定し、層と行を増やす。
            $columnUp += $a[$i][$reverse][$fixed]; // 列を固定し、層を増やして行を減らす。
        } // 3種類の断面について、対角線を2本ずつ足し終える。

        $ans = max($ans, $layerDown, $layerUp, $rowDown, $rowUp, $columnDown, $columnUp); // 6本の和で最大値を更新する。
    } // すべての断面の対角線を調べ終える。

    $diagonal1 = $diagonal2 = $diagonal3 = $diagonal4 = 0; // 立方体を貫く4本の対角線の和を初期化する。

    for ($i = 0; $i < $n; $i++) { // 4本とも手前の層から奥の層へたどる。
        $reverse = $last - $i; // 減る方向に使う添字を求める。
        $diagonal1 += $a[$i][$i][$i]; // 手前の左上から奥の右下へ進む。
        $diagonal2 += $a[$i][$reverse][$reverse]; // 手前の右下から奥の左上へ進む。
        $diagonal3 += $a[$i][$reverse][$i]; // 手前の左下から奥の右上へ進む。
        $diagonal4 += $a[$i][$i][$reverse]; // 手前の右上から奥の左下へ進む。
    } // 立方体を貫く4本の対角線を足し終える。

    $ans = max($ans, $diagonal1, $diagonal2, $diagonal3, $diagonal4); // 4本の和も最大値の候補に入れる。
    echo $ans . "\n"; // 最大値を改行付きで出力する。