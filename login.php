<?php
// FIX: Use session_status() to prevent the "Ignoring session_start()" Notice.
// This ensures session is started safely before any output or includes that rely on it.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Define variables for header.php
$page_title = "Login | Medicare Plus";
$active_page = "login";


include 'db_connect.php'; 

// Include header HTML template. This file must now safely handle session_start() internally.
include 'header.php'; 

// If user is already logged in, redirect them to their respective dashboard
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'patient') {
        header("Location: patient-dashboard.php");
        exit();
    } elseif ($_SESSION['role'] === 'doctor') {
        header("Location: doctor-dashboard.php");
        exit();
    }
   
}
?>

<main class="container">
    <div class="form-card">
        <h2>User Login</h2>
        <p class="small center">Use your registered email and password to access your dashboard.</p>

        <?php 
        // Display messages/errors that were set in login_process.php
        if (isset($_SESSION['message'])): ?>
            <p style="color: green; font-weight: bold; text-align: center;"><?php echo htmlspecialchars($_SESSION['message']); ?></p>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
            <p style="color: red; font-weight: bold; text-align: center;"><?php echo htmlspecialchars($_SESSION['error']); ?></p>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <form action="login_process.php" method="POST">
            
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit" class="btn">Login</button>

            <p class="small center">Don't have an account? <a href="register.php">Register here</a></p>
        </form>
    </div>
</main>

<?php include 'footer.php'; ?>