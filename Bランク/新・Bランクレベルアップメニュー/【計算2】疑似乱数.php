<?php

[$x, $m, $n] = array_map('intval', explode(' ', trim(fgets(STDIN))));

$rnd = 0;
for ($i = 1; $i <= $n; $i++) {
    // 前回の和に X を掛けて各項の次数を1つ上げ、1次の項を足す。
    $rnd = ($rnd * $x + $x) % $m;
<<<<<<< HEAD
    echo $rnd . "\n";
=======
    echo $rnd, PHP_EOL;
>>>>>>> ae4f1e11effc716cdda451ca13cd58fb1505ec30
}
