<?php

    $s = trim(fgets(STDIN));

    // strpos は先頭で見つかった場合は,0 を返すので、未検出を示す false と厳密に比較する
    if (strpos($s, 'paiza') !== false) {
        echo "paiza\n";
        exit;
    }

    // 'paiza' の各位置に使える文字の候補を、左から順に並べる
    $choicesByPosition = [
        ['p'],
        ['a', '4', '@'],
        ['i', '1', '!'],
        ['z', '2'],
        ['a', '4', '@'],
    ];

    // 最初の文字を付け足せるように、空文字を1つ入れておく
    $array = [''];

    // 'paiza' の各位置を左から順に処理する
    foreach ($choicesByPosition as $choices) {
        // 今の位置までの候補を格納する
        $newArray = [];

        // 今の位置に入れられる文字を1つずつ取り出す
        foreach ($choices as $addText) {
            // 直前の位置までに作った各候補に、その文字を付け足す
            foreach ($array as $prefix) {
                $newArray[] = $prefix . $addText;
            }
        }
        // 今の位置までに作った候補を、次の位置の処理に引き継ぐ
        $array = $newArray;
    }

    // 結果を出力する
    foreach ($array as $candidate) {
        if ($candidate === 'paiza') {
            continue;
        }

        if (strpos($s, $candidate) !== false) {
            echo "leet\n";
            exit;
        }
    }

    echo "nothing\n";