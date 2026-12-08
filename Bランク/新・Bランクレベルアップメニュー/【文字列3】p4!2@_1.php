<?php

    $s = trim(fgets(STDIN));

    if (strpos($s, 'paiza') !== false) {
        echo "paiza\n";
        exit;
    }

    $choicesByPosition = [
        ['p'],
        ['a', '4', '@'],
        ['i', '1', '!'],
        ['z', '2'],
        ['a', '4', '@'],
    ];

    $array = [''];

    foreach ($choicesByPosition as $choices) {
        $newArray = [];

        foreach ($choices as $addText) {
            foreach ($array as $prefix) {
                $newArray[] = $prefix . $addText;
            }
        }

        $array = $newArray;
    }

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