<?php
session_start();
if (!isset($_SESSION["username"]) || $_SESSION["role"] !== "user") {
    header("Location: login.php");
    exit;
}
$username = $_SESSION["username"];

$conn = new mysqli("localhost", "naren", "naren@2005", "new"); 
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch user_id using username
$stmt = $conn->prepare("SELECT id FROM temp_users2 WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$userResult = $stmt->get_result();
if ($userResult->num_rows > 0) {
    $userRow = $userResult->fetch_assoc();
    $user_id = $userRow['id'];
} else {
    die("User not found.");
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <style>
        body {
            background-color: #f5deb3; /* Biscuit Color */
            color: #333;
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
        }
        .header {
            background: #8b5e3c; /* Darker Biscuit */
            padding: 15px;
            text-align: center;
            font-size: 20px;
            border-bottom: 2px solid #704214;
            color: white;
            animation: fadeInDown 1s ease-in-out;
        }
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .buttons {
            position: absolute;
            top: 10px;
            right: 20px;
        }
        .buttons a {
            text-decoration: none;
            color: white;
            padding: 10px;
            border-radius: 5px;
            margin-left: 10px;
            font-weight: bold;
            transition: transform 0.3s ease-in-out;
        }
        .buttons a:hover {
            transform: scale(1.1);
        }
        .profile { background-color: #6c757d; }
        .history { background-color: #28a745; }
        .container {
            width: 80%;
            margin: auto;
            padding: 20px;
            animation: fadeIn 1s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .vehicle-item {
            background: #fff;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease-in-out;
        }
        .vehicle-item:hover {
            transform: scale(1.05);
        }
        .vehicle-item img {
            width: 120px;
            height: auto;
            border-radius: 5px;
            margin-right: 15px;
        }
        .book-button {
            background: #ff8c00;
            color: white;
            padding: 10px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            transition: background 0.3s ease-in-out;
        }
        .book-button:hover {
            background: #e07b00;
        }
        .out-of-stock {
            color: red;
            font-weight: bold;
        }
        .time {
            font-size: 18px;
            color: #fff;
            margin-top: 10px;
        }
        input[type='datetime-local'], select { 
            background: #fff; 
            color: #333; 
            border: 1px solid #555; 
            padding: 5px; 
            border-radius: 5px; 
            margin: 5px 0;
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }
    </style>
    <script>
        function updatePrice(selectElement, pricePerHour) {
            let selectedHours = selectElement.value;
            let totalPrice = selectedHours * pricePerHour;
            document.getElementById("price-display-" + selectElement.dataset.vehicleId).innerText = "Total: ₹" + totalPrice;
        }
        function updateTime() {
            let now = new Date();
            document.getElementById("current-time").innerText = now.toLocaleTimeString();
        }
        function setMinDateTime() {
            let now = new Date();
            let formattedDate = now.toISOString().slice(0, 16);
            let inputs = document.querySelectorAll("input[type='datetime-local']");
            inputs.forEach(input => input.min = formattedDate);
        }
        setInterval(updateTime, 1000);
    </script>
</head>
<body onload="updateTime(); setMinDateTime();">
    <div class="header">
        <h1>Welcome, <?php echo htmlspecialchars($username); ?>!</h1>
        <p class="time">Current Time: <span id="current-time"></span></p>
        <div class="buttons">
            <a href="profile.php" class="profile">Profile</a>
            <a href="history.php" class="history">Booking History</a>
        </div>
    </div>
    <div class="container">
        <?php
        $categories = ["Car", "Bike", "Truck"];
        foreach ($categories as $category) {
            echo "<h2>{$category}s for Rent</h2>";
            $stmt = $conn->prepare("SELECT vehicle_id, make, model, year, price_per_day, available_units, images FROM vehicles WHERE vehicle_type = ?");
            $stmt->bind_param("s", $category);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<div class='vehicle-item'>";
                    echo "<img src='" . htmlspecialchars($row['images']) . "' alt='Vehicle Image'>";
                    echo "<div>";
                    echo "<h3>" . htmlspecialchars($row['make']) . " " . htmlspecialchars($row['model']) . " (" . htmlspecialchars($row['year']) . ")</h3>";
                    echo "<p>Available: <strong>" . htmlspecialchars($row['available_units']) . "</strong></p>";
                    if ($row['available_units'] > 0) {
                        echo "<form action='book.php' method='post'>";
                        echo "<input type='hidden' name='vehicle_id' value='" . htmlspecialchars($row['vehicle_id']) . "'>";
                        echo "<label>Booking Time:</label>";
                        echo "<input type='datetime-local' name='booking_time' required>";
                        echo "<label>Rate per hour:</label>";
                        echo "<select name='duration' required onchange='updatePrice(this, " . $row['price_per_day'] . ")' data-vehicle-id='" . $row['vehicle_id'] . "'>";
                        for ($i = 1; $i <= 4; $i++) {
                            echo "<option value='$i'>{$i} Hour" . ($i > 1 ? "s" : "") . " - ₹" . ($row['price_per_day'] * $i) . "</option>";
                        }
                        echo "</select>";
                        echo "<p id='price-display-" . $row['vehicle_id'] . "'>Total: ₹" . $row['price_per_day'] . "</p>";
                        echo "<button type='submit' class='book-button'>Book Now</button>";
                        echo "</form>";
                    } else {
                        echo "<p class='out-of-stock'>Out of Stock</p>";
                    }
                    echo "</div></div>";
                }
            }
        }
        $conn->close();
        ?>
    </div>
</body>
</html>
