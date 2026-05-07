<?php
session_start();
include 'db_connect.php'; 

// 1. Authorization Check: Only logged-in doctors can upload reports
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor' || $_SERVER["REQUEST_METHOD"] !== "POST") {
    $_SESSION['error'] = "Access denied.";
    header("Location: doctor-dashboard.php");
    exit();
}

// Doctor details
$doctor_id = $_SESSION['user_id'];
$uploader_id = $doctor_id; // Doctor is the uploader

// 2. Collect and Sanitize Input
$patient_id = mysqli_real_escape_string($conn, $_POST['patient_id']);
$report_title = mysqli_real_escape_string($conn, $_POST['report_title']);

$report_type = mysqli_real_escape_string($conn, $_POST['report_type']); 
$report_date = mysqli_real_escape_string($conn, $_POST['report_date']);

// 3. File Upload Handling
if (isset($_FILES['report_file']) && $_FILES['report_file']['error'] == 0) {
    
    $file = $_FILES['report_file'];
    $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    
    // Create a unique filename for safety
    $new_file_name = uniqid('report_', true) . '.' . $file_extension;
    
    // Define the destination folder
    $upload_dir = 'medical_reports/'; 
    
    $destination = $upload_dir . $new_file_name;
    $file_path_for_db = $upload_dir . $new_file_name; // Path stored in DB

    // Move the uploaded file from temp location to permanent destination
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        
        // 4. Insert Report into Database
        
        $sql = "INSERT INTO medical_reports 
                (patient_id, doctor_id, uploader_id, report_title, report_type, report_date, file_path) 
                VALUES 
                ('$patient_id', '$doctor_id', '$uploader_id', '$report_title', '$report_type', '$report_date', '$file_path_for_db')";

        if (mysqli_query($conn, $sql)) {
            $_SESSION['message'] = "Report **$report_title** (Type: $report_type) uploaded successfully for Patient ID $patient_id.";
        } else {
            $_SESSION['error'] = "File uploaded, but database entry failed: " . mysqli_error($conn);
        }

    } else {
        $_SESSION['error'] = "Error moving the uploaded file. Check the **medical_reports/** folder's permissions.";
    }

} else {
    $_SESSION['error'] = "File upload failed or no file was selected. Error code: " . ($_FILES['report_file']['error'] ?? 'No file');
}

mysqli_close($conn);
header("Location: doctor-dashboard.php");
exit();
?>