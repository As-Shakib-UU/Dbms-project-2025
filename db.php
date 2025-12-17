<?php
// InfinityFree MySQL Database Configuration
$DB_HOST = 'sql303.infinityfree.com'; // Replace with your actual host
$DB_USER = 'if0_40624570'; // Replace with your actual username
$DB_PASS = 'MBZYl4MErkq'; // Replace with your actual password
$DB_NAME = 'if0_40624570_rrn'; // Replace with your actual database name

// Create connection
$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

// Check connection
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Set charset
$mysqli->set_charset("utf8mb4");

// Helper function for JSON responses
function json_response($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
?>