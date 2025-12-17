<?php 

session_start();

require_once 'db.php';

// Check if user is logged in

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'User') {

    header('Location: index.php');

    exit;

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>User Dashboard - ShopEase</title>

    <style>

        * {

            margin: 0;

            padding: 0;

            box-sizing: border-box;

        }

        body {

            font-family: Arial, sans-serif;

            background: #f5f5f5;

        }

        .topbar {

            background: #007bff;

            color: white;

            padding: 15px 30px;

            display: flex;

            justify-content: space-between;

            align-items: center;

            box-shadow: 0 2px 10px rgba(0,0,0,0.1);

        }

        .brand {

            display: flex;

            align-items: center;

            gap: 15px;

        }

        .brand img {

            width: 40px;

            height: 40px;

        }

        .brand h2 {

            font-size: 24px;

        }

        .btn {

            padding: 8px 16px;

            background: white;

            color: #007bff;

            border: none;

            border-radius: 4px;

            cursor: pointer;

            font-weight: bold;

        }

        .btn:hover {

            background: #f0f0f0;

        }

        .container {

            padding: 30px;

            max-width: 1200px;

            margin: 0 auto;

        }

        .card {

            background: white;

            border-radius: 8px;

            padding: 20px;

            margin-bottom: 20px;

            box-shadow: 0 2px 5px rgba(0,0,0,0.1);

        }

        .card h3 {

            margin-bottom: 15px;

            color: #333;

            border-bottom: 2px solid #007bff;

            padding-bottom: 10px;

            display: flex;

            justify-content: space-between;

            align-items: center;

        }

        .search-container {

            display: flex;

            gap: 10px;

            margin-bottom: 20px;

        }

        .search-input {

            flex: 1;

            padding: 10px 15px;

            border: 1px solid #ddd;

            border-radius: 25px;

            font-size: 14px;

        }

        .search-btn {

            padding: 10px 20px;

            background: #007bff;

            color: white;

            border: none;

            border-radius: 25px;

            cursor: pointer;

        }

        .category-filter {

            display: flex;

            gap: 10px;

            margin-bottom: 20px;

            flex-wrap: wrap;

        }

        .category-btn {

            padding: 8px 16px;

            background: #f8f9fa;

            border: 1px solid #ddd;

            border-radius: 20px;

            cursor: pointer;

            font-size: 14px;

        }

        .category-btn.active {

            background: #007bff;

            color: white;

            border-color: #007bff;

        }

        .grid {

            display: grid;

            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));

            gap: 20px;

            margin-top: 15px;

        }

        .product-card {

            border: 1px solid #ddd;

            padding: 15px;

            border-radius: 8px;

            text-align: center;

            background: white;

            transition: transform 0.3s, box-shadow 0.3s;

            display: flex;

            flex-direction: column;

        }

        .product-card:hover {

            transform: translateY(-5px);

            box-shadow: 0 5px 15px rgba(0,0,0,0.1);

        }

        .product-image-container {

            width: 100%;

            height: 180px;

            overflow: hidden;

            border-radius: 6px;

            margin-bottom: 15px;

            background: #f8f9fa;

            display: flex;

            align-items: center;

            justify-content: center;

        }

        .product-image {

            max-width: 100%;

            max-height: 100%;

            object-fit: contain;

        }

        .product-card h4 {

            margin-bottom: 8px;

            color: #333;

            font-size: 16px;

        }

        .product-card p {

            color: #666;

            margin-bottom: 10px;

            font-size: 14px;

        }

        .price {

            color: #28a745 !important;

            font-weight: bold;

            font-size: 16px !important;

            margin: 10px 0 !important;

        }

        .btn.small {

            padding: 8px 16px;

            font-size: 14px;

            margin-top: auto;

        }

        table {

            width: 100%;

            border-collapse: collapse;

            margin-top: 15px;

        }

        th, td {

            padding: 12px;

            text-align: left;

            border-bottom: 1px solid #ddd;

        }

        th {

            background: #f8f9fa;

            font-weight: bold;

            color: #333;

        }

        tr:hover {

            background: #f9f9f9;

        }

        .status {

            padding: 4px 8px;

            border-radius: 4px;

            font-size: 12px;

            font-weight: bold;

        }

        .status.placed {

            background: #cce5ff;

            color: #004085;

        }

        .status.delivered {

            background: #d4edda;

            color: #155724;

        }

        .status.refunded {

            background: #f8d7da;

            color: #721c24;

        }

        .modal {

            display: none;

            position: fixed;

            top: 0;

            left: 0;

            width: 100%;

            height: 100%;

            background: rgba(0,0,0,0.5);

            justify-content: center;

            align-items: center;

            z-index: 1000;

        }

        .modal-content {

            background: white;

            padding: 30px;

            border-radius: 8px;

            width: 90%;

            max-width: 500px;

        }

        .modal h3 {

            margin-bottom: 20px;

        }

        textarea {

            width: 100%;

            padding: 10px;

            border: 1px solid #ddd;

            border-radius: 4px;

            margin-bottom: 15px;

            min-height: 100px;

            font-family: Arial, sans-serif;

        }

        .no-results {

            text-align: center;

            padding: 40px;

            color: #666;

            font-size: 16px;

            grid-column: 1 / -1;

        }

    </style>

</head>

<body>

    <header class="topbar">

        <div class="brand">

            <img src="logo.png" alt="Logo">

            <h2>ShopEase - User Dashboard</h2>

        </div>

        <div>

            <span style="margin-right: 20px;">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</span>

            <button class="btn" onclick="logout()">Logout</button>

        </div>

    </header>

    <main class="container">

        <section class="card">

            <h3>Available Products</h3>

            <div class="search-container">

                <input type="text" id="searchInput" class="search-input" placeholder="Search products by name or category..." 

                       oninput="filterProducts()">

                <button class="search-btn" onclick="filterProducts()">🔍 Search</button>

            </div>

            

            <div class="category-filter">

                <button class="category-btn active" onclick="filterByCategory('all')">All</button>

                <button class="category-btn" onclick="filterByCategory('Electronics')">Electronics</button>

                <button class="category-btn" onclick="filterByCategory('Clothing')">Clothing</button>

                <button class="category-btn" onclick="filterByCategory('Footwear')">Footwear</button>

                <button class="category-btn" onclick="filterByCategory('Accessories')">Accessories</button>

                <button class="category-btn" onclick="filterByCategory('Daily Use')">Daily Use</button>

            </div>

            

            <div id="productsList" class="grid"></div>

        </section>

        <section class="card">

            <h3>Your Orders</h3>

            <table id="ordersTable">

                <thead>

                    <tr>

                        <th>Order ID</th>

                        <th>Product</th>

                        <th>Quantity</th>

                        <th>Total</th>

                        <th>Date</th>

                        <th>Status</th>

                        <th>Action</th>

                    </tr>

                </thead>

                <tbody id="ordersBody"></tbody>

            </table>

        </section>

        <section class="card">

            <h3>Your Return Requests</h3>

            <table id="requestsTable">

                <thead>

                    <tr>

                        <th>Request ID</th>

                        <th>Order ID</th>

                        <th>Reason</th>

                        <th>Date</th>

                        <th>Status</th>

                        <th>Refund</th>

                    </tr>

                </thead>

                <tbody id="requestsBody"></tbody>

            </table>

        </section>

    </main>

    <!-- Return Modal -->

    <div id="returnModal" class="modal">

        <div class="modal-content">

            <h3>Submit Return Request</h3>

            <form id="returnForm">

                <input type="hidden" id="modalOrderId">

                <label>Reason for Return:</label>

                <textarea id="returnReason" placeholder="Please explain why you want to return this product..." required></textarea>

                <div style="display: flex; gap: 10px; justify-content: flex-end;">

                    <button type="button" class="btn ghost" onclick="closeModal()">Cancel</button>

                    <button type="submit" class="btn">Submit Request</button>

                </div>

            </form>

        </div>

    </div>

    <script>

        let userId = <?php echo $_SESSION['user_id']; ?>;

        let allProducts = [];

        let currentCategory = 'all';

        

        // Load data on page load

        document.addEventListener('DOMContentLoaded', function() {

            loadProducts();

            loadOrders();

            loadReturnRequests();

        });

        

        async function loadProducts() {

            try {

                const response = await fetch('get_products.php');

                const data = await response.json();

                

                if (data.success && data.products.length > 0) {

                    allProducts = data.products;

                    displayProducts(allProducts);

                } else {

                    document.getElementById('productsList').innerHTML = '<div class="no-results">No products available.</div>';

                }

            } catch (error) {

                console.error('Error loading products:', error);

                document.getElementById('productsList').innerHTML = '<div class="no-results">Error loading products. Please try again.</div>';

            }

        }

        

        function displayProducts(products) {

            const container = document.getElementById('productsList');

            

            if (products.length === 0) {

                container.innerHTML = '<div class="no-results">No products found matching your search.</div>';

                return;

            }

            

            container.innerHTML = products.map(product => `

                <div class="product-card">

                    <div class="product-image-container">

                        <img src="images/${product.image || 'placeholder.png'}" 

                             alt="${product.name}" 

                             class="product-image"

                             onerror="this.onerror=null; this.src='images/placeholder.png'">

                    </div>

                    <h4>${product.name}</h4>

                    <p>Category: ${product.category || 'N/A'}</p>

                    <p class="price">Price: £${product.price}</p>

                    <button class="btn small" onclick="placeOrder(${product.id})">Buy Now</button>

                </div>

            `).join('');

        }

        

        function filterProducts() {

            const searchTerm = document.getElementById('searchInput').value.toLowerCase().trim();

            

            let filtered = allProducts;

            

            // Apply category filter

            if (currentCategory !== 'all') {

                filtered = filtered.filter(product => product.category === currentCategory);

            }

            

            // Apply search filter

            if (searchTerm) {

                filtered = filtered.filter(product => 

                    product.name.toLowerCase().includes(searchTerm) ||

                    (product.category && product.category.toLowerCase().includes(searchTerm))

                );

            }

            

            displayProducts(filtered);

        }

        

        function filterByCategory(category) {

            currentCategory = category;

            

            // Update active button

            document.querySelectorAll('.category-btn').forEach(btn => {

                btn.classList.remove('active');

            });

            event.target.classList.add('active');

            

            filterProducts();

        }

        

        async function placeOrder(productId) {

            if (confirm('Confirm purchase?')) {

                try {

                    const response = await fetch('orders.php', {

                        method: 'POST',

                        headers: {'Content-Type': 'application/json'},

                        body: JSON.stringify({

                            user_id: userId,

                            product_id: productId,

                            quantity: 1

                        })

                    });

                    const data = await response.json();

                    if (data.success) {

                        alert('Order placed successfully!');

                        loadOrders();

                    } else {

                        alert('Failed to place order: ' + data.error);

                    }

                } catch (error) {

                    alert('Network error. Please try again.');

                }

            }

        }

        

        async function loadOrders() {

            try {

                const response = await fetch(`orders.php?user_id=${userId}`);

                const data = await response.json();

                

                const tbody = document.getElementById('ordersBody');

                if (data.success && data.orders.length > 0) {

                    tbody.innerHTML = data.orders.map(order => `

                        <tr>

                            <td>${order.id}</td>

                            <td>${order.product}</td>

                            <td>${order.quantity}</td>

                            <td>£${order.total_price}</td>

                            <td>${order.date}</td>

                            <td><span class="status ${order.status.toLowerCase()}">${order.status}</span></td>

                            <td>

                                ${order.status === 'Delivered' ? 

                                    `<button class="btn small" onclick="openReturnModal(${order.id})">Return</button>` : 

                                    'Not eligible'

                                }

                            </td>

                        </tr>

                    `).join('');

                } else {

                    tbody.innerHTML = '<tr><td colspan="7">No orders found.</td></tr>';

                }

            } catch (error) {

                console.error('Error loading orders:', error);

            }

        }

        

        async function loadReturnRequests() {

            try {

                const response = await fetch(`requests.php?user_id=${userId}`);

                const data = await response.json();

                

                const tbody = document.getElementById('requestsBody');

                if (data.success && data.requests.length > 0) {

                    tbody.innerHTML = data.requests.map(request => `

                        <tr>

                            <td>${request.id}</td>

                            <td>${request.order_id}</td>

                            <td>${request.reason}</td>

                            <td>${request.date}</td>

                            <td><span class="status ${request.status.toLowerCase()}">${request.status}</span></td>

                            <td>

                                ${request.status === 'Approved' ? 

                                    `<span style="color:green">£${request.total_price || 0}</span>` : 

                                    '-'

                                }

                            </td>

                        </tr>

                    `).join('');

                } else {

                    tbody.innerHTML = '<tr><td colspan="6">No return requests.</td></tr>';

                }

            } catch (error) {

                console.error('Error loading requests:', error);

            }

        }

        

        function openReturnModal(orderId) {

            document.getElementById('modalOrderId').value = orderId;

            document.getElementById('returnModal').style.display = 'flex';

        }

        

        function closeModal() {

            document.getElementById('returnModal').style.display = 'none';

            document.getElementById('returnReason').value = '';

        }

        

        async function submitReturnRequest(event) {

            event.preventDefault();

            

            const orderId = document.getElementById('modalOrderId').value;

            const reason = document.getElementById('returnReason').value;

            

            if (!reason.trim()) {

                alert('Please provide a reason for return');

                return;

            }

            

            try {

                const response = await fetch('requests.php', {

                    method: 'POST',

                    headers: {'Content-Type': 'application/json'},

                    body: JSON.stringify({

                        order_id: orderId,

                        reason: reason

                    })

                });

                

                const data = await response.json();

                if (data.success) {

                    alert('Return request submitted successfully!');

                    closeModal();

                    loadOrders();

                    loadReturnRequests();

                } else {

                    alert('Failed to submit request: ' + data.error);

                }

            } catch (error) {

                alert('Network error. Please try again.');

            }

        }

        

        function logout() {

            window.location.href = 'logout.php';

        }

        

        // Attach form submit handler

        document.getElementById('returnForm').addEventListener('submit', submitReturnRequest);

        

        // Close modal when clicking outside

        document.getElementById('returnModal').addEventListener('click', function(e) {

            if (e.target === this) {

                closeModal();

            }

        });

    </script>

</body>

</html>