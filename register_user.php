<?php
// Start session and include connection file
session_start();
include '../db_connect.php'; 

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Sanitize and Validate Input
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password']; // Will be hashed
    $phone = mysqli_real_escape_string($conn, $_POST['phone'] ?? '');
    $role = 'patient'; // Only patients register via this public form

    // Basic server-side validation
    if (empty($name) || empty($email) || empty($password)) {
        $_SESSION['error'] = "All required fields must be filled.";
        header("Location: ../register.php");
        exit();
    }

    // 2. Hash the password for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // 3. Check if email already exists
    $check_sql = "SELECT email FROM users WHERE email = '$email'";
    $check_result = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        $_SESSION['error'] = "This email is already registered.";
        header("Location: ../register.php");
        exit();
    }

    // 4. Insert user data into the database
    $insert_sql = "INSERT INTO users (name, email, password, phone, role) 
                   VALUES ('$name', '$email', '$hashed_password', '$phone', '$role')";

    if (mysqli_query($conn, $insert_sql)) {
        // Success: Redirect to login page
        $_SESSION['message'] = "Registration successful. Please login.";
        header("Location: ../login.php");
        exit();
    } else {
        // Error: Database insertion failed
        $_SESSION['error'] = "Registration failed. Please try again. Error: " . mysqli_error($conn);
        header("Location: ../register.php");
        exit();
    }
} else {
    // Not a POST request
    header("Location: ../register.php");
    exit();
}

mysqli_close($conn);
?>