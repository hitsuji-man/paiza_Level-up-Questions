<?php
    $N = (int) trim(fgets(STDIN));
    // N次元配列を格納
    $array = [];
    for ($row = 0; $row < $N; $row++) { 
        $array[$row] = array_map('intval', explode(" ", trim(fgets(STDIN))));
    }
    // print_r($array);

    // 行の和を計算
    $sumRowArray = array_fill(0, $N, 0);
    for ($row = 0; $row < $N; $row++) { 
        for ($column = 0; $column < $N; $column++) { 
            $sumRowArray[$row] += $array[$row][$column];
        }
    }
    // print_r($sumRowArray);
    $maxSumRow = max($sumRowArray);
    
    // 列の和を計算
    $sumColumnArray = array_fill(0, $N , 0);
    for ($row = 0; $row < $N; $row++) { 
        for ($column = 0; $column < $N; $column++) { 
            $sumColumnArray[$row] += $array[$column][$row];
        }
    }
    // print_r($sumColumnArray);
    $maxSumColumn = max($sumColumnArray);

    // N次元配列の左上→右下の斜め列の和を計算
    // [0,0]+[1,1]+[2,2]
    $sumDiagonalArray = array_fill(0, 2, 0);
    $sumDiagonal = 0;
    for ($row = 0; $row < $N; $row++) { 
        // for ($column = $row; $column <= $row; $column++) { 
        //     $sumDiagonal += $array[$row][$column];
        // }

        // 各行で足す要素は一つ
        $column = $row;
        $sumDiagonal += $array[$row][$column];
    }
    $sumDiagonalArray[0] = $sumDiagonal;
    // print_r($sumDiagonalArray);

    // N次元配列の右上→左下の斜め列の和を計算
    // [0,2]+[1,1]+[2,0] $row+$column = $N-1となる要素
    $sumDiagonal = 0;
    for ($row = 0; $row < $N; $row++) { 
        // 各行で足す要素は一つ
        $column = $N - 1 - $row;
        $sumDiagonal += $array[$row][$column];
        
    }
    $sumDiagonalArray[1] = $sumDiagonal;
    // print_r($sumDiagonalArray);
    $maxSumDiagonal = max($sumDiagonalArray);

    $max = max($maxSumRow, $maxSumColumn, $maxSumDiagonal);
    // print_r($max);
    echo $max . "\n";