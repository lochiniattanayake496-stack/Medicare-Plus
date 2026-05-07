<?php
session_start();
include 'db_connect.php'; 

// 1. Authorization Check: Only Admin can add services
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin' || $_SERVER["REQUEST_METHOD"] !== "POST") {
    $_SESSION['error'] = "Access denied.";
    header("Location: admin-dashboard.php");
    exit();
}

// 2. Collect and Sanitize Input
$name = mysqli_real_escape_string($conn, $_POST['service_name']);
$category = mysqli_real_escape_string($conn, $_POST['category'] ?? NULL);
$description = mysqli_real_escape_string($conn, $_POST['description']);

// 3. Insert into services table
$sql = "INSERT INTO services (name, category, description) 
        VALUES ('$name', '$category', '$description')";

if (mysqli_query($conn, $sql)) {
    $_SESSION['message'] = "New service (**$name**) added successfully.";
} else {
    $_SESSION['error'] = "Failed to add service: " . mysqli_error($conn);
}

mysqli_close($conn);
header("Location: admin-dashboard.php");
exit();
?>