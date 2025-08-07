<?php
session_start();
if (!isset($_SESSION["username"]) || $_SESSION["role"] !== "admin") {
    header("Location: user_dashboard.php");
    exit;
}

$username = $_SESSION["username"];

// Database connection
$conn = new mysqli("localhost", "naren", "naren@2005", "new");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get total number of bookings
$booking_result = $conn->query("SELECT COUNT(*) AS total_bookings FROM booking");
$total_bookings = $booking_result ? $booking_result->fetch_assoc()['total_bookings'] : 0;

// Delete a vehicle securely
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_vehicle_id"])) {
    $vehicle_id = $_POST["delete_vehicle_id"];
    
    $stmt = $conn->prepare("DELETE FROM vehicles WHERE vehicle_id = ?");
    $stmt->bind_param("s", $vehicle_id);
    
    if ($stmt->execute()) {
        echo "<script>alert('Vehicle deleted successfully!'); window.location.href='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('Error deleting vehicle.');</script>";
    }
    
    $stmt->close();
}

// Delete a user booking securely
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_booking_id"])) {
    $booking_id = $_POST["delete_booking_id"];

    $stmt = $conn->prepare("DELETE FROM booking WHERE id = ?");
    $stmt->bind_param("i", $booking_id);

    if ($stmt->execute()) {
        echo "<script>alert('Booking deleted successfully!'); window.location.href='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('Error deleting booking.');</script>";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body {
            background-color: #F8F9FA;
            color: #333;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 90%;
            margin: auto;
            padding: 20px;
        }
        .header {
            text-align: center;
            font-size: 24px;
            padding: 20px;
            background: rgb(14, 148, 197);
            color: white;
            border-radius: 10px;
            margin-bottom: 20px;
            position: relative;
            animation: fadeIn 1s ease-in-out;
        }
        .btn-top {
            position: absolute;
            top: 20px;
            padding: 10px 15px;
            border-radius: 5px;
            font-weight: bold;
            text-decoration: none;
            color: white;
        }
        .profile-btn {
            right: 120px;
            background:rgb(61, 19, 187);
        }
        .profile-btn:hover {
            background: #138496;
        }
        .logout-btn {
            right: 20px;
            background: #FF6F61;
        }
        .logout-btn:hover {
            background: #D9534F;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            background: #FFF5E1;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            animation: slideIn 1s ease-in-out;
        }
        th, td {
            border: 1px solid #FFABAB;
            padding: 12px;
            text-align: left;
        }
        th {
            background: #FFCCCB;
            color: black;
        }
        .btn-delete {
            padding: 10px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            background: #FF6F61;
            color: white;
            transition: 0.3s;
        }
        .btn-delete:hover {
            background: #D9534F;
        }
        .btn-add {
            background: rgb(22, 205, 229);
            color: white;
            display: inline-block;
            text-align: center;
            text-decoration: none;
            padding: 12px;
            margin: 20px 0;
            border-radius: 5px;
            transition: 0.3s;
        }
        .btn-add:hover {
            background: rgb(17, 107, 217);
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Admin Dashboard</h1>
            <p>Welcome, <?php echo htmlspecialchars($username); ?>!</p>
            <p>Total Bookings: <?php echo $total_bookings; ?></p>
            <a href="profile1.php" class="btn-top profile-btn">Profile</a>
      
        </div>

        <h2>Manage Vehicles</h2>
        <a href="uploadvehicle.php" class="btn btn-add">Add New Vehicle</a>

        <h2>Vehicles Uploaded by Admin</h2>
        <table>
            <tr>
                <th>Vehicle ID</th>
                <th>Make</th>
                <th>Model</th>
                <th>Type</th>
                <th>Price</th>
                <th>Available Units</th>
                <th>Contact</th>
                <th>Actions</th>
            </tr>
            <?php
            $result = $conn->query("SELECT * FROM vehicles");
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                    <td>{$row['vehicle_id']}</td>
                    <td>{$row['make']}</td>
                    <td>{$row['model']}</td>
                    <td>{$row['vehicle_type']}</td>
                    <td>₹{$row['price_per_day']}</td>
                    <td>{$row['available_units']}</td>
                    <td>{$row['contact_number']}</td>
                    <td>
                        <form method='post' onsubmit=\"return confirm('Are you sure you want to delete this vehicle?');\">
                            <input type='hidden' name='delete_vehicle_id' value='{$row['vehicle_id']}'>
                            <button type='submit' class='btn btn-delete'>Delete</button>
                        </form>
                    </td>
                </tr>";
            }
            ?>
        </table>

        <h2>User Booking Details</h2>
        <table>
            <tr>
                <th>Booking ID</th>
                <th>Username</th>
                <th>Vehicle Name</th>
                <th>Price</th>
                <th>Booking Time</th>
                <th>Action</th>
            </tr>
            <?php
            $booking_query = "SELECT * FROM booking";
            $booking_result = $conn->query($booking_query);
            if ($booking_result->num_rows > 0) {
                while ($row = $booking_result->fetch_assoc()) {
                    echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['username']}</td>
                        <td>{$row['vehicle_name']}</td>
                        <td>₹{$row['price']}</td>
                        <td>{$row['booking_time']}</td>
                        <td>
                            <form method='post'>
                                <input type='hidden' name='delete_booking_id' value='{$row['id']}'>
                                <button type='submit' class='btn btn-delete'>Delete</button>
                            </form>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='6'>No bookings found.</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>
