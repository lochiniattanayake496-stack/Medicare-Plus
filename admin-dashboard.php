<?php 
$page_title = "Admin Dashboard | Medicare Plus";
$active_page = "dashboard";
include 'header.php'; 
include 'db_connect.php'; // Includes database connection

// 1. SECURITY CHECK: Ensure user is logged in AND is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    // If not logged in as an admin, redirect them immediately
    $_SESSION['error'] = "Access denied. You must be an administrator.";
    header("Location: login.php");
    exit();
}

$admin_name = htmlspecialchars($_SESSION['name']);
$admin_id = $_SESSION['user_id']; 

// 2. Fetch ALL Appointments (Past, Present, and Future)
$sql_appointments = "SELECT 
                        a.appointment_id,
                        a.appointment_date, 
                        a.appointment_time, 
                        a.service_type, 
                        a.status,
                        p.name AS patient_name,
                        d.name AS doctor_name 
                    FROM appointments a
                    INNER JOIN users p ON a.patient_id = p.user_id
                    INNER JOIN users d ON a.doctor_id = d.user_id
                    ORDER BY a.appointment_date DESC, a.appointment_time DESC";

$result_appointments = mysqli_query($conn, $sql_appointments);
$appointments = mysqli_fetch_all($result_appointments, MYSQLI_ASSOC);
mysqli_free_result($result_appointments);

// 3. Fetch UNREAD Contact Messages 
$sql_messages = "SELECT 
                    message_id, 
                    name, 
                    email, 
                    subject, 
                    message_content, 
                    sent_timestamp 
                FROM messages
                WHERE receiver_id = '$admin_id' AND is_read = 0
                ORDER BY sent_timestamp DESC";

$result_messages = mysqli_query($conn, $sql_messages);
$messages = $result_messages ? mysqli_fetch_all($result_messages, MYSQLI_ASSOC) : [];
if ($result_messages) { mysqli_free_result($result_messages); }

mysqli_close($conn); 
?>

<main class="container">
    <div class="dashboard">
        <h2>Welcome, Admin <?php echo $admin_name; ?></h2>
        <p>Use this dashboard to manage all users, services, and appointments across the system.</p>
        
        <section class="dashboard-section management-controls">
            <h3>User Management</h3>
        <div class="button-grid">
                 <a href="admin-view-users.php?role=doctor" class="btn primary">View All Doctors</a>
                 <a href="admin-view-users.php?role=patient" class="btn secondary">View All Patients</a>
                 <a href="admin-view-users.php?role=all" class="btn tertiary">View All Users</a>
                 <a href="register.php" class="btn success">Add New User</a> 
            </div>
        </section>

        <section class="dashboard-section" style="max-width: 500px; margin: 30px auto;">
            <h3>➕ Add New Service</h3>
            <form action="add_service_process.php" method="POST" class="form-card" style="padding: 15px;">
                
                <label for="service_name">Service Name</label>
                <input type="text" id="service_name" name="service_name" required>
                
                <label for="category">Category (e.g., General, Specialist, Lab)</label>
                <input type="text" id="category" name="category" placeholder="Optional" style="margin-bottom: 10px;">
                
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="3" required></textarea>

                <button type="submit" class="btn small">Save New Service</button>
            </form>
        </section>
        
        <hr style="margin: 40px 0;">

        <section class="dashboard-section">
            <h3>📬 New Contact Messages (Unread)</h3>
            
            <?php if (!empty($messages)): ?>
                <table class="dashboard-table full-width">
                    <thead>
                        <tr>
                            <th>From</th>
                            <th>Subject</th>
                            <th>Received At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($messages as $msg): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($msg['name']); ?></strong><br>
                                <small><?php echo htmlspecialchars($msg['email']); ?></small>
                            </td>
                            <td>
                                <strong><?php echo htmlspecialchars($msg['subject']); ?></strong>
                                <p style="font-size: 0.9em; margin-top: 5px;"><?php echo htmlspecialchars(substr($msg['message_content'], 0, 80)) . '...'; ?></p>
                            </td>
                            <td><?php echo date('M d, Y h:i A', strtotime($msg['sent_timestamp'])); ?></td>
                            <td>
                                <a href="#" class="btn small" 
                                   onclick="alert('Full Message from <?php echo htmlspecialchars(addslashes($msg['name'])); ?>:\n\n<?php echo htmlspecialchars(addslashes($msg['message_content'])); ?>'); return false;">
                                    View Details
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="no-appointments">No new contact messages waiting. All clear! ✅</p>
            <?php endif; ?>
        </section>
        <section class="dashboard-section appointment-list">
            <h3>Global Appointment History (Total: <?php echo count($appointments); ?>)</h3>
            <?php if (!empty($appointments)): ?>
            
            <div class="table-responsive">
                <table class="dashboard-table full-width">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Date & Time</th>
                            <th>Doctor</th>
                            <th>Patient</th>
                            <th>Service</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($appointments as $appt): ?>
                        <tr>
                            <td>#<?php echo $appt['appointment_id']; ?></td>
                            <td>
                                **<?php echo date('M d, Y', strtotime($appt['appointment_date'])); ?>**<br>
                                <?php echo date('h:i A', strtotime($appt['appointment_time'])); ?>
                            </td>
                            <td>Dr. <?php echo htmlspecialchars($appt['doctor_name']); ?></td>
                            <td><?php echo htmlspecialchars($appt['patient_name']); ?></td>
                            <td><?php echo htmlspecialchars($appt['service_type']); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo strtolower($appt['status']); ?>">
                                    <?php echo htmlspecialchars($appt['status']); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <?php else: ?>
                <p class="no-appointments">No appointments have been booked in the system yet.</p>
            <?php endif; ?>
        </section>

    </div>
</main>

<?php include 'footer.php'; ?>