<?php

require_once 'db.php';

session_start();

header('Content-Type: application/json');

// POST - Create return request

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data = json_decode(file_get_contents('php://input'), true);

    

    $order_id = intval($data['order_id'] ?? 0);

    $reason = trim($data['reason'] ?? '');

    $user_id = $_SESSION['user_id'] ?? null;

    

    if (!$order_id || !$reason || !$user_id) {

        echo json_encode(['success' => false, 'error' => 'Missing fields']);

        exit;

    }

    

    // Check if order belongs to user

    $stmt = $mysqli->prepare("SELECT id FROM orders WHERE id = ? AND user_id = ? AND status = 'Delivered'");

    $stmt->bind_param('ii', $order_id, $user_id);

    $stmt->execute();

    $result = $stmt->get_result();

    

    if (!$result->fetch_assoc()) {

        echo json_encode(['success' => false, 'error' => 'Order not found or not eligible for return']);

        exit;

    }

    

    // Create return request

    $stmt = $mysqli->prepare("INSERT INTO requests (order_id, user_id, reason) VALUES (?, ?, ?)");

    $stmt->bind_param('iis', $order_id, $user_id, $reason);

    

    if ($stmt->execute()) {

        echo json_encode(['success' => true, 'request_id' => $stmt->insert_id]);

    } else {

        echo json_encode(['success' => false, 'error' => 'Failed to create request']);

    }

    exit;

}

// GET - Fetch requests

if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    $user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;

    

    if ($user_id > 0) {

        // User's requests - with product image

        $stmt = $mysqli->prepare("

            SELECT r.*, o.total_price, p.image, p.name as product_name,

                   DATE(r.created_at) as date 

            FROM requests r 

            JOIN orders o ON r.order_id = o.id 

            JOIN products p ON o.product_id = p.id 

            WHERE r.user_id = ? 

            ORDER BY r.created_at DESC

        ");

        $stmt->bind_param('i', $user_id);

        $stmt->execute();

        $result = $stmt->get_result();

    } else {

        // All requests (for admin) - with product image

        $result = $mysqli->query("

            SELECT r.*, o.total_price, u.name as user_name, 

                   p.name as product_name, p.image,

                   DATE(r.created_at) as date 

            FROM requests r 

            JOIN orders o ON r.order_id = o.id 

            JOIN users u ON r.user_id = u.id 

            JOIN products p ON o.product_id = p.id 

            ORDER BY r.created_at DESC

        ");

    }

    

    $requests = [];

    while ($row = $result->fetch_assoc()) {

        // Ensure image has correct path

        if (!empty($row['image'])) {

            // If image doesn't start with 'images/', add it

            if (!str_starts_with($row['image'], 'images/')) {

                $row['image'] = 'images/' . $row['image'];

            }

        } else {

            $row['image'] = 'images/placeholder.png';

        }

        

        $requests[] = $row;

    }

    

    echo json_encode([

        'success' => true,

        'requests' => $requests

    ]);

    exit;

}

echo json_encode(['success' => false, 'error' => 'Invalid request method']);

?>