<?php
// app/core/Helpers.php

function getPoints($eventType, $rank) {
    $points = [
        'SOLO'  => [1 => 5, 2 => 3, 3 => 1],
        'DUO'   => [1 => 7, 2 => 5, 3 => 3],
        'GROUP' => [1 => 10, 2 => 7, 3 => 5],
    ];

    return $points[$eventType][$rank] ?? 0;
}
