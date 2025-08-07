<?php
session_start();
if (!isset($_SESSION["username"]) || $_SESSION["role"] !== "user") {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "naren", "naren@2005", "new");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_SESSION["username"];
    $vehicle_id = intval($_POST["vehicle_id"]);

    // Fetch vehicle details
    $stmt = $conn->prepare("SELECT make, model, price_per_day, available_units FROM vehicles WHERE vehicle_id = ?");
    $stmt->bind_param("i", $vehicle_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $vehicle_name = $row["make"] . " " . $row["model"];
        $price_per_day = $row["price_per_day"];
        $available_units = $row["available_units"];

        if ($available_units > 0) {
            // Insert booking details into the booking table
            $stmt = $conn->prepare("INSERT INTO booking (username, vehicle_id, vehicle_name, price) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("sisi", $username, $vehicle_id, $vehicle_name, $price_per_day);
            
            if ($stmt->execute()) {
                // Booking was successful, now reduce available stock
                $stmt = $conn->prepare("UPDATE vehicles SET available_units = available_units - 1 WHERE vehicle_id = ?");
                $stmt->bind_param("i", $vehicle_id);
                $stmt->execute();

                // Insert booking into history table
                $stmt = $conn->prepare("INSERT INTO history (username, vehicle_name, price) VALUES (?, ?, ?)");
                $stmt->bind_param("ssd", $username, $vehicle_name, $price_per_day);
                $stmt->execute();

                // Redirect to confirmation page
                $encoded_vehicle = urlencode($vehicle_name);
                header("Location: booking_success.php?price=$price_per_day&vehicle=$encoded_vehicle");
                exit;
            } else {
                echo "<script>alert('Booking failed! Please try again.'); window.location.href='user_dashboard.php';</script>";
            }
        } else {
            echo "<script>alert('Vehicle is out of stock!'); window.location.href='user_dashboard.php';</script>";
        }
    } else {
        echo "<script>alert('Invalid vehicle selection!'); window.location.href='user_dashboard.php';</script>";
    }
}

$conn->close();
?>
