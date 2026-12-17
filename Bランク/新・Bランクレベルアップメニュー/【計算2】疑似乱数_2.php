<?php

[$x, $m, $n] = array_map('intval', explode(' ', trim(fgets(STDIN))));

$ans = 0;
$res = 1;

for ($i = 0; $i < $n; $i++) {
    $res *= $x;
    $res %= $m;
    $ans += $res;
    $ans %= $m;
    echo $ans . "\n";
}
