<?php

// Test if we can reach the add_products.php file

$url = 'https://returnrefundbyn.infinityfreeapp.com/add_products.php';

// Test 1: Simple file_exists

echo "<h2>Testing API Connection</h2>";

echo "API URL: $url<br>";

// Test 2: Check if file exists on server

if (file_exists(__DIR__ . '/add_products.php')) {

    echo "✅ add_products.php exists on server<br>";

} else {

    echo "❌ add_products.php NOT FOUND on server<br>";

}

// Test 3: Check file permissions

echo "File permissions: " . decoct(fileperms(__DIR__ . '/add_products.php') & 0777) . "<br>";

// Test 4: Try a simple GET request to check CORS

echo "<hr><h3>Testing Direct HTTP Request...</h3>";

$ch = curl_init($url);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

curl_setopt($ch, CURLOPT_HEADER, true);

curl_setopt($ch, CURLOPT_NOBODY, true);

curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);

$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

echo "HTTP Status Code: $httpCode<br>";

if ($httpCode == 405) {

    echo "✅ API is reachable (returns 405 Method Not Allowed for GET, which is expected)<br>";

} else if ($httpCode == 200) {

    echo "⚠️ API returns 200 for GET (should return 405)<br>";

} else if ($httpCode == 0) {

    echo "❌ Cannot connect to API (Network error)<br>";

    echo "This suggests CORS or server configuration issue<br>";

} else {

    echo "HTTP Response Code: $httpCode<br>";

}

?>