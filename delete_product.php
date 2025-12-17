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

$product_id = intval($data['product_id'] ?? 0);

if (!$product_id) {

    echo json_encode(['success' => false, 'error' => 'Product ID required']);

    exit;

}

// Check if product exists

$stmt = $mysqli->prepare("SELECT id FROM products WHERE id = ?");

$stmt->bind_param('i', $product_id);

$stmt->execute();

$result = $stmt->get_result();

if (!$result->fetch_assoc()) {

    echo json_encode(['success' => false, 'error' => 'Product not found']);

    exit;

}

// Delete product

$stmt = $mysqli->prepare("DELETE FROM products WHERE id = ?");

$stmt->bind_param('i', $product_id);

if ($stmt->execute()) {

    echo json_encode(['success' => true]);

} else {

    echo json_encode(['success' => false, 'error' => 'Database error']);

}

?>