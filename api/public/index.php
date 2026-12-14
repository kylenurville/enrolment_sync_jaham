<?php

header('Content-Type: application/json');

require_once __DIR__ . '/../src/Database.php';

try {

    echo json_encode([
        'status' => 'success',
        'database' => 'connected'
    ]);
} catch (PDOException $e) {
    http_response_code(500);

    echo json_encode([
        'status' => 'error',
        'database' => 'disconnected'
    ]);
}
