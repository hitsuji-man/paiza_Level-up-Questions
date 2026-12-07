<?php
    $X = trim(fgets(STDIN));
    // 32桁の文字列を先頭から8桁ずつ、4つの文字列に分け、配列として返す
    $parts = str_split($X, 8);

    echo array_sum($parts) . "\n";