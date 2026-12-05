<?php
    $S = trim(fgets(STDIN));
    $length = strlen($S);
    // 擬似数字の配列
    $pseudoNumber = [];
    $pseudoNumber = array_fill(0, $length, false);
    for ($i = 0; $i < $length; $i++) {
        $pseudoNumber[$i] = is_numeric($S[$i]);
    }
    // print_r($pseudoNumber);

    // // 1文字目から出力
    // for ($i = 1; $i <= $length; $i++) { 
    //     if ($pseudoNumber[$i-1]) {
    //         echo mb_substr($S, 0, $i) . "\n";
    //     }
    // }
    
    // // 2文字目から出力
    // $start = 1;
    // if ($start < $length && $pseudoNumber[$start]) {
    //     for ($end = $start; $end < $length; $end++) { 
    //         if ($pseudoNumber[$end]) {
    //             echo mb_substr($S, $start, $end - $start + 1) . "\n";
    //         }
    //     }   
    // }

    // 開始位置が数字で、終了位置も数字の擬似数字を出力する
    for ($i = 0; $i < $length; $i++) { 
        $start = $i;
        if ($start < $length && $pseudoNumber[$start]) {
            for ($end = $start; $end < $length; $end++) { 
                if ($pseudoNumber[$end]) {
                    echo mb_substr($S, $start, $end - $start + 1) . "\n";
                }
            }   
        }
    }
    