<?php
    $S = trim(fgets(STDIN));
    $length = strlen($S);

    for ($i = 0; $i < $length; $i++) { 
        if (!is_numeric($S[$i])) {
            continue;
        }

        // $j=$i から始めることで if($i <= $j) と同じ範囲を調べる
        // $j を小さい順に進めると、末尾が開始位置に近い順に出力できる
        for ($j = $i; $j < $length; $j++) { 
            if (is_numeric($S[$i])) {
                echo substr($S, $i, $j - $i + 1) . "\n";
            }
        }
    }