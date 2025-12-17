<?php
// Add these at the VERY TOP of add_products.php

header('Access-Control-Allow-Origin: https://returnrefundbyn.infinityfreeapp.com');

header('Access-Control-Allow-Methods: POST, GET, OPTIONS');

header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

header('Access-Control-Allow-Credentials: true');

// Handle OPTIONS request (preflight)

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {

    http_response_code(200);

    exit();

}

// Enable error reporting for debugging

error_reporting(E_ALL);

ini_set('display_errors', 1);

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

// Check if it's JSON or Form Data

$contentType = $_SERVER['CONTENT_TYPE'] ?? '';

$isJson = strpos($contentType, 'application/json') !== false;

if ($isJson) {

    $data = json_decode(file_get_contents('php://input'), true);

} else {

    $data = $_POST;

}

$name = trim($data['name'] ?? '');

$category = trim($data['category'] ?? '');

$price = floatval($data['price'] ?? 0);

$description = trim($data['description'] ?? '');

// Handle image upload

$image = '';

if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {

    // File upload handling

    $uploadDir = 'images/';

    if (!is_dir($uploadDir)) {

        mkdir($uploadDir, 0755, true);

    }

    

    $fileName = uniqid() . '_' . basename($_FILES['image']['name']);

    $targetPath = $uploadDir . $fileName;

    

    // Validate file type

    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    $fileExt = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

    

    if (!in_array($fileExt, $allowedTypes)) {

        echo json_encode([

            'success' => false, 

            'error' => 'Invalid file type. Only JPG, PNG, GIF, and WebP are allowed.'

        ]);

        exit;

    }

    

    // Validate file size (max 5MB)

    if ($_FILES['image']['size'] > 5 * 1024 * 1024) {

        echo json_encode(['success' => false, 'error' => 'File too large. Max size is 5MB.']);

        exit;

    }

    

    if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {

        $image = $fileName;

    } else {

        echo json_encode(['success' => false, 'error' => 'Failed to upload image.']);

        exit;

    }

} else {

    // Use image URL/string from JSON

    $image = trim($data['image'] ?? '');

}

// Validation

$errors = [];

if (!$name) $errors[] = 'Product name is required';

if (!$category) $errors[] = 'Category is required';

if ($price <= 0) $errors[] = 'Price must be greater than 0';

if (!$image) $errors[] = 'Image is required';

if (!empty($errors)) {

    echo json_encode(['success' => false, 'error' => implode(', ', $errors)]);

    exit;

}

// Insert product

try {

    $stmt = $mysqli->prepare("INSERT INTO products (name, category, price, image, description) VALUES (?, ?, ?, ?, ?)");

    $stmt->bind_param('ssdss', $name, $category, $price, $image, $description);

    

    if ($stmt->execute()) {

        echo json_encode([

            'success' => true, 

            'product_id' => $stmt->insert_id,

            'message' => 'Product added successfully'

        ]);

    } else {

        echo json_encode(['success' => false, 'error' => 'Database error: ' . $stmt->error]);

    }

} catch (Exception $e) {

    echo json_encode(['success' => false, 'error' => 'Failed to add product: ' . $e->getMessage()]);

}

?>