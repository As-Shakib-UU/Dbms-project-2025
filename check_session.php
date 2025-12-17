<?php

session_start();

header('Content-Type: application/json');

echo json_encode([

    'session_id' => session_id(),

    'session_data' => $_SESSION,

    'cookies_received' => $_COOKIE,

    'logged_in' => isset($_SESSION['user_id']),

    'is_admin' => isset($_SESSION['role']) && $_SESSION['role'] === 'Admin'

]);

?>