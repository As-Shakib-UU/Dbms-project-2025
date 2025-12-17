<?php

// Simple API test without any dependencies

header('Content-Type: application/json');

header('Access-Control-Allow-Origin: *');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {

    exit(0);

}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $input = file_get_contents('php://input');

    $data = json_decode($input, true);

    

    echo json_encode([

        'success' => true,

        'message' => 'POST received successfully',

        'data_received' => $data,

        'content_type' => $_SERVER['CONTENT_TYPE'] ?? 'none',

        'input_length' => strlen($input),

        'timestamp' => date('Y-m-d H:i:s')

    ]);

} else {

    echo json_encode([

        'success' => false,

        'error' => 'Use POST method',

        'method' => $_SERVER['REQUEST_METHOD']

    ]);

}

?>