<?php
// Keep the populated copy outside public_html. Never commit it.
return [
    'dsn' => 'mysql:host=localhost;dbname=YOUR_DATABASE;charset=utf8mb4',
    'user' => 'YOUR_DATABASE_USER',
    'password' => 'YOUR_DATABASE_PASSWORD',
    'secret' => 'REPLACE_WITH_A_RANDOM_64_CHARACTER_VALUE',
    'https' => true,
    'app_url' => 'https://your-subdomain.example.org',
    'staff' => false,
];
