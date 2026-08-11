<?php

function print_r_easy(mixed $data, $exit = true)
{
    echo '<pre>';
    print_r($data);
    echo '</pre>';

    if ($exit) {
        exit;
    }
}

$data = [1, 2, 3, 4, 5];

print_r_easy($data);
