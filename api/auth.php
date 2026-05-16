<?php
require_once __DIR__ . '/../src/config.php';
require_once __DIR__ . '/../src/Services/AuthService.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

try {
    $data = json_decode(file_get_contents('php://input'), true);
    $pdo = get_db_connection();
    $authService = new AuthService($pdo);

    switch ($action) {
        case 'send_code':
            $email = $data['email'] ?? '';
            $result = $authService->sendVerificationCode($email);
            echo json_encode($result);
            break;

        case 'register':
            $email = $data['email'] ?? '';
            $password = $data['password'] ?? '';
            $code = $data['code'] ?? '';
            $result = $authService->register($email, $password, $code);
            echo json_encode($result);
            break;

        case 'login':
            $email = $data['email'] ?? '';
            $password = $data['password'] ?? '';
            $result = $authService->login($email, $password);
            echo json_encode($result);
            break;

        default:
            echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
            break;
    }
} catch (Exception $e) {
    // AuthService throws Exceptions for logic errors (400/401 ideally but 200 with error status for this simple API)
    // The previous code returned 200 with {status: error}. I should maintain that.
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} catch (Throwable $e) {
    error_log("Unhandled Error in auth.php: " . $e->getMessage());
    echo json_encode(['status' => 'error', 'message' => 'Server Error: ' . $e->getMessage()]);
}
