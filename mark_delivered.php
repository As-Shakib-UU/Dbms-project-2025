<?php

require_once 'db.php';

session_start();

header('Content-Type: application/json');

// Check if admin

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {

    echo json_encode(['success' => false, 'error' => 'Unauthorized']);

    exit;

}

// Mark all placed orders as delivered

$result = $mysqli->query("UPDATE orders SET status = 'Delivered' WHERE status = 'Placed'");

if ($result) {

    echo json_encode(['success' => true, 'updated' => $mysqli->affected_rows]);

} else {

    echo json_encode(['success' => false, 'error' => $mysqli->error]);

}

?>