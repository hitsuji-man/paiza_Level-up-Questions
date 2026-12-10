<?php
    $s = trim(fgets(STDIN));

    // 'paiza' の各位置に使える文字の候補を、左から順に並べる
    $choicesByPosition = [
        ['p'],
        ['a', '4', '@'],
        ['i', '1', '!'],
        ['z', '2'],
        ['a', '4', '@'],
    ];

    // 候補を格納する
    $candidates = [];

    // 'paiza'の5つの位置から文字を1つずつ選び、できる組み合わせを全てcandidatesに追加する
    foreach ($choicesByPosition[0] as $first) {
        foreach ($choicesByPosition[1] as $second) {
            foreach ($choicesByPosition[2] as $third) {
                foreach ($choicesByPosition[3] as $fourth) {
                    foreach ($choicesByPosition[4] as $fifth) {
                        $candidates[] = $first . $second . $third . $fourth . $fifth;
                    }
                }
            }
        }
    }

    $result = "nothing";
    $length = strlen($s);

    // 5文字取り出せる位置だけ調べる
    for ($i = 0; $i + 5 <= $length; $i++) { 
        $part = substr($s, $i, 5);

        if ($part === "paiza") {
            $result = "paiza";
            // "paiza"が見つかった時点で出力が確定するので、breakする
            break;
        }

        if (in_array($part, $candidates, true)) {
            $result = "leet";
        }
    }

    echo $result . "\n";