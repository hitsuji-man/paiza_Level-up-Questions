<?php
    $n = (int) trim(fgets(STDIN));
    [$a, $b] = explode(" ", trim(fgets(STDIN)));

    echo implode(" ", range($b, $b + $a - 1)) . "\n";
