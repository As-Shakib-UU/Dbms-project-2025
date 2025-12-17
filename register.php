<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['error' => 'Method not allowed'], 405);
}

$data = json_decode(file_get_contents('php://input'), true);
$name = trim($data['name'] ?? '');
$email = trim($data['email'] ?? '');
$password = $data['password'] ?? '';

// Validation
if (!$name || !$email || !$password) {
    json_response(['error' => 'All fields are required'], 400);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response(['error' => 'Invalid email format'], 400);
}

if (strlen($password) < 6) {
    json_response(['error' => 'Password must be at least 6 characters'], 400);
}

// Check if email exists
$stmt = $mysqli->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    json_response(['error' => 'Email already registered'], 409);
}

// Hash password and create user
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
$role = 'User';

$stmt = $mysqli->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
$stmt->bind_param('ssss', $name, $email, $hashedPassword, $role);

if ($stmt->execute()) {
    json_response(['success' => true, 'message' => 'Registration successful']);
} else {
    json_response(['error' => 'Registration failed. Please try again.'], 500);
}
?>