<?php

return [
    'jwt_secret' => getenv('NUTRITRACK_JWT_SECRET') ?: '',
    'google_client_id' => getenv('GOOGLE_CLIENT_ID') ?: '',
    'database' => [
        'host' => 'localhost',
        'port' => 3306,
        'name' => 'nutritrack',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4'
    ],

    'external_api' => [
        'usda_api_key' => 'YOUR_USDA_API_KEY_HERE',
        'usda_base_url' => 'https://api.nal.usda.gov/fdc/v1'
    ]
];