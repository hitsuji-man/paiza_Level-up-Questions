<?php

    $panelScores = [];
    // パネル1~9の基本点を、添え字0~8に格納する
    for ($row = 0; $row < 3; $row++) {
        $rowScores = array_map('intval', preg_split('/\s+/', trim(fgets(STDIN))));
        // 読み込んだ3枚分の基本点を配列の末尾に追加する
        $panelScores = array_merge($panelScores, $rowScores);
    }

    // パネルごとに、同時に完成した列の本数に応じたボーナスを格納する
    $bonuses = [];
    for ($panel = 0; $panel < 9; $panel++) {
        // 添字を新たに完成した列の本数に合わせる。
        $bonuses[$panel] = array_merge(
            [0],
            array_map('intval', preg_split('/\s+/', trim(fgets(STDIN)))) // 入力された b_i_1、b_i_2、… を順に追加する。
        );
    }

    // ビンゴになる8本の列をパネル番号で表す
    $bingoLines = [
        [1, 2, 3], [4, 5, 6], [7, 8, 9],
        [1, 4, 7], [2, 5, 8], [3, 6, 9],
        [1, 5, 9], [3, 5, 7],
    ];

    // パネルごとに、そのパネルを通る列のマスクを格納する
    $lineMasksByPanel = array_fill(0, 9, []);
    // 8本の列を1本ずつ処理する
    foreach ($bingoLines as $line) {
        $lineMask = 0;
        // この列を構成する3枚のパネルを順に見る
        foreach ($line as $number) {
            /**
             * $number - 1: 右端から何ビット左にずらすかを求める
             * 1 << ($number - 1): '1'を指定した分だけ左にずらす
             * |= : ビットごとにORを取り、結果を左辺に代入する 
             * → この列の3枚に対応するビットが全て1になった
             */
            $lineMask |= 1 << ($number - 1);
        }
        // この列を構成する3枚のパネルをもう一度見る
        foreach ($line as $number) {
            // 各パネルに、この列のマスクを登録する
            $lineMasksByPanel[$number - 1][] = $lineMask;
        }
    }

    // 9ビット全てが1の値。全パネルを倒した状態を表す
    $allPanels = (1 << 9) - 1;
    // bestScores[mask] は、mask が示すパネルだけを倒した時点での最高得点。
    $bestScores = array_fill(0, $allPanels + 1, 0);
    for ($mask = 0; $mask < $allPanels; $mask++) {  // 倒したパネルの組み合わせをマスクの小さい順に調べる
        for ($panel = 0; $panel < 9; $panel++) {    // 次に倒す候補として9枚を順に調べる
            // 候補のパネルに対応するビットだけが、1の値を作る
            $panelBit = 1 << $panel;
            // 現在のマスクで候補のビットが1なら、既に倒している
            if (($mask & $panelBit) !== 0) {
                // 同じパネルは再び倒せないので、次の候補に進む
                continue;   
            }

            // 次の1枚を倒した直後、どのパネルが倒れているかを表す
            $nextMask = $mask | $panelBit;
            $newBingos = 0;
            // $lineMasksByPanel[$panel]は、その1枚を含むビンゴの列の一覧
            // このパネルを含む列は、それまで完成していない。
            foreach ($lineMasksByPanel[$panel] as $lineMask) {
                // 列を構成する3枚のビットが全て1なら、その列が揃った
                if (($nextMask & $lineMask) === $lineMask) {
                    // 新たに揃った列を1本加える
                    $newBingos++;
                }
            }

            // DPの利用: 以前に計算した「ここまでの最高得点」を使う
            // 現在の最高得点に、基本点と本数に対応するボーナス1つを加える
            $score = $bestScores[$mask] + $panelScores[$panel] + $bonuses[$panel][$newBingos];
            // 同じ組み合わせに至る順番のうち、高い方の得点を残す
            $bestScores[$nextMask] = max($bestScores[$nextMask], $score);
        }
    }

    echo $bestScores[$allPanels] . "\n";
