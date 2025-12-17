<?php 

session_start();

require_once 'db.php';

// Check if admin is logged in

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {

    // Clear session if not admin

    session_destroy();

    header('Location: index.php');

    exit;

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard - ShopEase</title>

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

            text-decoration: none;

            display: inline-block;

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

            max-width: 1400px;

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

            display: flex;

            justify-content: space-between;

            align-items: center;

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

        .status {

            padding: 4px 8px;

            border-radius: 4px;

            font-size: 12px;

            font-weight: bold;

        }

        .status.pending {

            background: #fff3cd;

            color: #856404;

        }

        .status.approved {

            background: #d4edda;

            color: #155724;

        }

        .status.rejected {

            background: #f8d7da;

            color: #721c24;

        }

        .status.delivered {

            background: #d4edda;

            color: #155724;

        }

        .status.refunded {

            background: #f8d7da;

            color: #721c24;

        }

        .status.placed {

            background: #cce5ff;

            color: #004085;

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

            max-height: 80vh;

            overflow-y: auto;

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

        .stats {

            display: grid;

            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));

            gap: 20px;

            margin-top: 20px;

        }

        .stat-card {

            background: #f8f9fa;

            padding: 20px;

            border-radius: 8px;

            text-align: center;

            transition: transform 0.3s;

        }

        .stat-card:hover {

            transform: translateY(-5px);

        }

        .stat-card h4 {

            color: #666;

            margin-bottom: 10px;

            font-size: 14px;

        }

        .stat-card p {

            font-size: 24px;

            font-weight: bold;

            color: #28a745;

        }

        .action-buttons {

            display: flex;

            gap: 5px;

        }

        .product-image-small {

            width: 50px;

            height: 50px;

            object-fit: cover;

            border-radius: 4px;

            border: 1px solid #ddd;

        }

        .admin-actions {

            display: flex;

            gap: 10px;

            margin-top: 20px;

            flex-wrap: wrap;

        }

        .admin-actions .btn {

            margin-left: 0;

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

        .info {

            background: #d1ecf1;

            color: #0c5460;

            border: 1px solid #bee5eb;

        }

        .search-container {

            margin-bottom: 20px;

        }

        .search-input {

            width: 100%;

            padding: 10px 15px;

            border: 1px solid #ddd;

            border-radius: 25px;

            font-size: 14px;

        }

        .table-actions {

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 15px;

        }

        .filter-buttons {

            display: flex;

            gap: 10px;

            flex-wrap: wrap;

        }

        .filter-btn {

            padding: 6px 12px;

            background: #f8f9fa;

            border: 1px solid #ddd;

            border-radius: 20px;

            cursor: pointer;

            font-size: 13px;

        }

        .filter-btn.active {

            background: #28a745;

            color: white;

            border-color: #28a745;

        }

    </style>

</head>

<body>

    <header class="topbar">

        <div class="brand">

            <img src="logo.png" alt="Logo">

            <h2>ShopEase - Admin Dashboard</h2>

        </div>

        <div>

            <span style="margin-right: 20px;">Welcome, Admin <?php echo htmlspecialchars($_SESSION['name']); ?>!</span>

            <a href="admin_products.php" class="btn blue">Manage Products</a>

            <button class="btn" onclick="logout()">Logout</button>

        </div>

    </header>

    <main class="container">

        <div id="messageContainer"></div>

        

        <section class="card">

            <h3>Dashboard Statistics</h3>

            <div class="stats" id="statsContainer">

                <!-- Stats will be loaded here -->

            </div>

        </section>

        <section class="card">

            <div class="table-actions">

                <h3 style="margin: 0;">All Return Requests</h3>

                <div class="filter-buttons">

                    <button class="filter-btn active" onclick="filterRequests('all')">All</button>

                    <button class="filter-btn" onclick="filterRequests('pending')">Pending</button>

                    <button class="filter-btn" onclick="filterRequests('approved')">Approved</button>

                    <button class="filter-btn" onclick="filterRequests('rejected')">Rejected</button>

                </div>

            </div>

            <div class="search-container">

                <input type="text" id="searchRequests" class="search-input" placeholder="Search requests by user, product, or reason..." 

                       oninput="filterRequests()">

            </div>

            <table id="requestsTable">

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>User</th>

                        <th>Order ID</th>

                        <th>Product</th>


                        <th>Reason</th>

                        <th>Amount</th>

                        <th>Date</th>

                        <th>Status</th>

                        <th>Actions</th>

                    </tr>

                </thead>

                <tbody id="requestsBody">

                    <!-- Data will be loaded here -->

                </tbody>

            </table>

        </section>

        <section class="card">

            <h3>All Orders</h3>

            <table id="ordersTable">

                <thead>

                    <tr>

                        <th>Order ID</th>

                        <th>User</th>

                        <th>Product</th>

                        <th>Quantity</th>

                        <th>Total</th>

                        <th>Date</th>

                        <th>Status</th>

                        <th>Actions</th>

                    </tr>

                </thead>

                <tbody id="ordersBody">

                    <!-- Orders will be loaded here -->

                </tbody>

            </table>

        </section>

        <section class="card">

            <h3>Refund Records</h3>

            <table id="refundsTable">

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Request ID</th>

                        <th>User</th>

                        <th>Amount</th>

                        <th>Date</th>

                        <th>Status</th>

                    </tr>

                </thead>

                <tbody id="refundsBody">

                    <!-- Refunds will be loaded here -->

                </tbody>

            </table>

        </section>

        <div class="admin-actions">

            <button class="btn" onclick="location.href='admin_products.php'">➕ Add New Products</button>

            <button class="btn" onclick="generateReport()">📊 Generate Report</button>

            <button class="btn" onclick="markAllDelivered()">🚚 Mark All as Delivered</button>

            <button class="btn red" onclick="clearTestData()">🧹 Clear Test Data</button>

        </div>

    </main>

    <!-- Action Modal -->

    <div id="actionModal" class="modal">

        <div class="modal-content">

            <h3 id="modalTitle">Process Return Request</h3>

            <form id="actionForm">

                <input type="hidden" id="modalRequestId">

                <input type="hidden" id="modalAction">

                <div id="requestDetails" style="margin-bottom: 15px; padding: 10px; background: #f8f9fa; border-radius: 4px;"></div>

                <label id="modalNoteLabel">Admin Note:</label>

                <textarea id="adminNote" placeholder="Enter notes for this action..." required></textarea>

                <div style="display: flex; gap: 10px; justify-content: flex-end;">

                    <button type="button" class="btn" onclick="closeModal()">Cancel</button>

                    <button type="submit" class="btn" id="modalSubmitBtn">Submit</button>

                </div>

            </form>

        </div>

    </div>

    <script>

        let allRequests = [];

        let currentFilter = 'all';

        let allOrders = [];

        

        // Load data on page load

        document.addEventListener('DOMContentLoaded', function() {

            loadStatistics();

            loadRequests();

            loadOrders();

            loadRefunds();

        });

        

        async function loadStatistics() {

            try {

                const response = await fetch('admin_stats.php');

                const data = await response.json();

                

                if (data.success) {

                    document.getElementById('statsContainer').innerHTML = `

                        <div class="stat-card">

                            <h4>Pending Requests</h4>

                            <p>${data.pending_requests}</p>

                        </div>

                        <div class="stat-card">

                            <h4>Total Refunds</h4>

                            <p>£${data.total_refunds}</p>

                        </div>

                        <div class="stat-card">

                            <h4>Approved Requests</h4>

                            <p>${data.approved_requests}</p>

                        </div>

                        <div class="stat-card">

                            <h4>Total Users</h4>

                            <p>${data.total_users}</p>

                        </div>

                        <div class="stat-card">

                            <h4>Total Products</h4>

                            <p>${data.total_products || '0'}</p>

                        </div>

                        <div class="stat-card">

                            <h4>Total Orders</h4>

                            <p>${data.total_orders || '0'}</p>

                        </div>

                    `;

                }

            } catch (error) {

                console.error('Error loading statistics:', error);

            }

        }

        

        async function loadRequests() {

            try {

                const response = await fetch('requests.php');

                const data = await response.json();

                

                if (data.success && data.requests.length > 0) {

                    allRequests = data.requests;

                    filterRequests();

                } else {

                    document.getElementById('requestsBody').innerHTML = 

                        '<tr><td colspan="10" style="text-align: center; padding: 30px; color: #666;">No return requests found.</td></tr>';

                }

            } catch (error) {

                console.error('Error loading requests:', error);

                document.getElementById('requestsBody').innerHTML = 

                    '<tr><td colspan="10" style="text-align: center; padding: 30px; color: #dc3545;">Error loading requests.</td></tr>';

            }

        }

        

        function filterRequests(filter = currentFilter) {

            currentFilter = filter;

            

            // Update active filter button

            document.querySelectorAll('.filter-btn').forEach(btn => {

                btn.classList.remove('active');

            });

            event?.target.classList.add('active');

            

            const searchTerm = document.getElementById('searchRequests').value.toLowerCase().trim();

            let filtered = allRequests;

            

            // Apply status filter

            if (filter === 'pending') {

                filtered = filtered.filter(request => request.status === 'Pending');

            } else if (filter === 'approved') {

                filtered = filtered.filter(request => request.status === 'Approved');

            } else if (filter === 'rejected') {

                filtered = filtered.filter(request => request.status === 'Rejected');

            }

            

            // Apply search filter

            if (searchTerm) {

                filtered = filtered.filter(request => 

                    (request.user_name && request.user_name.toLowerCase().includes(searchTerm)) ||

                    (request.product_name && request.product_name.toLowerCase().includes(searchTerm)) ||

                    (request.reason && request.reason.toLowerCase().includes(searchTerm)) ||

                    (request.order_id && request.order_id.toString().includes(searchTerm))

                );

            }

            

            displayRequests(filtered);

        }

        

        function displayRequests(requests) {

            const tbody = document.getElementById('requestsBody');

            

            if (requests.length === 0) {

                tbody.innerHTML = '<tr><td colspan="9" style="text-align: center; padding: 30px; color: #666;">No matching requests found.</td></tr>';

                return;

            }

            

            tbody.innerHTML = requests.map(request => `

                <tr>

                    <td>${request.id}</td>

                    <td>${request.user_name || 'User'}</td>

                    <td>${request.order_id}</td>

                    <td>${request.product_name || 'Product'}</td>

         

       



 


                    

                    <td title="${request.reason || ''}">

                        ${(request.reason || '').substring(0, 50)}${request.reason && request.reason.length > 50 ? '...' : ''}

                    </td>

                    <td>£${request.total_price || 0}</td>

                    <td>${request.date || request.created_at?.substring(0, 10) || 'N/A'}</td>

                    <td><span class="status ${request.status.toLowerCase()}">${request.status}</span></td>

                    <td class="action-buttons">

                        ${request.status === 'Pending' ? 

                            `<button class="btn" onclick="openActionModal(${request.id}, 'approve')">Approve</button>

                             <button class="btn red" onclick="openActionModal(${request.id}, 'reject')">Reject</button>` :

                            '<span style="color: #666;">Processed</span>'

                        }

                    </td>

                </tr>

            `).join('');

        }

        

        async function loadOrders() {

            try {

                const response = await fetch('orders.php');

                const data = await response.json();

                

                const tbody = document.getElementById('ordersBody');

                if (data.success && data.orders.length > 0) {

                    allOrders = data.orders;

                    tbody.innerHTML = data.orders.map(order => `

                        <tr>

                            <td>${order.id}</td>

                            <td>${order.user_name || 'User'}</td>

                            <td>${order.product}</td>

                            <td>${order.quantity}</td>

                            <td>£${order.total_price}</td>

                            <td>${order.date}</td>

                            <td><span class="status ${order.status.toLowerCase()}">${order.status}</span></td>

                            <td>

                                ${order.status === 'Placed' ? 

                                    `<button class="btn" onclick="updateOrderStatus(${order.id}, 'delivered')">Mark Delivered</button>` : 

                                    ''

                                }

                            </td>

                        </tr>

                    `).join('');

                } else {

                    tbody.innerHTML = '<tr><td colspan="8" style="text-align: center; padding: 30px; color: #666;">No orders found.</td></tr>';

                }

            } catch (error) {

                console.error('Error loading orders:', error);

            }

        }

        

        async function loadRefunds() {

            try {

                const response = await fetch('refunds.php');

                const data = await response.json();

                

                const tbody = document.getElementById('refundsBody');

                if (data.success && data.refunds.length > 0) {

                    tbody.innerHTML = data.refunds.map(refund => `

                        <tr>

                            <td>${refund.id}</td>

                            <td>${refund.request_id}</td>

                            <td>${refund.user_name || 'User'}</td>

                            <td>£${refund.amount}</td>

                            <td>${refund.processed_at}</td>

                            <td><span class="status approved">Processed</span></td>

                        </tr>

                    `).join('');

                } else {

                    tbody.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 30px; color: #666;">No refund records.</td></tr>';

                }

            } catch (error) {

                console.error('Error loading refunds:', error);

            }

        }

        

        function openActionModal(requestId, action) {

            const request = allRequests.find(r => r.id == requestId);

            if (!request) return;

            

            document.getElementById('modalRequestId').value = requestId;

            document.getElementById('modalAction').value = action;

            

            // Show request details

            document.getElementById('requestDetails').innerHTML = `

                <strong>Request Details:</strong><br>

                <strong>User:</strong> ${request.user_name || 'N/A'}<br>

                <strong>Order ID:</strong> ${request.order_id}<br>

                <strong>Product:</strong> ${request.product_name || 'N/A'}<br>

                <strong>Amount:</strong> £${request.total_price || 0}<br>

                <strong>Reason:</strong> ${request.reason || 'N/A'}

            `;

            

            if (action === 'approve') {

                document.getElementById('modalTitle').textContent = 'Approve Return Request';

                document.getElementById('modalNoteLabel').textContent = 'Approval Note (optional):';

                document.getElementById('modalSubmitBtn').textContent = 'Approve Refund';

                document.getElementById('modalSubmitBtn').className = 'btn';

            } else {

                document.getElementById('modalTitle').textContent = 'Reject Return Request';

                document.getElementById('modalNoteLabel').textContent = 'Rejection Reason (required):';

                document.getElementById('modalSubmitBtn').textContent = 'Reject Request';

                document.getElementById('modalSubmitBtn').className = 'btn red';

            }

            

            document.getElementById('actionModal').style.display = 'flex';

            document.getElementById('adminNote').value = '';

        }

        

        function closeModal() {

            document.getElementById('actionModal').style.display = 'none';

        }

        

        async function processRequest(event) {

            event.preventDefault();

            

            const requestId = document.getElementById('modalRequestId').value;

            const action = document.getElementById('modalAction').value;

            const note = document.getElementById('adminNote').value;

            

            if (action === 'reject' && !note.trim()) {

                showMessage('Please provide a reason for rejection', 'error');

                return;

            }

            

            try {

                const response = await fetch('admin_actions.php', {

                    method: 'POST',

                    headers: {'Content-Type': 'application/json'},

                    body: JSON.stringify({

                        request_id: requestId,

                        action: action,

                        admin_note: note

                    })

                });

                

                const data = await response.json();

                if (data.success) {

                    showMessage(`Request ${action === 'approve' ? 'approved' : 'rejected'} successfully!`, 'success');

                    closeModal();

                    loadStatistics();

                    loadRequests();

                    loadRefunds();

                    loadOrders();

                } else {

                    showMessage('Failed to process request: ' + data.error, 'error');

                }

            } catch (error) {

                showMessage('Network error. Please try again.', 'error');

            }

        }

        

        async function updateOrderStatus(orderId, status) {

            if (!confirm(`Mark order ${orderId} as ${status}?`)) return;

            

            try {

                const response = await fetch('update_order.php', {

                    method: 'POST',

                    headers: {'Content-Type': 'application/json'},

                    body: JSON.stringify({

                        order_id: orderId,

                        status: status

                    })

                });

                

                const data = await response.json();

                if (data.success) {

                    showMessage(`Order marked as ${status} successfully!`, 'success');

                    loadOrders();

                } else {

                    showMessage('Failed to update order: ' + data.error, 'error');

                }

            } catch (error) {

                showMessage('Network error. Please try again.', 'error');

            }

        }

        

        async function markAllDelivered() {

            if (!confirm('Mark ALL placed orders as delivered?')) return;

            

            try {

                const response = await fetch('mark_delivered.php', {

                    method: 'POST'

                });

                

                const data = await response.json();

                if (data.success) {

                    showMessage(`Marked ${data.updated} orders as delivered!`, 'success');

                    loadOrders();

                } else {

                    showMessage('Failed to update orders: ' + data.error, 'error');

                }

            } catch (error) {

                showMessage('Network error. Please try again.', 'error');

            }

        }

        

        function generateReport() {

            window.open('generate_report.php', '_blank');

        }

        

        async function clearTestData() {

            if (!confirm('WARNING: This will delete all test data (orders, requests, refunds).\n\nThis action cannot be undone!')) return;

            

            try {

                const response = await fetch('clear_test_data.php', {

                    method: 'POST'

                });

                

                const data = await response.json();

                if (data.success) {

                    showMessage('Test data cleared successfully!', 'success');

                    setTimeout(() => {

                        location.reload();

                    }, 1500);

                } else {

                    showMessage('Failed to clear data: ' + data.error, 'error');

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

        

        // Attach form submit handler

        document.getElementById('actionForm').addEventListener('submit', processRequest);

        

        // Close modal when clicking outside

        document.getElementById('actionModal').addEventListener('click', function(e) {

            if (e.target === this) {

                closeModal();

            }

        });

    </script>

</body>

</html>