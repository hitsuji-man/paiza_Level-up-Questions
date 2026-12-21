<?php
    $n = (int) trim(fgets(STDIN));
    $s = [];
    $s = explode(" ", trim(fgets(STDIN)));
    $count = 0;

    foreach ($s as $value) {
        if ($value == 0) {
            $count++;
        }
    }

    echo $count . "\n";