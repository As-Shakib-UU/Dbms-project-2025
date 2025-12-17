<?php

// debug-login.php

ini_set('display_errors', 1);

ini_set('display_startup_errors', 1);

error_reporting(E_ALL);

echo "<h1>Debugging Login</h1>";

// Test 1: Can we require db.php?

echo "<h3>Test 1: Including db.php</h3>";

try {

    require_once 'db.php';

    echo "✅ db.php included successfully<br>";

    echo "json_response exists: " . (function_exists('json_response') ? 'YES' : 'NO') . "<br>";

} catch (Exception $e) {

    echo "❌ Error including db.php: " . $e->getMessage() . "<br>";

}

// Test 2: Database connection

echo "<h3>Test 2: Database Connection</h3>";

if (isset($mysqli)) {

    echo "✅ \$mysqli object exists<br>";

    echo "Connection error: " . ($mysqli->connect_error ?: 'None') . "<br>";

    

    // Test query

    $result = $mysqli->query("SELECT 1 as test");

    echo "Test query: " . ($result ? '✅ Success' : '❌ Failed: ' . $mysqli->error) . "<br>";

} else {

    echo "❌ \$mysqli not set<br>";

}

// Test 3: Direct login test

echo '<h3>Test 3: Direct Login API Call</h3>';

echo '<button onclick="testLogin()">Test Login with admin@example.com</button>';

echo '<pre id="result"></pre>';

?>

<script>

async function testLogin() {

    const result = document.getElementById('result');

    result.innerHTML = 'Testing...';

    

    try {

        const response = await fetch('login.php', {

            method: 'POST',

            headers: {'Content-Type': 'application/json'},

            body: JSON.stringify({

                email: 'admin@example.com',

                password: 'admin123'

            })

        });

        

        const text = await response.text();

        result.innerHTML = 'Status: ' + response.status + '\n\n' + text;

        

    } catch (error) {

        result.innerHTML = 'FETCH ERROR: ' + error.message;

    }

}

</script>