<?php
session_start();
if (!isset($_SESSION["username"]) || $_SESSION["role"] !== "user") {
    header("Location: login.php");
    exit;
}

// Generate a unique random reference ID
$reference_id = strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 10));

// Get booking details from URL parameters
if (!isset($_GET['price']) || !isset($_GET['vehicle'])) {
    echo "<script>alert('Invalid booking details.'); window.location.href='user_dashboard.php';</script>";
    exit;
}

$price = htmlspecialchars($_GET['price']);
$vehicle = htmlspecialchars($_GET['vehicle']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            text-align: center;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            display: inline-block;
        }
        h2 {
            color: #28a745;
        }
        p {
            font-size: 18px;
            color: #333;
        }
        .info {
            font-size: 16px;
            color: #555;
            margin-top: 10px;
        }
        .back-button {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .back-button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Booking Successful!</h2>
        <p>You have successfully booked the <b><?php echo $vehicle; ?></b>.</p>
        
        <p>Your Reference ID: <b><?php echo $reference_id; ?></b></p>
        <p class="info">✅ Payment must be done at the office before pickup.</p>
        <p class="info">🚗 Please visit the office to complete the payment and pick up your vehicle. Remember to provide your reference ID: <b><?php echo $reference_id; ?></b> when picking up your vehicle.</p>
        <a href="user_dashboard.php" class="back-button">Back to Dashboard</a>
    </div>
</body>
</html>
