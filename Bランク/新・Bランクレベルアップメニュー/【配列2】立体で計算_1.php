<?php
    $n = (int) trim(fgets(STDIN));
    $last = $n - 1; // 添え字は0始まり
    $a = [];    // $a[層][行][列]の順に値を格納する

    // 手前の層から奥の層へ順に読み取る
    for ($z = 0; $z < $n; $z++) { 
        // 各層の上の行から下の行へ順に読み取る
        for ($y = 0; $y < $n; $y++) { 
            $a[$z][$y] = array_map('intval', explode(" ", trim(fgets(STDIN))));
        }
    }

    // 1つの添え字について、始点の候補を返す
    function startPositions(int $delta, int $last): array {
        // 1歩ごとに添え字が増える方向なら
        if ($delta === 1) { 
            // 0から始めると、最後の添え字まで N 個を辿れる
            return [0]; 
        }
        // 1歩ごとに添え字が減る方向なら
        if ($delta === -1) {
            // 最後の添え字から始めると、0からN個を辿れる
            return [$last];
        }
        // 添え字が変わらない方向なら、どの位置からでも始められる
        return range(0, $last);
    }

    // 入力値は全て正なので、最大の初期値を 0 にする
    $maxSum = 0;

    for ($dz = -1; $dz <= 1; $dz++) {           // 1歩で層をどれだけ変えるかを選ぶ
        for ($dy = -1; $dy <= 1; $dy++) {       // 1歩で行をどれだけ変えるかを選ぶ
            for ($dx = -1; $dx <= 1; $dx++) {   // 1歩で列をどれだけ変えるかを選ぶ 
                // 層・行・列の順で最初に見つかる 0 以外の変化量を取る
                $first = $dz !== 0 ? $dz : ($dy !== 0 ? $dy : $dx);

                // 全部が 0　の組み合わせと、同じ列を逆からたどる方向を除く
                if ($first !== 1) {
                    continue;   // 次の方向へ進む。この判定により、逆向きの組のうち一方だけが残る
                }

                // この方向で始点になれる層を求める
                $startLayers = startPositions($dz, $last);
                // この方向で始点になれる行を求める
                $startRows = startPositions($dy, $last);
                // この方向で始点になれる列を求める
                $startColumns = startPositions($dx, $last);

                // 始点の層を選ぶ
                foreach ($startLayers as $z) {  
                    // 始点の行を選ぶ
                    foreach ($startRows as $y) {
                        // 始点の列を選ぶ
                        foreach ($startColumns as $x) {
                            // この始点から伸びる1本の和を 0 から計算する
                            $sum = 0;

                            // 始点を含めて N 個の要素をたどる
                            for ($step = 0; $step < $n; $step++) { 
                                // 始点から $step 歩進んだ時の層
                                $layer = $z + $step * $dz;
                                //　始点から $step 歩進んだ時の行
                                $row = $y + $step * $dy;
                                // 始点から $step 歩進んだ時の列
                                $column = $x + $step * $dx;
                                // その位置の値を和に加える
                                $sum += $a[$layer][$row][$column];
                            }   // 1本分の N 個を足し終える

                            $maxSum = max($maxSum, $sum);
                        }
                    }
                }
            }
        }
    }

    echo $maxSum . "\n";