<?php

return [
    // Directory
    'data_path' => env('MINECRAFT_DATA_PATH', '/minecraft-data'),
    'host_data_path' => env('MINECRAFT_HOST_DATA_PATH'),

    // Storage
    'storage_limit' => (int) env('MINECRAFT_MAX_STORAGE', 64),

    // Docker
    'image' => 'itzg/minecraft-server:java25',
    'memory' => env('MINECRAFT_MEMORY', '4G'),
    'max_players' => env('MINECRAFT_MAX_PLAYERS', 4),

    // Ports
    'java_port' => 25565,
    'bedrock_port' => 19132,

    // Floodgate
    'floodgate_prefix' => '.',

    // Plugins
    'plugins' => [
        'https://download.geysermc.org/v2/projects/geyser/versions/latest/builds/latest/downloads/spigot',
        'https://download.geysermc.org/v2/projects/floodgate/versions/latest/builds/latest/downloads/spigot',
    ],

    // Paper API
    'paper' => [
        'api_url' => 'https://fill.papermc.io/v3/projects/paper',
        'user_agent' => env('PAPER_USER_AGENT'),
    ],
];
