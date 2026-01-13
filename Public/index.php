<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Config\Env;

Env::load(__DIR__ . '/../.env');

header('Content-Type: application/json; charset=utf-8');

echo json_encode([
    'ok' => true,
    'app' => Env::get('APP_NAME', 'Unknown'),
    'env' => Env::get('APP_ENV', 'unknown'),
    'debug' => Env::bool('APP_DEBUG', false),
], JSON_UNESCAPED_UNICODE);
