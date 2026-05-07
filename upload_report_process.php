<?php
session_start();
include 'db_connect.php'; 

// Define the directory where reports will be stored
$upload_dir = 'reports/'; 

// 1. Authorization Check: Must be a logged-in doctor submitting a POST request
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor' || $_SERVER["REQUEST_METHOD"] !== "POST") {
    $_SESSION['error'] = "Access denied: You must be logged in as a doctor to manage reports.";
    // Redirect to doctor dashboard as a fallback
    header("Location: doctor-dashboard.php");
    exit();
}

// The logged-in doctor is both the uploader and the treating doctor for this purpose
$doctor_id = $_SESSION['user_id'];
$uploader_id = $_SESSION['user_id']; // The doctor uploads the report

// 2. Collect and Sanitize Input
$patient_id = mysqli_real_escape_string($conn, $_POST['patient_id'] ?? ''); // Patient selected from form
$report_title = mysqli_real_escape_string($conn, $_POST['report_title'] ?? '');
$report_date = mysqli_real_escape_string($conn, $_POST['report_date'] ?? date('Y-m-d'));

// Input validation
if (empty($patient_id) || empty($report_title)) {
    $_SESSION['error'] = "Missing patient or report title data.";
    header("Location: doctor-dashboard.php");
    exit();
}

// 3. File Upload Handling
if (isset($_FILES['report_file']) && $_FILES['report_file']['error'] == UPLOAD_ERR_OK) {
    
    // File security and naming logic
    $file_tmp = $_FILES['report_file']['tmp_name'];
    $file_name = $_FILES['report_file']['name'];
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $allowed_exts = ['pdf', 'jpg', 'jpeg', 'png'];

    if (!in_array($file_ext, $allowed_exts)) {
        $_SESSION['error'] = "File upload failed. Only PDF, JPG, and PNG files are allowed.";
        header("Location: doctor-dashboard.php");
        exit();
    }
    
    // Create a unique filename based on patient, doctor, and time
    $unique_filename = $patient_id . '_' . $doctor_id . '_' . time() . '.' . $file_ext;
    $target_file = $upload_dir . $unique_filename;
    
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // Move the uploaded file
    if (move_uploaded_file($file_tmp, $target_file)) {
        
        // 4. Insert into Database
        $sql = "INSERT INTO medical_reports 
                (patient_id, doctor_id, uploader_id, report_title, report_date, file_path) 
                VALUES 
                ('$patient_id', '$doctor_id', '$uploader_id', '$report_title', '$report_date', '$target_file')";

        if (mysqli_query($conn, $sql)) {
            $_SESSION['message'] = "Report '$report_title' uploaded successfully and assigned to the patient.";
        } else {
            $_SESSION['error'] = "Database error: Could not save report record. " . mysqli_error($conn);
            unlink($target_file); 
        }
    } else {
        $_SESSION['error'] = "File movement failed. Check directory permissions on the 'reports/' folder.";
    }

} else {
    $_SESSION['error'] = "No file selected or file upload error occurred. Error code: " . ($_FILES['report_file']['error'] ?? 'N/A');
}

mysqli_close($conn);
header("Location: doctor-dashboard.php");
exit();
?>