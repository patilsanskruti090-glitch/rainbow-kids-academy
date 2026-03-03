<?php
header('Content-Type: application/json');
require 'db.php';

$data = json_decode(file_get_contents('php://input'), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $data['email'];
    $pass = $data['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($pass, $user['password'])) {
        // Start session and store user info
        session_start();
        $_current_user = $user['email'];
        
        echo json_encode([
            "status" => "success", 
            "message" => "Welcome, " . $user['username'],
            "user" => $user['username']
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "Invalid email or secret code!"]);
    }
}
?>