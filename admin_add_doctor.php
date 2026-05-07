<?php 
$page_title = "Add New Doctor | Medicare Plus Admin";
$active_page = "dashboard";
include 'header.php'; // Includes session_start() and the header HTML
include 'db_connect.php'; 

// SECURITY CHECK: Ensure user is logged in AND is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['error'] = "Access denied. You must be an administrator.";
    header("Location: login.php");
    exit();
}

// Handle Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Collect and Sanitize Input
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password']; 
    $specialization = mysqli_real_escape_string($conn, $_POST['specialization']);
    $charge = mysqli_real_escape_string($conn, $_POST['consultation_charge']);
    $role = 'doctor';

    // 1. Check if Email Already Exists
    $check_sql = "SELECT user_id FROM users WHERE email = '$email'";
    if (mysqli_num_rows(mysqli_query($conn, $check_sql)) > 0) {
        $_SESSION['error'] = "This email is already registered.";
        header("Location: admin-add-doctor.php");
        exit();
    }

    // 2. Hash Password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // 3. Insert into users table
    $insert_user_sql = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$hashed_password', '$role')";

    if (mysqli_query($conn, $insert_user_sql)) {
        $new_doctor_id = mysqli_insert_id($conn);

        // 4. Insert into doctors table 
        $insert_doctor_sql = "INSERT INTO doctors (doctor_id, specialization, consultation_charge) 
                              VALUES ('$new_doctor_id', '$specialization', '$charge')";

        if (mysqli_query($conn, $insert_doctor_sql)) {
            $_SESSION['message'] = "Doctor $name added successfully! They can now log in.";
        } else {
            // Rollback the user creation if doctor insertion fails 
            mysqli_query($conn, "DELETE FROM users WHERE user_id = '$new_doctor_id'");
            $_SESSION['error'] = "Failed to add doctor details: " . mysqli_error($conn);
        }
        
    } else {
        $_SESSION['error'] = "Failed to create user account: " . mysqli_error($conn);
    }
    
    header("Location: admin-add-doctor.php");
    exit();
}

mysqli_close($conn); 
?>

<main class="container">
    <div class="form-card" style="max-width: 600px; margin: 40px auto;">
        <h2>Add New Doctor</h2>

        <?php 
        if (isset($_SESSION['message'])): ?>
            <p style="color: green; font-weight: bold; text-align: center;"><?php echo htmlspecialchars($_SESSION['message']); ?></p>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
            <p style="color: red; font-weight: bold; text-align: center;"><?php echo htmlspecialchars($_SESSION['error']); ?></p>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
        
        <form action="admin-add-doctor.php" method="POST">
            
            <label for="name">Doctor's Full Name</label>
            <input id="name" name="name" type="text" required>

            <label for="email">Email Address (Login)</label>
            <input id="email" name="email" type="email" required>

            <label for="password">Initial Password</label>
            <input id="password" name="password" type="password" minlength="6" required>
            
            <div class="form-row">
                <div class="col">
                    <label for="specialization">Specialization</label>
                    <input id="specialization" name="specialization" type="text" required>
                </div>
                <div class="col">
                    <label for="charge">Consultation Charge (Rs.)</label>
                    <input id="charge" name="consultation_charge" type="number" step="0.01" required>
                </div>
            </div>

            <button class="btn" type="submit" style="margin-top: 20px;">Add Doctor</button>
            <p class="small center" style="margin-top: 15px;"><a href="admin-dashboard.php">&larr; Back to Dashboard</a></p>
        </form>
    </div>
</main>

<?php include 'footer.php'; ?>