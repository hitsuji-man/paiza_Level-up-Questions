<?php

    $panelScores = [];
    for ($row = 0; $row < 3; $row++) {
        $rowScores = array_map('intval', preg_split('/\s+/', trim(fgets(STDIN))));
        $panelScores = array_merge($panelScores, $rowScores);
    }

    $bonuses = [];
    for ($panel = 0; $panel < 9; $panel++) {
        // 添字を新たに完成した列の本数に合わせる。
        $bonuses[$panel] = array_merge(
            [0],
            array_map('intval', preg_split('/\s+/', trim(fgets(STDIN))))
        );
    }

    $bingoLines = [
        [1, 2, 3], [4, 5, 6], [7, 8, 9],
        [1, 4, 7], [2, 5, 8], [3, 6, 9],
        [1, 5, 9], [3, 5, 7],
    ];

    $lineMasksByPanel = array_fill(0, 9, []);
    foreach ($bingoLines as $line) {
        $lineMask = 0;
        foreach ($line as $number) {
            $lineMask |= 1 << ($number - 1);
        }
        foreach ($line as $number) {
            $lineMasksByPanel[$number - 1][] = $lineMask;
        }
    }

    $allPanels = (1 << 9) - 1;
    // bestScores[mask] は、mask が示すパネルだけを倒した時点での最高得点。
    $bestScores = array_fill(0, $allPanels + 1, 0);
    for ($mask = 0; $mask < $allPanels; $mask++) {
        for ($panel = 0; $panel < 9; $panel++) {
            $panelBit = 1 << $panel;
            if (($mask & $panelBit) !== 0) {
                continue;
            }

            $nextMask = $mask | $panelBit;
            $newBingos = 0;
            // このパネルを含む列は、それまで完成していない。
            foreach ($lineMasksByPanel[$panel] as $lineMask) {
                if (($nextMask & $lineMask) === $lineMask) {
                    $newBingos++;
                }
            }

            $score = $bestScores[$mask] + $panelScores[$panel] + $bonuses[$panel][$newBingos];
            $bestScores[$nextMask] = max($bestScores[$nextMask], $score);
        }
    }

    echo $bestScores[$allPanels] . "\n";
