<?php
    $n = (int) trim(fgets(STDIN));
    $s = [];
    $s = explode(" ", trim(fgets(STDIN)));
    $count = 0;
    $count = array_count_values($s)[1] ?? 0;
    echo $count . "\n";