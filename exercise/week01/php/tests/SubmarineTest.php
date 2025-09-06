<?php

test('should move on given text instructions', function () {
    $result = readInstructions();
    expect($result)->toBe(150, 'it is the good answer');
});

function readInstructions(): int
{
    $content = file_get_contents('./tests/submarine.txt');
    $lines = explode("\n", $content);
    $depth = 0; // profondeur
    $horizontal = 0; // avancé

    foreach ($lines as $line) {
        $parts = explode(' ', $line);

        $direction = $parts[0];
        $value = (int) $parts[1];

        switch ($direction) {
            case 'forward':
                $horizontal += $value;
                break;
            case 'up':
                $depth -= $value;
                break;
            case 'down':
                $depth += $value;
                break;
            default:
                echo 'Unknown instruction: ' . $direction;
                break;
        }
    }

    return $depth * $horizontal;
}