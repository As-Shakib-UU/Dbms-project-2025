<?php

require_once 'db.php';

header('Content-Type: application/json');

// Enable error reporting for debugging

error_reporting(E_ALL);

ini_set('display_errors', 1);

try {

    $result = $mysqli->query("SELECT id, name, category, price, image, description, created_at FROM products ORDER BY name");

    

    if (!$result) {

        throw new Exception("Query failed: " . $mysqli->error);

    }

    

    $products = [];

    

    while ($row = $result->fetch_assoc()) {

        $products[] = $row;

    }

    

    echo json_encode([

        'success' => true,

        'products' => $products,

        'count' => count($products)

    ]);

    

} catch (Exception $e) {

    // Log the error

    error_log("Product fetch error: " . $e->getMessage());

    

    echo json_encode([

        'success' => false,

        'error' => 'Failed to fetch products: ' . $e->getMessage(),

        'mysql_error' => $mysqli->error ?? 'None'

    ]);

}

?>