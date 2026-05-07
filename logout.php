<?php
// Start the session to access session data
session_start();

// Unset all of the session variables
$_SESSION = array();

// If you want to kill the session completely, destroy the session, and also delete the session cookie.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy the session data
session_destroy();

// Redirect the user to the login page (or index.php)
header("Location: login.php"); 
exit();
?>