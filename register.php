<?php
session_start();
$error = isset($_GET['error']) ? $_GET['error'] : '';
$success = isset($_GET['success']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        body {
            background-color: #f5e6cc; /* Light biscuit background */
            color: #333;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            animation: fadeIn 1s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .main {
            background-color: #ffffff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 400px;
            text-align: center;
            animation: slideIn 0.8s ease-in-out;
        }
        @keyframes slideIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
        h2 {
            margin-bottom: 15px;
            color: #d2691e; /* Dark biscuit color */
        }
        input, select, button {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: none;
            border-radius: 5px;
            font-size: 16px;
        }
        input, select {
            background-color: #fdf5e6;
            color: #333;
            border: 1px solid #ccc;
        }
        button {
            background: linear-gradient(45deg, #d2691e, #ff8c00);
            color: white;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s ease-in-out, transform 0.2s;
        }
        button:hover {
            background: linear-gradient(45deg, #a0522d, #ff4500);
            transform: scale(1.05);
        }
        .success-message, .error-message {
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-weight: bold;
        }
        .success-message {
            background-color: #4caf50;
            color: white;
        }
        .error-message {
            background-color: #f44336;
            color: white;
        }
        a {
            color: #d2691e;
            text-decoration: none;
            font-weight: bold;
        }
        a:hover {
            text-decoration: underline;
        }
        /* Image Input Animation */
        input[type="file"] {
            transition: transform 0.3s ease-in-out;
        }
        input[type="file"]:hover {
            transform: scale(1.05);
            box-shadow: 0 0 10px rgba(210, 105, 30, 0.5);
        }
    </style>
</head>
<body>
    <div class="main">
        <h2>Register</h2>

        <?php if ($success): ?>
        <div class="success-message">
            <p>Registration Successful! <a href="login.php">Login here</a></p>
        </div>
        <?php endif; ?>

        <?php if ($error): ?>
        <div class="error-message">
            <p><?php echo htmlspecialchars($error); ?></p>
        </div>
        <?php endif; ?>

        <form action="process_register.php" method="post" enctype="multipart/form-data">
            <input type="text" name="fullname" placeholder="Full Name" required>
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="adharcard_number" placeholder="Aadhaar Card Number" required>
            <input type="file" name="image" accept="image/*" required>
            <input type="text" name="contact_number" placeholder="Contact Number" required>
            <input type="text" name="address" placeholder="Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="cpassword" placeholder="Confirm Password" required>

            <div class="role-selection">
                <select name="role" required>
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            
            <button type="submit">Register</button>
        </form>
        <p>Already have an account? <a href="login.php">Login here</a></p>
    </div>
</body>
</html>
