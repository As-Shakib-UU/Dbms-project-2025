<?php

require_once 'db.php';

session_start();

header('Content-Type: application/json');

// Check if admin

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {

    echo json_encode(['success' => false, 'error' => 'Unauthorized']);

    exit;

}

// Get statistics

$stats = [];

// Pending requests

$result = $mysqli->query("SELECT COUNT(*) as count FROM requests WHERE status = 'Pending'");

$stats['pending_requests'] = $result->fetch_assoc()['count'];

// Approved requests

$result = $mysqli->query("SELECT COUNT(*) as count FROM requests WHERE status = 'Approved'");

$stats['approved_requests'] = $result->fetch_assoc()['count'];

// Total refunds

$result = $mysqli->query("SELECT COALESCE(SUM(amount), 0) as total FROM refunds");

$stats['total_refunds'] = $result->fetch_assoc()['total'];

// Total users

$result = $mysqli->query("SELECT COUNT(*) as count FROM users");

$stats['total_users'] = $result->fetch_assoc()['count'];

// Total products

$result = $mysqli->query("SELECT COUNT(*) as count FROM products");

$stats['total_products'] = $result->fetch_assoc()['count'];

// Total orders

$result = $mysqli->query("SELECT COUNT(*) as count FROM orders");

$stats['total_orders'] = $result->fetch_assoc()['count'];

echo json_encode([

    'success' => true,

    ...$stats

]);

?>