<?php
require_once 'db.php';
session_start();

header('Content-Type: application/json');

// POST - Create new order
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $user_id = $data['user_id'] ?? null;
    $product_id = intval($data['product_id'] ?? 0);
    $quantity = max(1, intval($data['quantity'] ?? 1));
    
    if (!$user_id || !$product_id) {
        echo json_encode(['success' => false, 'error' => 'Missing fields']);
        exit;
    }
    
    // Get product price
    $stmt = $mysqli->prepare("SELECT price FROM products WHERE id = ?");
    $stmt->bind_param('i', $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        $price = $row['price'];
        $total = $price * $quantity;
        
        // Insert order
        $stmt = $mysqli->prepare("INSERT INTO orders (user_id, product_id, quantity, total_price) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('iiid', $user_id, $product_id, $quantity, $total);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'order_id' => $stmt->insert_id]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Database error']);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Product not found']);
    }
    exit;
}

// GET - Fetch orders
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
    
    if ($user_id > 0) {
        // Get user's orders
        $stmt = $mysqli->prepare("
            SELECT o.*, p.name as product, DATE(o.created_at) as date 
            FROM orders o 
            JOIN products p ON o.product_id = p.id 
            WHERE o.user_id = ? 
            ORDER BY o.created_at DESC
        ");
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        // Get all orders (for admin)
        $result = $mysqli->query("
            SELECT o.*, p.name as product, u.name as user_name, DATE(o.created_at) as date 
            FROM orders o 
            JOIN products p ON o.product_id = p.id 
            JOIN users u ON o.user_id = u.id 
            ORDER BY o.created_at DESC
        ");
    }
    
    $orders = [];
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'orders' => $orders
    ]);
    exit;
}

echo json_encode(['success' => false, 'error' => 'Invalid request method']);
?>