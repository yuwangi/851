<?php
header('Content-Type: application/json');

echo json_encode([
    'status' => 'online',
    'message' => 'Chat API is running',
    'version' => '1.0.0',
    'endpoints' => [
        'auth' => '/api/auth.php',
        'messages' => '/api/messages.php'
    ],
    'documentation' => 'http://localhost:8080/'
]);
