<?php

require_once 'db.php';

// Test the query directly

$result = $mysqli->query("

    SELECT r.*, o.total_price, u.name as user_name, 

           p.name as product_name, p.image,

           DATE(r.created_at) as date 

    FROM requests r 

    JOIN orders o ON r.order_id = o.id 

    JOIN users u ON r.user_id = u.id 

    JOIN products p ON o.product_id = p.id 

    ORDER BY r.created_at DESC

");

echo "<h2>Debug: Requests Data with Images</h2>";

echo "Number of requests: " . $result->num_rows . "<br><hr>";

while ($row = $result->fetch_assoc()) {

    echo "<div style='border:1px solid #ccc; padding:10px; margin:10px;'>";

    echo "<strong>Request ID:</strong> " . $row['id'] . "<br>";

    echo "<strong>User:</strong> " . $row['user_name'] . "<br>";

    echo "<strong>Product:</strong> " . $row['product_name'] . "<br>";

    echo "<strong>Image from DB:</strong> " . $row['image'] . "<br>";

    

    // Check if image exists

    $imagePath = $row['image'];

    if (!str_starts_with($imagePath, 'images/')) {

        $imagePath = 'images/' . $imagePath;

    }

    

    echo "<strong>Full path:</strong> $imagePath<br>";

    

    if (file_exists($imagePath)) {

        echo "<strong>Status:</strong> ✅ File exists<br>";

        echo "<img src='$imagePath' style='width:50px; height:50px; border:1px solid green;'>";

    } else {

        echo "<strong>Status:</strong> ❌ File NOT FOUND<br>";

        echo "<div style='width:50px; height:50px; background:red; color:white; text-align:center;'>Missing</div>";

    }

    

    echo "</div>";

}

// Also test the API endpoint

echo "<hr><h2>Test API Endpoint</h2>";

echo '<button onclick="testAPI()">Test requests.php API</button>';

echo '<div id="apiResult" style="margin-top:10px;"></div>';

?>

<script>

async function testAPI() {

    const resultDiv = document.getElementById('apiResult');

    resultDiv.innerHTML = "Testing...";

    

    try {

        const response = await fetch('requests.php');

        const data = await response.json();

        

        resultDiv.innerHTML = `<h3>API Response:</h3>`;

        resultDiv.innerHTML += `<pre>${JSON.stringify(data, null, 2)}</pre>`;

        

        // Show first request's image

        if (data.success && data.requests.length > 0) {

            const firstRequest = data.requests[0];

            resultDiv.innerHTML += `<h3>First Request Image Test:</h3>`;

            resultDiv.innerHTML += `

                <div>

                    <strong>Product:</strong> ${firstRequest.product_name}<br>

                    <strong>Image path:</strong> ${firstRequest.image}<br>

                    <img src="${firstRequest.image}" 

                         style="width:50px; height:50px; border:2px solid blue;"

                         onerror="this.onerror=null; this.style.border='2px solid red'; this.alt='Image not found';">

                </div>

            `;

        }

    } catch (error) {

        resultDiv.innerHTML = `Error: ${error.message}`;

    }

}

</script>