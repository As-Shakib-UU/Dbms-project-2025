<?php
require_once 'db.php';
session_start();

header('Content-Type: application/json');

// Check if admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

// Get all refunds
$result = $mysqli->query("
    SELECT r.*, u.name as user_name 
    FROM refunds r 
    JOIN requests req ON r.request_id = req.id 
    JOIN users u ON req.user_id = u.id 
    ORDER BY r.processed_at DESC
");

$refunds = [];
while ($row = $result->fetch_assoc()) {
    $refunds[] = $row;
}

echo json_encode([
    'success' => true,
    'refunds' => $refunds
]);
?>