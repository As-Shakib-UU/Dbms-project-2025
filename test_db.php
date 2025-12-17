<?php

require_once 'db.php';

// Test if connection works

if ($mysqli) {

    echo "✅ Database connected successfully!<br>";

    

    // Check if products table exists

    $result = $mysqli->query("SHOW TABLES LIKE 'products'");

    if ($result->num_rows > 0) {

        echo "✅ Products table exists<br>";

        

        // Count products

        $count = $mysqli->query("SELECT COUNT(*) as total FROM products");

        $row = $count->fetch_assoc();

        echo "📊 Total products in database: " . $row['total'] . "<br>";

        

        // Show sample products

        $sample = $mysqli->query("SELECT * FROM products LIMIT 3");

        echo "<br>Sample products:<br>";

        while($row = $sample->fetch_assoc()) {

            print_r($row);

            echo "<br>";

        }

    } else {

        echo "❌ Products table doesn't exist!";

    }

} else {

    echo "❌ Database connection failed";

}

?>