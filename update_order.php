<?php

require_once 'db.php';

session_start();

header('Content-Type: application/json');

// Check if admin

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {

    echo json_encode(['success' => false, 'error' => 'Unauthorized']);

    exit;

}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    echo json_encode(['success' => false, 'error' => 'Method not allowed']);

    exit;

}

$data = json_decode(file_get_contents('php://input'), true);

$order_id = intval($data['order_id'] ?? 0);

$status = $data['status'] ?? '';

if (!$order_id || !$status) {

    echo json_encode(['success' => false, 'error' => 'Missing fields']);

    exit;

}

// Update order status

$stmt = $mysqli->prepare("UPDATE orders SET status = ? WHERE id = ?");

$stmt->bind_param('si', $status, $order_id);

if ($stmt->execute()) {

    echo json_encode(['success' => true]);

} else {

    echo json_encode(['success' => false, 'error' => 'Database error']);

}

?>