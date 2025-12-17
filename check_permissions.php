<?php

echo "<h2>File Permissions Check</h2>";

$files = [

    'add_products.php',

    'db.php',

    'login.php',

    'check_session.php'

];

foreach ($files as $file) {

    if (file_exists($file)) {

        $perms = fileperms($file);

        echo "$file: " . substr(sprintf('%o', $perms), -4) . "<br>";

    } else {

        echo "$file: NOT FOUND<br>";

    }

}

echo "<hr><h2>PHP Info:</h2>";

echo "PHP Version: " . phpversion() . "<br>";

echo "Session Save Path: " . session_save_path() . "<br>";

echo "Session Status: " . session_status() . "<br>";

echo "<hr><h2>Test Write Permission:</h2>";

$testFile = 'test_write.txt';

if (file_put_contents($testFile, 'test')) {

    echo "✅ Can write files<br>";

    unlink($testFile);

} else {

    echo "❌ Cannot write files<br>";

}

?>