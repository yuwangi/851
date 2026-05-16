<?php
require_once __DIR__ . '/../src/config.php';
require_once __DIR__ . '/../src/Services/MessageService.php';

header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];
$action = $_GET['action'] ?? '';

try {
    $pdo = get_db_connection();
    $messageService = new MessageService($pdo);
    $data = json_decode(file_get_contents('php://input'), true);

    switch ($action) {
        case 'send':
            $content = $data['content'] ?? '';
            $result = $messageService->sendMessage($user_id, $content);
            echo json_encode($result);
            break;

        case 'list':
            $result = $messageService->listMessages();
            echo json_encode($result);
            break;

        default:
            echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
            break;
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} catch (Throwable $e) {
    error_log("Unhandled Error in messages.php: " . $e->getMessage());
    echo json_encode(['status' => 'error', 'message' => 'Server Error: ' . $e->getMessage()]);
}
