<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "naren", "naren@2005", "new");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$username = $_SESSION["username"];

// Fetch user details
$stmt = $conn->prepare("SELECT full_name, email, adharcard_number, image_path, contact_number, address, role FROM temp_users2 WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo "User not found.";
    exit;
}

// Handle image upload
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["profile_image"])) {
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["profile_image"]["name"]);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_file)) {
        $stmt = $conn->prepare("UPDATE temp_users2 SET image_path = ? WHERE username = ?");
        $stmt->bind_param("ss", $target_file, $username);
        $stmt->execute();
        header("Location: profile1.php"); // Reload the page to reflect changes
    } else {
        echo "Error uploading file.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
            text-align: center;
        }
        .container {
            width: 50%;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .profile-img-container {
            position: relative;
            display: inline-block;
        }
        .profile-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 20px;
            border: 3px solid #007bff;
        }
        .upload-icon {
            position: absolute;
            bottom: 10px;
            right: 10px;
            background: #007bff;
            color: white;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            cursor: pointer;
        }
        .info {
            text-align: left;
            margin-left: 20px;
        }
        .buttons {
            margin-top: 20px;
        }
        .btn {
            display: inline-block;
            padding: 12px 20px;
            font-size: 16px;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin: 10px;
            cursor: pointer;
        }
        .back-button { background-color: #007bff; }
        .logout-button { background-color: #dc3545; }
        .edit-button { background-color: #28a745; }
        .btn:hover { opacity: 0.8; }
    </style>
</head>
<body>
    <div class="container">
        <h2>User Profile</h2>
        <div class="profile-img-container">
            <img src="<?php echo htmlspecialchars($user['image_path']); ?>" class="profile-img" alt="Profile Picture">
            <label for="profile_image" class="upload-icon">+</label>
        </div>
        <div class="info">
            <p><strong>Full Name:</strong> <?php echo htmlspecialchars($user['full_name']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
            <p><strong>Aadhar Number:</strong> <?php echo htmlspecialchars($user['adharcard_number']); ?></p>
            <p><strong>Contact Number:</strong> <?php echo htmlspecialchars($user['contact_number']); ?></p>
            <p><strong>Address:</strong> <?php echo htmlspecialchars($user['address']); ?></p>
            <p><strong>Role:</strong> <?php echo ucfirst($user['role']); ?></p>
        </div>
        
        <form action="" method="POST" enctype="multipart/form-data">
            <input type="file" name="profile_image" id="profile_image" required style="display: none;">
            <button type="submit" class="btn edit-button">Upload New Image</button>
        </form>
        
        <div class="buttons">
            <a href="admin_dashboard.php" class="btn back-button">Back to Dashboard</a>
            <a href="logout.php" class="btn logout-button">Logout</a>
        </div>
    </div>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
