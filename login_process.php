<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'db_connect.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Sanitize input
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // 2. Retrieve user data based on email
    $sql = "SELECT user_id, name, password, role FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);

        // 3. Verify the password
        if (password_verify($password, $user['password'])) {
            
            // 4. Login Successful: Create Session Variables
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role']; 
            
           
            $prefix = ($user['role'] === 'doctor') ? 'Dr. ' : '';
            $_SESSION['message'] = "Login successful. Welcome, " . $prefix . $user['name'] . "!";

            // 5. Redirect based on Role 
            if ($user['role'] === 'patient') {
                
                header("Location: patient-dashboard.php");
            } elseif ($user['role'] === 'doctor') {
                
                header("Location: doctor-dashboard.php");
            } elseif ($user['role'] === 'admin') {
                
                header("Location: admin-dashboard.php"); 
            } else {
                // Fallback for an unknown role
                header("Location: index.php");
            }
            exit();
            
        } else {
            // Password verification failed
            $_SESSION['error'] = "Invalid email or password.";
        }
    } else {
        // User not found
        $_SESSION['error'] = "Invalid email or password.";
    }

    mysqli_close($conn);
    // Redirect to login page if any error occurred
    
    header("Location: login.php");
    exit();
}

// If not a POST request, redirect to the login page 
header("Location: login.php");
exit();
?>