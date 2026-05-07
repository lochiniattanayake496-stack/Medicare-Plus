<?php
session_start();
// Include connection file (adjust path if contact_process.php is not in the php/ folder)
include 'db_connect.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Collect and Sanitize Input
    $name = trim(htmlspecialchars($_POST['name'] ?? ''));
    $email = trim(htmlspecialchars($_POST['email'] ?? ''));
    $subject = trim(htmlspecialchars($_POST['subject'] ?? ''));
    $message_content = trim(htmlspecialchars($_POST['message'] ?? ''));
    
    // 2. Basic Validation
    if (empty($name) || empty($email) || empty($subject) || empty($message_content)) {
        $_SESSION['error'] = "Please fill in all fields to send your message.";
        header("Location: contact.php");
        exit();
    }
    
    // 3. Determine Sender/Receiver IDs
    
    // Receiver is Admin (Assuming Admin's user_id is 1)
    $receiver_id = 1; 
    
    // Sender ID logic: If the user is logged in, use their ID. 
    
    $sender_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 1; 
    
    // Set is_read to 0 (unread)
    $is_read = 0;
    
    // 4. Insert Message into Database
    $sql = "INSERT INTO messages 
            (name, email, sender_id, receiver_id, subject, message_content, is_read) 
            VALUES 
            (?, ?, ?, ?, ?, ?, ?)";

    // Using prepared statements for security
    $stmt = mysqli_prepare($conn, $sql);
    
    // Bind parameters: s=string, i=integer
    mysqli_stmt_bind_param($stmt, "ssiissi", $name, $email, $sender_id, $receiver_id, $subject, $message_content, $is_read);

    if (mysqli_stmt_execute($stmt)) {
        // Success
        $_SESSION['message'] = "Thank you, $name! Your message has been received and saved. We will reply to $email shortly.";
    } else {
        // Failure
        $_SESSION['error'] = "We could not save your message due to a database error: " . mysqli_error($conn);
    }
    
    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    // 5. Redirect back to the contact page
    header("Location: contact.php");
    exit();
}
// If not a POST request, redirect to the contact page
header("Location: contact.php");
exit();
?>