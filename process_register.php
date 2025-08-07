<?php
session_start();
include "db.php"; // Database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $adharcard_number = $_POST['adharcard_number'];
    $contact_number = $_POST['contact_number'];
    $address = $_POST['address'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];
    $role = $_POST['role'];

    if ($password !== $cpassword) {
        header("Location: register.php?error=Passwords do not match");
        exit;
    }

    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    $target_file = $target_dir . basename($_FILES["image"]["name"]);
    move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);

    $stmt = $conn->prepare("INSERT INTO temp_users2 (full_name, username, email, adharcard_number, image_path, contact_number, address, password, role) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssss", $fullname, $username, $email, $adharcard_number, $target_file, $contact_number, $address, $hashed_password, $role);

    if ($stmt->execute()) {
        header("Location: register.php?success=1");
    } else {
        header("Location: register.php?error=Registration failed. Try again.");
    }
}
?>
