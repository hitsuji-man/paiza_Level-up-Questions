<?php
    /**
     * 実装のポイント: 「どの操作を選ぶか」から「この数からどんな結果を作れるか」へと問いを変えること。
     * 最小値を求めるには、各操作の結果を候補として並べておけば、後から比較できる
     */

    // 元の数と、各操作を個別に1回適用した結果を配列で返す
    function numberCandidates(int $number): array {
        return [
            $number,                // 操作なし
            $number + 1,
            $number - 1,
            (int) ('1' . $number),  // 先頭に 1 をつける
            (int) ($number . '1'),  // 末尾に 1 をつける
        ];
    }

    function manipulateNumbers(array $pairs): int {
        $min = PHP_INT_MAX;
        
        // 各ペアの左右それぞれについて、操作なしを含む候補を作る
        foreach ($pairs as [$left, $right]) {
            $leftCandidates = numberCandidates($left);
            $rightCandidates = numberCandidates($right);

            // 二重ループで、左右の候補を全て組み合わせ、差の絶対値の最小値を更新する
            foreach ($leftCandidates as $a) {
                foreach ($rightCandidates as $b) {
                    $min = min($min, abs($a - $b));
                }
            }
        }

        return $min;
    }

    $N = (int) trim(fgets(STDIN));
    $X = [];
    for ($i = 0; $i < $N; $i++) { 
        $X[$i] = (int) trim(fgets(STDIN));
    }

    // 2つの組み合わせを格納した配列
    $pairs = [];

    // 2つの組み合わせを全て選ぶ
    for ($i = 0; $i < $N; $i++) { 
        for ($j = $i + 1; $j < $N; $j++) { 
            // 常に $i < $j なので同じ位置を2回選ぶことはなく、逆順のペアは数えない
            $pairs[] = [$X[$i], $X[$j]];
        }
    }
    // print_r($pairs);
    echo manipulateNumbers($pairs) . "\n";
