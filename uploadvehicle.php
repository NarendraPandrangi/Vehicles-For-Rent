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

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_vehicle"])) {
    $vehicle_id = $_POST["vehicle_id"];
    $make = $_POST["make"];
    $model = $_POST["model"];
    $year = $_POST["year"];
    $vehicle_type = $_POST["vehicle_type"];
    $price_per_day = $_POST["price_per_day"];
    $mileage = $_POST["mileage"];
    $fuel_type = $_POST["fuel_type"];
    $transmission = $_POST["transmission"];
    $seats = $_POST["seats"];
    $features = $_POST["features"];
    $contact_number = $_POST["contact_number"];
    $available_units = isset($_POST["available_units"]) ? $_POST["available_units"] : 0;

    // Image upload handling
    $image = $_FILES['vehicle_image']['name'];
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($image);

    if (move_uploaded_file($_FILES['vehicle_image']['tmp_name'], $target_file)) {
        $sql = "INSERT INTO vehicles (vehicle_id, make, model, year, vehicle_type, price_per_day, mileage, fuel_type, transmission, seats, features, contact_number, available_units, images) 
                VALUES ('$vehicle_id', '$make', '$model', '$year', '$vehicle_type', '$price_per_day', '$mileage', '$fuel_type', '$transmission', '$seats', '$features', '$contact_number', '$available_units', '$target_file')";
        
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Vehicle added successfully!'); window.location.href='admin_dashboard.php';</script>";
        } else {
            echo "<script>alert('Error adding vehicle: " . $conn->error . "');</script>";
        }
    } else {
        echo "<script>alert('Error uploading image!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Vehicle</title>
    <style>
        body {
            background-color: #E3F2FD;
            color: #0277BD;
            font-family: Arial, sans-serif;
        }
        .container {
            width: 50%;
            margin: auto;
            padding: 20px;
            background: #BBDEFB;
            border-radius: 10px;
            box-shadow: 0px 0px 10px #90CAF9;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        input, select {
            width: 100%;
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #64B5F6;
            background: white;
        }
        .btn {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            background: #0288D1;
            color: white;
            font-size: 16px;
        }
        .btn:hover {
            background: #0277BD;
        }
        .back-btn {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            background: #FF5252;
            color: white;
            font-size: 16px;
            margin-top: 10px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
        }
        .back-btn:hover {
            background: #E53935;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Add New Vehicle</h2>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="vehicle_id">Vehicle ID (Unique)</label>
                <input type="text" id="vehicle_id" name="vehicle_id" required>
            </div>

            <div class="form-group">
                <label for="make">Make</label>
                <input type="text" id="make" name="make" required>
            </div>

            <div class="form-group">
                <label for="model">Model</label>
                <input type="text" id="model" name="model" required>
            </div>

            <div class="form-group">
                <label for="year">Year</label>
                <input type="number" id="year" name="year" required>
            </div>

            <div class="form-group">
                <label for="vehicle_type">Vehicle Type</label>
                <select id="vehicle_type" name="vehicle_type" required>
                    <option value="Bike">Bike</option>
                    <option value="Car">Car</option>
                    <option value="Truck">Truck</option>
                </select>
            </div>

            <div class="form-group">
                <label for="price_per_day">Price Per Day</label>
                <input type="number" id="price_per_day" name="price_per_day" required>
            </div>

            <div class="form-group">
                <label for="mileage">Mileage</label>
                <input type="number" id="mileage" name="mileage" required>
            </div>

            <div class="form-group">
                <label for="fuel_type">Fuel Type</label>
                <select id="fuel_type" name="fuel_type" required>
                    <option value="Petrol">Petrol</option>
                    <option value="Diesel">Diesel</option>
                    <option value="Electric">Electric</option>
                    <option value="Hybrid">Hybrid</option>
                </select>
            </div>

            <div class="form-group">
                <label for="transmission">Transmission</label>
                <input type="text" id="transmission" name="transmission" required>
            </div>

            <div class="form-group">
                <label for="seats">Seats</label>
                <input type="number" id="seats" name="seats" required>
            </div>

            <div class="form-group">
                <label for="features">Features</label>
                <input type="text" id="features" name="features">
            </div>

            <div class="form-group">
                <label for="contact_number">Contact Number</label>
                <input type="text" id="contact_number" name="contact_number" required>
            </div>

            <div class="form-group">
                <label for="available_units">Available Units</label>
                <input type="number" id="available_units" name="available_units" required>
            </div>

            <div class="form-group">
                <label for="vehicle_image">Upload Vehicle Image</label>
                <input type="file" id="vehicle_image" name="vehicle_image" accept="image/*" required>
            </div>

            <button type="submit" name="add_vehicle" class="btn">Add Vehicle</button>
        </form>
        <a href="admin_dashboard.php" class="back-btn">Go Back</a>
    </div>
</body>
</html>
