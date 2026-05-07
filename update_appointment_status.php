<?php
session_start();
include 'db_connect.php';

// 1. Authorization Check: Ensure only logged-in doctors can access this
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor' || $_SERVER["REQUEST_METHOD"] !== "POST") {
    $_SESSION['error'] = "Authorization failed.";
    header("Location: doctor-dashboard.php");
    exit();
}

// 2. Collect and Sanitize Input
$appointment_id = mysqli_real_escape_string($conn, $_POST['appointment_id']);
$new_status = mysqli_real_escape_string($conn, $_POST['new_status']);
$doctor_id = $_SESSION['user_id']; // For added security, ensure this appointment belongs to the doctor

// Basic Validation
if (empty($appointment_id) || empty($new_status)) {
    $_SESSION['error'] = "Missing appointment data for update.";
    header("Location: doctor-dashboard.php");
    exit();
}

// 3. Update Appointment Status in Database
// The query checks that the appointment belongs to the logged-in doctor for security
$sql = "UPDATE appointments 
        SET status = '$new_status' 
        WHERE appointment_id = '$appointment_id' 
        AND doctor_id = '$doctor_id'";

if (mysqli_query($conn, $sql)) {
    // Success
    $_SESSION['message'] = "Appointment #$appointment_id status updated to **$new_status** successfully.";
} else {
    // Error
    $_SESSION['error'] = "Status update failed: " . mysqli_error($conn);
}

mysqli_close($conn);

// 4. Redirect back to the dashboard
header("Location: doctor-dashboard.php");
exit();
?>