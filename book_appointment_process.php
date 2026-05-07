<?php
session_start();
include 'db_connect.php'; 

// 1. Authorization Check
if (!isset($_SESSION['user_id']) || $_SERVER["REQUEST_METHOD"] !== "POST" || $_SESSION['role'] !== 'patient') {
    $_SESSION['error'] = "You must be logged in as a patient to process a booking.";
    header("Location: login.php");
    exit();
}

// 2. Collect and Sanitize Input
 

$patient_id = mysqli_real_escape_string($conn, $_POST['patient_id']); 
$doctor_id = mysqli_real_escape_string($conn, $_POST['doctor_id']);
$appointment_date = mysqli_real_escape_string($conn, $_POST['appointment_date']);
$appointment_time = mysqli_real_escape_string($conn, $_POST['appointment_time']);
$service_id = mysqli_real_escape_string($conn, $_POST['service_id']); 
$booking_notes = mysqli_real_escape_string($conn, $_POST['booking_notes'] ?? '');
$status = 'Pending'; 
$booking_date = date('Y-m-d H:i:s'); 

// Fetch the service name to store in the 'service_type' column
$sql_service = "SELECT name FROM services WHERE service_id = '$service_id'";
$result_service = mysqli_query($conn, $sql_service);

if ($result_service && mysqli_num_rows($result_service) > 0) {
    $service_data = mysqli_fetch_assoc($result_service);
    $service_type = $service_data['name']; 
    mysqli_free_result($result_service);
} else {
    $_SESSION['error'] = "Invalid service selected or service not found.";
    header("Location: appointment.php");
    exit();
}

// 3. Determine Consultation Charge by re-fetching from the database (Secure Method)
$sql_charge = "SELECT consultation_charge FROM doctors WHERE doctor_id = '$doctor_id'";
$result_charge = mysqli_query($conn, $sql_charge);
$consultation_charge = 0.00;

if ($result_charge && mysqli_num_rows($result_charge) > 0) {
    $charge_data = mysqli_fetch_assoc($result_charge);
    $consultation_charge = $charge_data['consultation_charge'];
    mysqli_free_result($result_charge);
}


// 4. Insert Appointment into Database
$sql = "INSERT INTO appointments 
        (patient_id, doctor_id, appointment_date, appointment_time, service_type, consultation_charge, booking_notes, status, booked_at) 
        VALUES 
        ('$patient_id', '$doctor_id', '$appointment_date', '$appointment_time', '$service_type', '$consultation_charge', '$booking_notes', '$status', '$booking_date')";

if (mysqli_query($conn, $sql)) {
    // Success: Redirect to the patient dashboard with a success message
    $_SESSION['message'] = "Appointment request submitted successfully! It is now **Pending** confirmation.";
    header("Location: patient-dashboard.php");
    exit();
} else {
    // Failure
    $_SESSION['error'] = "Appointment booking failed due to a database error: " . mysqli_error($conn);
    header("Location: patient-dashboard.php");
    exit();
}

mysqli_close($conn);
?>