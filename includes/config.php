<?php
// includes/config.php
return [
    'db' => [
        'host' => '127.0.0.1',
        'dbname' => 'bengalpes',
        'user' => 'dbuser',
        'pass' => 'dbpass',
        'charset' => 'utf8mb4'
    ],
    'base_url' => 'https://bengalpesfederation.com', // set appropriately
    'upload_dir' => __DIR__ . '/../public/assets/uploads/',
    'upload_url' => '/assets/uploads/',
    'site_name' => 'Bengal PES Federation',
    'email_from' => 'no-reply@bengalpesfederation.com',
    // OTP expiry in minutes
    'otp_expiry' => 10
];
