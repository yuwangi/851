<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../Mailer.php';

class AuthService {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function sendVerificationCode($email) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Invalid email format");
        }

        $code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiry = date('Y-m-d H:i:s', strtotime("+" . CODE_EXPIRY_MINUTES . " minutes"));

        $stmt = $this->pdo->prepare("INSERT INTO verification_codes (email, code, expires_at) VALUES (?, ?, ?)");
        $stmt->execute([$email, $code, $expiry]);

        $subject = "Verification Code for Chat registration";
        $body = "Your verification code is: <b>$code</b>. Valid for " . CODE_EXPIRY_MINUTES . " minutes.";

        error_log("Attempting to send mail to $email (Enabled: " . (defined('ENABLE_EMAIL') && ENABLE_EMAIL ? 'Yes' : 'No') . ")");
        
        $emailSent = false;
        if (defined('ENABLE_EMAIL') && ENABLE_EMAIL) {
            $emailSent = Mailer::send($email, $subject, $body);
        }

        return [
            'status' => 'success',
            'message' => $emailSent ? 'Verification code sent' : 'Verification code generated (Email fail)',
            'code' => $code
        ];
    }

    public function register($email, $password, $code) {
        if (!$email || !$password || !$code) {
            throw new Exception("Email, password, and code are required");
        }

        $stmt = $this->pdo->prepare("SELECT * FROM verification_codes WHERE email = ? AND code = ? AND expires_at > NOW() ORDER BY created_at DESC LIMIT 1");
        $stmt->execute([$email, $code]);
        if (!$stmt->fetch()) {
            throw new Exception("Invalid or expired verification code");
        }

        $stmt = $this->pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            throw new Exception("User already exists");
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
        $stmt->execute([$email, $hashed_password]);

        return ['status' => 'success', 'message' => 'User registered successfully'];
    }

    public function login($email, $password) {
        $stmt = $this->pdo->prepare("SELECT id, email, password FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            if (session_status() === PHP_SESSION_NONE) session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $user['email'];
            return [
                'status' => 'success',
                'message' => 'Login successful',
                'user_id' => $user['id']
            ];
        } else {
            throw new Exception("Invalid email or password");
        }
    }
}
