<?php
    [$n, $m] = explode(" ", trim(fgets(STDIN)));
    echo "$n $m\n";
    for ($i = 0; $i < $m; $i++) { 
        [$a, $b] = explode(" ", trim(fgets(STDIN)));
        echo "$a $b\n";
    }