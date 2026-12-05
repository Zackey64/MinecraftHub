<?php

return [
    'types' => [
        'VANILLA'  => 'Vanilla',
        'NEOFORGE' => 'NeoForge',
    ],

    'versions' => [
        '1.20.4' => 'java17',
        '1.20.6' => 'java21',
        '1.21.1' => 'java21',
        '1.21.4' => 'java21',
        '1.21.5' => 'java21',
    ],

    'data_path' => env('MINECRAFT_DATA_PATH'),
];