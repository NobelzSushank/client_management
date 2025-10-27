<?php

return [
    'name' => 'User',
    'passport_client_id' => env('OAUTH_CLIENT_ID'),
    'passport_client_secret' => env('OAUTH_CLIENT_SECRET'),
    "verification_expire" => 60,
    'frontend_url' => env('FRONTEND_URL', 'http://localhost:3000')
];
