<?php

const STARTING_POSITION = 50;
const MAX_POSITION = 99;

$position = STARTING_POSITION;
$zeroCount = 0;

$fh = fopen(
    __DIR__ . DIRECTORY_SEPARATOR . 'inputs' . DIRECTORY_SEPARATOR . 'input_a.txt',
    'r',
);

//printf('The dial starts by pointing at %d.' . PHP_EOL, $position);

try {
    while (($line = fgets($fh)) !== false) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }

        if (preg_match('/^([R|L])(\d+)$/', $line, $matches) !== 1) {
            throw new Exception('Invalid input line: ' . $line);
        }

        $direction = $matches[1];
        $steps = intval($matches[2]) % (MAX_POSITION + 1);

        if ($direction === 'R') {
            $position += $steps;
        } else {
            $position -= $steps;
        }

        if ($position < 0) {
            $position += (MAX_POSITION + 1);
        } elseif ($position > MAX_POSITION) {
            $position -= (MAX_POSITION + 1);
        }

        //printf('The dial is rotated %s to point at %d' . PHP_EOL, $line, $position);

        if ($position === 0) {
            $zeroCount++;
        }
    }

    echo 'Number of times position 0 was reached: ' . $zeroCount . PHP_EOL;
} finally {
    fclose($fh);
}
