<?php
// Set headers to allow JSON response and handle CORS if necessary
header('Content-Type: application/json');

// Get the raw POST data from the Fetch request
$json_data = file_get_contents('php://input');
$data = json_decode($json_data, true);

// Get the credentials sent from the frontend
$email = isset($data['email']) ? $data['email'] : '';
$password = isset($data['password']) ? $data['password'] : '';

// --- MOCK DATABASE CHECK ---
// In a real app, you would check a MySQL database here
$valid_email = "kids@fun.com";
$valid_password = "123";

if ($email === $valid_email && $password === $valid_password) {
    // SUCCESS
    echo json_encode([
        "status" => "success",
        "message" => "Magic Unlocked! 🌟",
        "name" => "Super Explorer"
    ]);
} else {
    // FAILURE
    echo json_encode([
        "status" => "error",
        "message" => "Oops! Wrong magic code. Try again! 🌈"
    ]);
}
?>