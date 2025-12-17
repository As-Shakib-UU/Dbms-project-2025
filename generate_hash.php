<?php

// Change this to your desired password

$your_password = 'dbms2025'; // ← CHANGE THIS TO YOUR PASSWORD

// Generate bcrypt hash

$hash = password_hash($your_password, PASSWORD_BCRYPT, ['cost' => 10]);

echo "<h2>Password Hash Generator</h2>";

echo "Your password: <strong>$your_password</strong><br>";

echo "Generated hash: <code style='background:#f0f0f0;padding:10px;display:block;'>$hash</code><br>";

echo "Copy the hash above for your SQL query.<br><br>";

echo "<h3>Test Verification:</h3>";

if (password_verify($your_password, $hash)) {

    echo "✅ Password '$your_password' matches the generated hash!";

} else {

    echo "❌ Verification failed!";

}

?>