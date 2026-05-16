<?php
require_once __DIR__ . '/../config.php';

class MessageService {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function sendMessage($userId, $content) {
        if (!$content) {
            throw new Exception("Message content is required");
        }

        $stmt = $this->pdo->prepare("INSERT INTO messages (sender_id, content) VALUES (?, ?)");
        $stmt->execute([$userId, $content]);

        return ['status' => 'success', 'message' => 'Message sent'];
    }

    public function listMessages($limit = 100) {
        $stmt = $this->pdo->prepare("SELECT m.id, m.content, m.created_at, u.email as sender_email 
                            FROM messages m 
                            JOIN users u ON m.sender_id = u.id 
                            ORDER BY m.created_at ASC 
                            LIMIT :limit");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return ['status' => 'success', 'data' => $messages];
    }
}
