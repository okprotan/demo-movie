<?php
require_once __DIR__ . '/config.php';
// config/google.php - cấu hình Google OAuth cho AnimeHay
return [
    'client_id' => '',
    'client_secret' => '',
    'redirect_uri' => SITE_URL . '/process/google-callback.php',
];
