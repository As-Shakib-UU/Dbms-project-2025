<?php

session_start();

require_once 'db.php';

// Check if admin is logged in

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {

    header('Location: index.php');

    exit;

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Products - ShopEase Admin</title>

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

            background: #28a745;

            color: white;

            padding: 15px 30px;

            display: flex;

            justify-content: space-between;

            align-items: center;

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

            color: #28a745;

            border: none;

            border-radius: 4px;

            cursor: pointer;

            font-weight: bold;

            margin-left: 10px;

        }

        .btn:hover {

            background: #f0f0f0;

        }

        .btn.red {

            background: #dc3545;

            color: white;

        }

        .btn.red:hover {

            background: #c82333;

        }

        .btn.blue {

            background: #007bff;

            color: white;

        }

        .btn.blue:hover {

            background: #0056b3;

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

            border-bottom: 2px solid #28a745;

            padding-bottom: 10px;

        }

        .form-grid {

            display: grid;

            grid-template-columns: repeat(2, 1fr);

            gap: 15px;

            margin-top: 15px;

        }

        .form-group {

            display: flex;

            flex-direction: column;

        }

        .form-group label {

            margin-bottom: 5px;

            font-weight: bold;

            color: #333;

        }

        .form-group input, .form-group select {

            padding: 10px;

            border: 1px solid #ddd;

            border-radius: 4px;

            font-size: 14px;

        }

        .form-group.full-width {

            grid-column: 1 / -1;

        }

        .form-actions {

            grid-column: 1 / -1;

            display: flex;

            justify-content: flex-end;

            gap: 10px;

            margin-top: 10px;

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

        }

        tr:hover {

            background: #f9f9f9;

        }

        .product-image {

            width: 60px;

            height: 60px;

            object-fit: cover;

            border-radius: 4px;

            border: 1px solid #ddd;

        }

        .actions {

            display: flex;

            gap: 5px;

        }

        .message {

            padding: 10px;

            margin: 10px 0;

            border-radius: 4px;

            text-align: center;

            font-weight: bold;

        }

        .success {

            background: #d4edda;

            color: #155724;

            border: 1px solid #c3e6cb;

        }

        .error {

            background: #f8d7da;

            color: #721c24;

            border: 1px solid #f5c6cb;

        }

    </style>

</head>

<body>

    <header class="topbar">

        <div class="brand">

            <img src="logo.png" alt="Logo">

            <h2>ShopEase - Product Management</h2>

        </div>

        <div>

            <button class="btn blue" onclick="location.href='admin_dashboard.php'">← Back to Dashboard</button>

            <button class="btn" onclick="logout()">Logout</button>

        </div>

    </header>

    <main class="container">

        <section class="card">

            <h3>Add New Product</h3>

            <form id="addProductForm">

                <div class="form-grid">

                    <div class="form-group">

                        <label>Product Name:</label>

                        <input type="text" id="productName" required>

                    </div>

                    <div class="form-group">

                        <label>Category:</label>

                        <select id="productCategory" required>

                            <option value="">Select Category</option>

                            <option value="Electronics">Electronics</option>

                            <option value="Clothing">Clothing</option>

                            <option value="Footwear">Footwear</option>

                            <option value="Accessories">Accessories</option>

                            <option value="Daily Use">Daily Use</option>

                            <option value="Home">Home</option>

                            <option value="Fitness">Fitness</option>

                            <option value="Books">Books</option>

                        </select>

                    </div>

                    <div class="form-group">

                        <label>Price (£):</label>

                        <input type="number" step="0.01" min="0" id="productPrice" required>

                    </div>

                    <div class="form-group">

                        <label>Image File Name:</label>

                        <input type="text" id="productImage" placeholder="example.jpg" required>

                        <small style="color: #666; margin-top: 5px;">Upload image to /images/ folder via FTP first</small>

                    </div>

                    <div class="form-group full-width">

                        <label>Description :</label>

                        <textarea id="productDescription" rows="3" placeholder="Enter product description..."></textarea>

                    </div>

                    <div class="form-actions">

                        <button type="reset" class="btn">Clear</button>

                        <button type="submit" class="btn blue">Add Product</button>

                    </div>

                </div>

            </form>

        </section>

        <section class="card">

            <h3>All Products </h3>

            <div id="messageContainer"></div>

            <table id="productsTable">

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Image</th>

                        <th>Name</th>

                        <th>Category</th>

                        <th>Price</th>

                        <th>Added On</th>

                        <th>Actions</th>

                    </tr>

                </thead>

                <tbody id="productsBody">

                    <!-- Products will be loaded here -->

                </tbody>

            </table>

        </section>

    </main>

    <script>

        // Load products on page load

        document.addEventListener('DOMContentLoaded', loadProducts);

        

        async function loadProducts() {

            try {

                const response = await fetch('get_products.php');

                const data = await response.json();

                

                const tbody = document.getElementById('productsBody');

                if (data.success && data.products.length > 0) {

                    tbody.innerHTML = data.products.map(product => `

                        <tr>

                            <td>${product.id}</td>

                            <td>

                                <img src="images/${product.image || 'placeholder.png'}" 

                                     alt="${product.name}" 

                                     class="product-image"

                                     onerror="this.onerror=null; this.src='images/placeholder.png'">

                            </td>

                            <td>${product.name}</td>

                            <td>${product.category || 'N/A'}</td>

                            <td>£${product.price}</td>

                            <td>${product.created_at ? product.created_at.substring(0, 10) : 'N/A'}</td>

                            <td class="actions">

                                <button class="btn" onclick="editProduct(${product.id})">Edit</button>

                                <button class="btn red" onclick="deleteProduct(${product.id})">Delete</button>

                            </td>

                        </tr>

                    `).join('');

                } else {

                    tbody.innerHTML = '<tr><td colspan="7" style="text-align: center; padding: 30px; color: #666;">No products found.</td></tr>';

                }

            } catch (error) {

                console.error('Error loading products:', error);

                document.getElementById('productsBody').innerHTML = 

                    '<tr><td colspan="7" style="text-align: center; padding: 30px; color: #dc3545;">Error loading products.</td></tr>';

            }

        }

        

        // Add product form submission

        document.getElementById('addProductForm').addEventListener('submit', async function(e) {

            e.preventDefault();

            

            const product = {

                name: document.getElementById('productName').value.trim(),

                category: document.getElementById('productCategory').value,

                price: parseFloat(document.getElementById('productPrice').value),

                image: document.getElementById('productImage').value.trim(),

                description: document.getElementById('productDescription').value.trim()

            };

            

            // Validation

            if (!product.name || !product.category || product.price <= 0 || !product.image) {

                showMessage('Please fill all required fields correctly.', 'error');

                return;

            }

            

            try {

                const response = await fetch('add_product.php', {

                    method: 'POST',

                    headers: {'Content-Type': 'application/json'},

                    body: JSON.stringify(product)

                });

                

                const data = await response.json();

                if (data.success) {

                    showMessage('Product added successfully!', 'success');

                    document.getElementById('addProductForm').reset();

                    loadProducts(); // Refresh list

                } else {

                    showMessage('Error: ' + data.error, 'error');

                }

            } catch (error) {

                showMessage('Network error. Please try again.', 'error');

            }

        });

        

        function editProduct(id) {

            showMessage('Edit feature coming soon! Product ID: ' + id, 'success');

        }

        

        async function deleteProduct(id) {

            if (!confirm('Are you sure you want to delete this product?\nThis action cannot be undone.')) {

                return;

            }

            

            try {

                const response = await fetch('delete_product.php', {

                    method: 'POST',

                    headers: {'Content-Type': 'application/json'},

                    body: JSON.stringify({product_id: id})

                });

                

                const data = await response.json();

                if (data.success) {

                    showMessage('Product deleted successfully!', 'success');

                    loadProducts(); // Refresh list

                } else {

                    showMessage('Error: ' + data.error, 'error');

                }

            } catch (error) {

                showMessage('Network error. Please try again.', 'error');

            }

        }

        

        function showMessage(text, type) {

            const container = document.getElementById('messageContainer');

            container.innerHTML = `<div class="message ${type}">${text}</div>`;

            

            // Auto-hide after 5 seconds

            setTimeout(() => {

                container.innerHTML = '';

            }, 5000);

        }

        

        function logout() {

            window.location.href = 'logout.php';

        }

    </script>

</body>

</html>