<?php

require_once 'db.php';

// Get all products

$query = "SELECT * FROM products";

$result = $mysqli->query($query);

echo "<!DOCTYPE html><html><head><title>Test Products</title>";

echo "<style>

    .product { border: 1px solid #ccc; padding: 15px; margin: 10px; display: inline-block; }

    img { max-width: 200px; max-height: 200px; }

</style></head><body>";

echo "<h1>Testing Product Display</h1>";

if ($result && $result->num_rows > 0) {

    echo "<p>Found: " . $result->num_rows . " products</p>";

    

    while($product = $result->fetch_assoc()) {

        echo "<div class='product'>";

        echo "<h3>ID: " . $product['id'] . " - " . $product['name'] . "</h3>";

        echo "<p>Category: " . $product['category'] . "</p>";

        echo "<p>Price: ₹" . $product['price'] . "</p>";

        

        $imagePath = "images/" . $product['image'];

        if (file_exists($imagePath)) {

            echo "<img src='$imagePath'><br>";

        } else {

            echo "<p style='color:red;'>Image missing: $imagePath</p>";

        }

        

        echo "</div>";

    }

} else {

    echo "<p style='color:red;'>NO PRODUCTS FOUND IN QUERY</p>";

    echo "<p>Error: " . ($mysqli->error ?? 'None') . "</p>";

}

echo "</body></html>";

?>