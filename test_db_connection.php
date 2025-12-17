<?php

// test_db_connection.php

// Copy this entire code and upload to your htdocs folder

ini_set('display_errors', 1);

ini_set('display_startup_errors', 1);

error_reporting(E_ALL);

echo "<!DOCTYPE html>";

echo "<html>";

echo "<head>";

echo "<style>";

echo "body { font-family: Arial, sans-serif; margin: 40px; background: #f5f5f5; }";

echo ".container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }";

echo ".success { color: green; font-weight: bold; }";

echo ".error { color: red; font-weight: bold; }";

echo ".info { background: #e7f3ff; padding: 10px; border-left: 4px solid #2196F3; margin: 10px 0; }";

echo "pre { background: #f0f0f0; padding: 10px; border-radius: 5px; overflow-x: auto; }";

echo "button { background: #4CAF50; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; margin: 5px; }";

echo "button:hover { background: #45a049; }";

echo "</style>";

echo "</head>";

echo "<body>";

echo "<div class='container'>";

echo "<h1>🛠️ Database Connection Test</h1>";

// Test 1: Try to include db.php

echo "<h2>📋 Test 1: Including db.php</h2>";

try {

    @include 'db.php';

    if (isset($mysqli)) {

        echo "<p class='success'>✅ db.php included successfully</p>";

        echo "<div class='info'>";

        echo "Connection object created: " . get_class($mysqli) . "<br>";

        echo "Connection error: " . ($mysqli->connect_error ?: 'None') . "<br>";

        echo "</div>";

    } else {

        echo "<p class='error'>❌ db.php included but \$mysqli not set</p>";

    }

} catch (Exception $e) {

    echo "<p class='error'>❌ Error including db.php: " . $e->getMessage() . "</p>";

}

// Test 2: Check connection

echo "<h2>🔌 Test 2: Testing Connection</h2>";

if (isset($mysqli) && $mysqli) {

    if ($mysqli->connect_error) {

        echo "<p class='error'>❌ Connection failed: " . $mysqli->connect_error . "</p>";

        echo "<div class='info'>";

        echo "Error code: " . $mysqli->connect_errno . "<br>";

        echo "</div>";

    } else {

        echo "<p class='success'>✅ Database connected successfully!</p>";

        

        // Test 3: Check if we can query

        echo "<h2>📊 Test 3: Testing Query</h2>";

        $result = $mysqli->query("SELECT 1 as test");

        if ($result) {

            echo "<p class='success'>✅ Basic query test passed</p>";

            $row = $result->fetch_assoc();

            echo "<div class='info'>";

            echo "Test query returned: " . $row['test'] . "<br>";

            echo "</div>";

        } else {

            echo "<p class='error'>❌ Query failed: " . $mysqli->error . "</p>";

        }

        

        // Test 4: Check users table

        echo "<h2>👥 Test 4: Checking Users Table</h2>";

        $result = $mysqli->query("SHOW TABLES LIKE 'users'");

        if ($result && $result->num_rows > 0) {

            echo "<p class='success'>✅ Users table exists</p>";

            

            // Count users

            $count_result = $mysqli->query("SELECT COUNT(*) as count FROM users");

            if ($count_result) {

                $count = $count_result->fetch_assoc()['count'];

                echo "<div class='info'>";

                echo "Total users in database: " . $count . "<br>";

                echo "</div>";

                

                // Show sample users

                $users_result = $mysqli->query("SELECT id, name, email, role FROM users LIMIT 5");

                if ($users_result && $users_result->num_rows > 0) {

                    echo "<h3>Sample Users:</h3>";

                    echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse;'>";

                    echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th></tr>";

                    while ($user = $users_result->fetch_assoc()) {

                        echo "<tr>";

                        echo "<td>" . htmlspecialchars($user['id']) . "</td>";

                        echo "<td>" . htmlspecialchars($user['name']) . "</td>";

                        echo "<td>" . htmlspecialchars($user['email']) . "</td>";

                        echo "<td>" . htmlspecialchars($user['role']) . "</td>";

                        echo "</tr>";

                    }

                    echo "</table>";

                }

            }

        } else {

            echo "<p class='error'>❌ Users table doesn't exist</p>";

            echo "<div class='info'>";

            echo "You need to import the install.sql file via phpMyAdmin<br>";

            echo "</div>";

        }

        

        // Test 5: Check all tables

        echo "<h2>🗃️ Test 5: All Tables in Database</h2>";

        $result = $mysqli->query("SHOW TABLES");

        if ($result && $result->num_rows > 0) {

            echo "<p class='success'>✅ Found " . $result->num_rows . " table(s):</p>";

            echo "<ul>";

            while ($row = $result->fetch_array()) {

                echo "<li>" . $row[0] . "</li>";

            }

            echo "</ul>";

        } else {

            echo "<p class='error'>❌ No tables found</p>";

        }

    }

} else {

    echo "<p class='error'>❌ \$mysqli object not available for testing</p>";

}

// Test 6: Direct connection test (if db.php failed)

echo "<h2>🔧 Test 6: Manual Connection Test</h2>";

echo "<form method='POST'>";

echo "<div class='info'>";

echo "<h3>Enter your database credentials:</h3>";

echo "Host: <input type='text' name='host' placeholder='sqlXXX.infinityfree.com' style='width:300px; padding:5px; margin:5px;'><br>";

echo "Username: <input type='text' name='user' placeholder='if0_XXXXXXX' style='width:300px; padding:5px; margin:5px;'><br>";

echo "Password: <input type='password' name='pass' placeholder='Your password' style='width:300px; padding:5px; margin:5px;'><br>";

echo "Database: <input type='text' name='db' placeholder='if0_XXXXXXX_dbname' style='width:300px; padding:5px; margin:5px;'><br>";

echo "<button type='submit' name='test_manual'>Test Manual Connection</button>";

echo "</div>";

echo "</form>";

if (isset($_POST['test_manual'])) {

    $host = $_POST['host'] ?? '';

    $user = $_POST['user'] ?? '';

    $pass = $_POST['pass'] ?? '';

    $db = $_POST['db'] ?? '';

    

    echo "<h3>Manual Test Results:</h3>";

    echo "<pre>";

    echo "Host: $host\n";

    echo "User: $user\n";

    echo "Database: $db\n";

    echo "</pre>";

    

    $test_conn = @new mysqli($host, $user, $pass, $db);

    

    if ($test_conn->connect_error) {

        echo "<p class='error'>❌ Manual connection failed: " . $test_conn->connect_error . "</p>";

        echo "<div class='info'>";

        echo "<h4>Common Issues:</h4>";

        echo "1. Wrong hostname (should be like sqlXXX.infinityfree.com)<br>";

        echo "2. Wrong username (starts with if0_)<br>";

        echo "3. Wrong password (click 'Show' in InfinityFree)<br>";

        echo "4. Database doesn't exist<br>";

        echo "5. Server is down or blocked<br>";

        echo "</div>";

    } else {

        echo "<p class='success'>✅ Manual connection successful!</p>";

        echo "<div class='info'>";

        echo "Your credentials are correct! Update your db.php with these.<br>";

        echo "</div>";

        $test_conn->close();

    }

}

// Show current db.php content (if exists)

echo "<h2>📄 Test 7: Current db.php Content</h2>";

if (file_exists('db.php')) {

    echo "<pre>";

    $content = file_get_contents('db.php');

    // Hide password for security

    $content = preg_replace('/\$DB_PASS\s*=\s*[\'"][^\'"]*[\'"]/', '$DB_PASS = \'[HIDDEN]\'', $content);

    echo htmlspecialchars($content);

    echo "</pre>";

} else {

    echo "<p class='error'>❌ db.php file not found</p>";

}

echo "<hr>";

echo "<h2>🎯 Quick Actions</h2>";

echo "<button onclick=\"location.href='debug-login.php'\">Test Login Page</button>";

echo "<button onclick=\"location.href='index.php'\">Go to Main Site</button>";

echo "<button onclick=\"location.href='test-simple.php'\">Test PHP</button>";

echo "<hr>";

echo "<h2>📝 Instructions</h2>";

echo "<div class='info'>";

echo "<ol>";

echo "<li>If Test 2 fails, your database credentials in db.php are wrong</li>";

echo "<li>Login to InfinityFree control panel → MySQL Databases</li>";

echo "<li>Copy EXACT hostname, username, password, and database name</li>";

echo "<li>Update db.php with these values</li>";

echo "<li>Refresh this page to test again</li>";

echo "</ol>";

echo "</div>";

echo "</div>";

echo "</body>";

echo "</html>";

?>