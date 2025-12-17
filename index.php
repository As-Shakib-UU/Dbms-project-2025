<?php session_start(); ?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Return & Refund Management</title>

    <style>

        body {

            margin: 0;

            padding: 0;

            font-family: Arial, sans-serif;

            background: #f4f6fa;

            display: flex;

            justify-content: center;

            align-items: center;

            height: 100vh;

        }

        .container {

            width: 100%;

            max-width: 400px;

        }

        .card {

            background: #ffffff;

            padding: 30px;

            border-radius: 12px;

            box-shadow: 0 5px 15px rgba(0,0,0,0.1);

            text-align: center;

        }

        .logo {

            width: 80px;

            margin-bottom: 15px;

        }

        h1 {

            font-size: 24px;

            margin-bottom: 10px;

            color: #333;

        }

        p {

            font-size: 14px;

            color: #666;

            margin-bottom: 20px;

        }

        .row {

            display: flex;

            justify-content: space-between;

            gap: 10px;

            margin: 15px 0;

        }

        .btn {

            padding: 12px 20px;

            background: #007bff;

            color: white;

            border: none;

            border-radius: 6px;

            cursor: pointer;

            font-size: 14px;

            flex: 1;

            transition: background 0.3s;

        }

        .btn:hover {

            background: #0056b3;

        }

        .btn.ghost {

            background: white;

            color: #007bff;

            border: 1px solid #007bff;

        }

        .btn.ghost:hover {

            background: #007bff;

            color: white;

        }

        .hidden {

            display: none;

        }

        form {

            display: flex;

            flex-direction: column;

            margin-top: 20px;

            text-align: left;

        }

        label {

            margin-bottom: 5px;

            font-weight: bold;

            color: #333;

        }

        input {

            padding: 10px;

            margin-bottom: 15px;

            border: 1px solid #ddd;

            border-radius: 6px;

            font-size: 14px;

        }

        .msg {

            font-size: 14px;

            margin-top: 10px;

            text-align: center;

        }

        .error {

            color: #dc3545;

        }

        .success {

            color: #28a745;

        }

        .switch-text {

            font-size: 14px;

            margin-top: 15px;

        }

        .switch-text a {

            color: #007bff;

            text-decoration: none;

            font-weight: bold;

        }

        .switch-text a:hover {

            text-decoration: underline;

        }

    </style>

</head>

<body>

    <div class="container">

        <div class="card">

            <img src="logo.png" alt="Logo" class="logo">

            

            <!-- Role Selection -->

            <div id="roleSelection">

                <h1>Welcome to ShopEase</h1>

                <p>Please select your login type:</p>

                <div class="row">

                    <button class="btn" onclick="showLogin('user')">User Login</button>

                    <button class="btn ghost" onclick="showLogin('admin')">Admin Login</button>

                </div>

            </div>

            <!-- Login Form -->

            <form id="loginForm" class="hidden" onsubmit="loginUser(event)">

                <h2 id="loginTitle">User Login</h2>

                <label>Email Address</label>

                <input type="email" id="loginEmail" placeholder="Enter your email" required>

                

                <label>Password</label>

                <input type="password" id="loginPassword" placeholder="Enter your password" required>

                

                <div class="row">

                    <button type="submit" class="btn">Login</button>

                    <button type="button" class="btn ghost" onclick="showRoleSelection()">Back</button>

                </div>

                

                <!-- Only show register link for user login -->

                <p class="switch-text" id="registerPrompt" style="display: none;">

                    Don't have an account? 

                    <a href="#" onclick="showRegister()">Register here</a>

                </p>

                

                <div id="loginMsg" class="msg"></div>

            </form>

            <!-- Register Form -->

            <form id="registerForm" class="hidden" onsubmit="registerUser(event)">

                <h2>Create Account</h2>

                <label>Full Name</label>

                <input type="text" id="regName" placeholder="Enter your name" required>

                

                <label>Email Address</label>

                <input type="email" id="regEmail" placeholder="Enter your email" required>

                

                <label>Password</label>

                <input type="password" id="regPassword" placeholder="Create a password" required>

                

                <input type="hidden" id="regRole" value="user">

                

                <div class="row">

                    <button type="submit" class="btn">Register</button>

                    <button type="button" class="btn ghost" onclick="showLogin('user')">Back to Login</button>

                </div>

                

                <div id="regMsg" class="msg"></div>

            </form>

        </div>

    </div>

    <script>

        let currentRole = 'user';

        

        function showLogin(role) {

            currentRole = role;

            document.getElementById('roleSelection').classList.add('hidden');

            document.getElementById('loginForm').classList.remove('hidden');

            document.getElementById('loginTitle').textContent = 

                role === 'admin' ? 'Admin Login' : 'User Login';

            

            // Show/hide register link based on role

            const registerPrompt = document.getElementById('registerPrompt');

            if (role === 'user') {

                registerPrompt.style.display = 'block';

            } else {

                registerPrompt.style.display = 'none';

            }

        }

        

        function showRoleSelection() {

            document.getElementById('loginForm').classList.add('hidden');

            document.getElementById('registerForm').classList.add('hidden');

            document.getElementById('roleSelection').classList.remove('hidden');

        }

        

        function showRegister() {

            document.getElementById('loginForm').classList.add('hidden');

            document.getElementById('registerForm').classList.remove('hidden');

        }

        

        async function loginUser(event) {

            event.preventDefault();

            

            const email = document.getElementById('loginEmail').value;

            const password = document.getElementById('loginPassword').value;

            const msgDiv = document.getElementById('loginMsg');

            

            msgDiv.innerHTML = '<span style="color:blue">Logging in...</span>';

            

            try {

                const response = await fetch('login.php', {

                    method: 'POST',

                    headers: {

                        'Content-Type': 'application/json',

                    },

                    body: JSON.stringify({

                        email: email,

                        password: password

                    })

                });

                

                const data = await response.json();

                

                if (data.success) {

                    msgDiv.innerHTML = '<span class="success">Login successful! Redirecting...</span>';

                    // Redirect based on role

                    if (data.user.role === 'Admin') {

                        setTimeout(() => {

                            window.location.href = 'admin_dashboard.php';

                        }, 1000);

                    } else {

                        setTimeout(() => {

                            window.location.href = 'user_dashboard.php';

                        }, 1000);

                    }

                } else {

                    msgDiv.innerHTML = `<span class="error">${data.error}</span>`;

                }

            } catch (error) {

                msgDiv.innerHTML = '<span class="error">Network error. Please try again.</span>';

            }

        }

        

        async function registerUser(event) {

            event.preventDefault();

            

            const name = document.getElementById('regName').value;

            const email = document.getElementById('regEmail').value;

            const password = document.getElementById('regPassword').value;

            const msgDiv = document.getElementById('regMsg');

            

            msgDiv.innerHTML = '<span style="color:blue">Creating account...</span>';

            

            try {

                const response = await fetch('register.php', {

                    method: 'POST',

                    headers: {

                        'Content-Type': 'application/json',

                    },

                    body: JSON.stringify({

                        name: name,

                        email: email,

                        password: password

                    })

                });

                

                const data = await response.json();

                

                if (data.success) {

                    msgDiv.innerHTML = '<span class="success">Registration successful! Redirecting to login...</span>';

                    setTimeout(() => {

                        showLogin('user');

                        document.getElementById('regName').value = '';

                        document.getElementById('regEmail').value = '';

                        document.getElementById('regPassword').value = '';

                    }, 1500);

                } else {

                    msgDiv.innerHTML = `<span class="error">${data.error}</span>`;

                }

            } catch (error) {

                msgDiv.innerHTML = '<span class="error">Network error. Please try again.</span>';

            }

        }

    </script>

</body>

</html>