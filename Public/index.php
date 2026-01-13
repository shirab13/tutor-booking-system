<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Hello;

header('Content-Type: application/json; charset=utf-8');

echo json_encode([
    'ok' => true,
    'message' => Hello::world(),
], JSON_UNESCAPED_UNICODE);
