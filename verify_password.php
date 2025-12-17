<?php

require_once 'db.php';

// Check if password matches

$password = '123456';

$hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

if (password_verify($password, $hash)) {

    echo "✅ Password matches!";

} else {

    echo "❌ Password does not match!";

}

// Check users in database

$result = $mysqli->query("SELECT email, password FROM users");

while($row = $result->fetch_assoc()) {

    echo "<br>Email: " . $row['email'] . " - Hash: " . $row['password'];

}

?>