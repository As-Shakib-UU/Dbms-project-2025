<?php

session_start();

require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    json_response(['error' => 'Method not allowed'], 405);

}

$data = json_decode(file_get_contents('php://input'), true);

$email = trim($data['email'] ?? '');

$password = $data['password'] ?? '';

if (!$email || !$password) {

    json_response(['error' => 'Email and password are required'], 400);

}

// Check user exists

$stmt = $mysqli->prepare("SELECT id, name, password, role FROM users WHERE email = ?");

$stmt->bind_param('s', $email);

$stmt->execute();

$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {

    // Verify password

    if (password_verify($password, $row['password'])) {

        // Set session

        $_SESSION['user_id'] = $row['id'];

        $_SESSION['name'] = $row['name'];

        $_SESSION['role'] = $row['role'];

        $_SESSION['email'] = $email;

        

        // Add redirect info based on role

        $redirect = ($row['role'] === 'Admin') ? 'admin_dashboard.php' : 'user_dashboard.php';

        

        json_response([

            'success' => true,

            'redirect' => $redirect,

            'user' => [

                'id' => $row['id'],

                'name' => $row['name'],

                'role' => $row['role']

            ]

        ]);

    } else {

        json_response(['error' => 'Invalid password'], 401);

    }

} else {

    json_response(['error' => 'User not found'], 404);

}

?>