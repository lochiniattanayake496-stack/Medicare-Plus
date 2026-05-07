<?php
// Start the session 
session_start();
$page_title = "Patient Registration | Medicare Plus";
$active_page = "register";
include 'header.php'; // Includes session_start() and the HTML <head> and <body> start


// Redirect if the user is already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: patient-dashboard.php");
    exit();
}
?>

<main>
    <section class="form-card">
        <h2>Create an Account</h2>
        <p class="small center">Create your Medicare Plus account to book appointments and manage your health records.</p>
        
        <?php if (isset($_SESSION['message'])): ?>
            <p style="color: green; font-weight: bold; text-align: center;"><?php echo htmlspecialchars($_SESSION['message']); ?></p>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])): ?>
            <p style="color: red; font-weight: bold; text-align: center;"><?php echo htmlspecialchars($_SESSION['error']); ?></p>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
        
        <form action="register_process.php" method="POST">
            
            <label for="reg-name">Full name</label>
            <input id="reg-name" name="name" type="text" required><br />

            <label for="reg-email">Email</label>
            <input id="reg-email" name="email" type="email" required><br />

            <div class="form-row">
                <div class="col">
                    <label for="reg-password">Password</label>
                    <input id="reg-password" name="password" type="password" minlength="6" required>
                </div>
                <div class="col">
                    <label for="reg-phone">Contact Number</label> 
                    <input id="reg-phone" name="contact_number" type="text" required>
                </div>
            </div>
            
            <label for="dob">Date of Birth</label>
            <input type="date" id="dob" name="dob" required>
            
            <label for="address">Address</label>
            <textarea id="address" name="address" rows="2" required></textarea>

            <button class="btn" type="submit">Create Account</button>
            <p class="small">Already registered? <a href="login.php">Login here</a></p>
            
        </form>
        </section>
</main>

<?php include 'footer.php'; ?>