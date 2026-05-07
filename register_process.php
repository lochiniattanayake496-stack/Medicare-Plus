<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


include 'db_connect.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Sanitize Input
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password']; 
    $contact_number = mysqli_real_escape_string($conn, $_POST['contact_number']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $role = 'patient'; 
    
    // 2. Check if Email Already Exists
    $check_sql = "SELECT user_id FROM users WHERE email = '$email'";
    $check_result = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        $_SESSION['error'] = "This email is already registered. Please log in.";
         
        header("Location: register.php"); 
        exit();
    }

    // 3. PASSWORD HASHING (The Secure Part!)
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // 4. Insert New User into the `users` Table
    
    $insert_user_sql = "INSERT INTO users 
                        (name, email, password, role, contact_number, dob, address) 
                        VALUES 
                        ('$name', '$email', '$hashed_password', '$role', '$contact_number', '$dob', '$address')";

    if (mysqli_query($conn, $insert_user_sql)) {
        
        // 5. Success: Get the newly created user_id and log the user in
        $new_user_id = mysqli_insert_id($conn);

        $_SESSION['user_id'] = $new_user_id;
        $_SESSION['name'] = $name;
        $_SESSION['role'] = $role;
        $_SESSION['message'] = "Registration successful! Welcome to Medicare Plus.";

        
        header("Location: patient-dashboard.php"); 
        exit();
        
    } else {
        // Failure
        $_SESSION['error'] = "Registration failed due to a database error: " . mysqli_error($conn);
         
        header("Location: register.php"); 
        exit();
    }

    mysqli_close($conn);
} else {
    // If not a POST request, redirect to the registration page
    
    header("Location: register.php"); 
    exit();
}
?>