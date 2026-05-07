<?php
session_start();
include 'db_connect.php'; 

// 1. Authorization Check: Only logged-in patients can submit ratings
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'patient' || $_SERVER["REQUEST_METHOD"] !== "POST") {
    $_SESSION['error'] = "Access denied.";
    header("Location: patient-dashboard.php");
    exit();
}

// 2. Collect and Sanitize Input
$patient_id = $_SESSION['user_id'];
$appointment_id = mysqli_real_escape_string($conn, $_POST['appointment_id']);
$doctor_id = mysqli_real_escape_string($conn, $_POST['doctor_id']);
$rating = (float) $_POST['rating']; // Cast to float for decimal(2,1)
$feedback = mysqli_real_escape_string($conn, $_POST['feedback_text'] ?? NULL);

// NEW: Capture the current date/time to insert into the rating_date column
$rating_date = date('Y-m-d H:i:s'); 

// 3. Prevent duplicate ratings (Check if rating already exists for this appointment)
$check_sql = "SELECT rating_id FROM ratings WHERE appointment_id = '$appointment_id'";
if (mysqli_num_rows(mysqli_query($conn, $check_sql)) > 0) {
    $_SESSION['error'] = "You have already rated this appointment.";
    header("Location: patient-dashboard.php");
    exit();
}

// 4. Insert rating into database
$sql = "INSERT INTO ratings 
        (appointment_id, patient_id, doctor_id, rating, feedback_text, rating_date) 
        VALUES 
        ('$appointment_id', '$patient_id', '$doctor_id', $rating, '$feedback', '$rating_date')";
        

if (mysqli_query($conn, $sql)) {
    $_SESSION['message'] = "Rating submitted successfully! Thank you for your feedback. ⭐";
} else {
    $_SESSION['error'] = "Failed to submit rating: " . mysqli_error($conn);
}

mysqli_close($conn);
header("Location: patient-dashboard.php");
exit();
?>