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
$request_id = intval($data['request_id'] ?? 0);
$action = $data['action'] ?? '';
$admin_note = trim($data['admin_note'] ?? '');

if (!$request_id || !$action) {
    echo json_encode(['success' => false, 'error' => 'Missing fields']);
    exit;
}

if ($action === 'approve') {
    // Get request details
    $stmt = $mysqli->prepare("
        SELECT r.id, r.order_id, o.total_price 
        FROM requests r 
        JOIN orders o ON r.order_id = o.id 
        WHERE r.id = ? AND r.status = 'Pending'
    ");
    $stmt->bind_param('i', $request_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        // Update request status
        $stmt = $mysqli->prepare("
            UPDATE requests 
            SET status = 'Approved', admin_note = ?, updated_at = NOW() 
            WHERE id = ?
        ");
        $stmt->bind_param('si', $admin_note, $request_id);
        
        if ($stmt->execute()) {
            // Mark order as refunded
            $stmt = $mysqli->prepare("UPDATE orders SET status = 'Refunded' WHERE id = ?");
            $stmt->bind_param('i', $row['order_id']);
            $stmt->execute();
            
            // Create refund record
            $stmt = $mysqli->prepare("INSERT INTO refunds (request_id, amount) VALUES (?, ?)");
            $stmt->bind_param('id', $request_id, $row['total_price']);
            $stmt->execute();
            
            echo json_encode(['success' => true, 'amount' => $row['total_price']]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Database error']);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Request not found or already processed']);
    }
} 
elseif ($action === 'reject') {
    if (!$admin_note) {
        echo json_encode(['success' => false, 'error' => 'Please provide a rejection reason']);
        exit;
    }
    
    $stmt = $mysqli->prepare("
        UPDATE requests 
        SET status = 'Rejected', admin_note = ?, updated_at = NOW() 
        WHERE id = ? AND status = 'Pending'
    ");
    $stmt->bind_param('si', $admin_note, $request_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Database error']);
    }
} 
else {
    echo json_encode(['success' => false, 'error' => 'Invalid action']);
}
?>