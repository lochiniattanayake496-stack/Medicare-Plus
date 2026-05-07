<?php 
$page_title = "Doctor Dashboard | Medicare Plus";
$active_page = "dashboard"; 
include 'header.php'; 
include 'db_connect.php'; 

// 1. --- SECURITY CHECK & SESSION VARIABLE ASSIGNMENT ---
// Check if the user is logged in AND is a doctor.
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor') {
    // Redirect to login page or display an error if security fails
    header('Location: login.php');
    exit();
}

$doctor_id = $_SESSION['user_id'];

// 2. --- FETCH DOCTOR NAME ---
$name_sql = "SELECT name FROM users WHERE user_id = '$doctor_id'";
$name_result = mysqli_query($conn, $name_sql);

if ($name_result && mysqli_num_rows($name_result) > 0) {
    $doctor_data = mysqli_fetch_assoc($name_result);
    // This defines the missing variable!
    $doctor_name = $doctor_data['name']; 
} else {
    // Fallback if user ID is valid but name couldn't be fetched
    $doctor_name = "Unknown Doctor";
}

// 3. --- FETCH UPCOMING APPOINTMENTS ---
$appointments_sql = "SELECT 
    a.*, 
    p.name AS patient_name 
    FROM appointments a
    INNER JOIN users p ON a.patient_id = p.user_id
    WHERE a.doctor_id = '$doctor_id' 
    AND a.appointment_date >= CURDATE()
    ORDER BY a.appointment_date ASC, a.appointment_time ASC";

$result = mysqli_query($conn, $appointments_sql);
$appointments = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);

// 4. --- FETCH PATIENT LIST (for the Report Upload Form) ---
// This is essential for the select dropdown in the form below
$patients_sql = "SELECT user_id, name FROM users WHERE role = 'patient' ORDER BY name ASC";
$patients_result = mysqli_query($conn, $patients_sql);
$patients = mysqli_fetch_all($patients_result, MYSQLI_ASSOC);
mysqli_free_result($patients_result);

// 5. --- FETCH MEDICAL REPORTS ASSIGNED TO THIS DOCTOR'S PATIENTS ---
// Reports assigned to the currently logged-in doctor
$reports_sql = "SELECT 
    r.report_title, 
    r.report_date, 
    r.file_path,
    p.name AS patient_name,
    u.name AS uploader_name
    FROM medical_reports r
    INNER JOIN users p ON r.patient_id = p.user_id
    INNER JOIN users u ON r.uploader_id = u.user_id
    WHERE r.doctor_id = '$doctor_id'
    ORDER BY r.report_date DESC";

$reports_result = mysqli_query($conn, $reports_sql);
$reports = mysqli_fetch_all($reports_result, MYSQLI_ASSOC);
mysqli_free_result($reports_result);

mysqli_close($conn); // Close the connection here after all queries are done
?>
<main>
    <div class="dashboard">
        <h2>Dr. <?php echo $doctor_name; ?>'s Dashboard</h2>
        <p>Your upcoming appointments and patient requests.</p>

        <section class="dashboard-section">
            <h3>Upcoming Consultations</h3>
            <?php if (!empty($appointments)): ?>
            
            <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>Date & Time</th>
                            <th>Patient</th>
                            <th>Service</th>
                            <th>Notes</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($appointments as $appt): ?>
                        <tr>
                            <td>
                                **<?php echo date('M d, Y', strtotime($appt['appointment_date'])); ?>**<br>
                                <?php echo date('h:i A', strtotime($appt['appointment_time'])); ?>
                            </td>
                            <td><?php echo htmlspecialchars($appt['patient_name']); ?></td>
                            <td><?php echo htmlspecialchars($appt['service_type']); ?></td>
                            <td class="notes-cell"><?php echo htmlspecialchars(substr($appt['booking_notes'], 0, 50)); ?>...</td>
                            <td>
                                <span class="status-badge status-<?php echo strtolower($appt['status']); ?>">
                                    <?php echo htmlspecialchars($appt['status']); ?>
                                </span>
                            </td>
                            <td>
                                <form action="update_appointment_status.php" method="POST" style="display:inline;">
                                    
                                    <input type="hidden" name="appointment_id" value="<?php echo $appt['appointment_id']; ?>">
                                    
                                    <select name="new_status" class="status-select">
                                        <option value="Pending" <?php echo ($appt['status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                        <option value="Confirmed" <?php echo ($appt['status'] == 'Confirmed') ? 'selected' : ''; ?>>Confirm</option>
                                        <option value="Cancelled" <?php echo ($appt['status'] == 'Cancelled') ? 'selected' : ''; ?>>Cancel</option>
                                        <option value="Completed" <?php echo ($appt['status'] == 'Completed') ? 'selected' : ''; ?>>Complete</option>
                                    </select>
                                    
                                    <button type="submit" name="update_status" class="btn small update-btn">Update</button>
                                </form>
                                </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            
            <?php else: ?>
                <p class="no-appointments">🎉 Congratulations, you have no appointments scheduled for today and beyond.</p>
            <?php endif; ?>
        </section>

        <hr/>

        <section class="dashboard-section">
            <h3>Patient Medical Reports Assigned to You</h3>

            <?php if (!empty($reports)): ?>
            <table class="dashboard-table full-width">
                <thead>
                    <tr>
                        <th>Report Title</th>
                        <th>Patient</th>
                        <th>Date Issued</th>
                        <th>Uploaded By</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reports as $report): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($report['report_title']); ?></td>
                        <td><?php echo htmlspecialchars($report['patient_name']); ?></td>
                        <td><?php echo date('M d, Y', strtotime($report['report_date'])); ?></td>
                        <td><?php echo htmlspecialchars($report['uploader_name']); ?> (Doctor/Staff)</td>
                        <td>
                            <a href="<?php echo htmlspecialchars($report['file_path']); ?>" target="_blank" class="btn small" style="background-color: #f39c12;">View/Download</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
                <p class="no-appointments">No medical reports are currently assigned to your patient list.</p>
            <?php endif; ?>
        </section>

        <hr style="margin: 40px 0;">

        <section class="dashboard-section">
            <h3>Upload New Patient Report / Lab Result</h3>
            <div class="form-card" style="max-width: 600px; margin: 20px auto; border-top-color: #1abc9c;">
                <form action="upload_report_process.php" method="POST" enctype="multipart/form-data">

                    <label for="patient_id">Assign to Patient</label>
                    <select id="patient_id" name="patient_id" required>
                        <option value="">-- Select Patient --</option>
                        <?php foreach ($patients as $patient): ?>
                            <option value="<?php echo htmlspecialchars($patient['user_id']); ?>">
                                <?php echo htmlspecialchars($patient['name']); ?> (ID: <?php echo $patient['user_id']; ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label for="report_title" style="margin-top: 10px;">Report Title</label>
                    <input id="report_title" name="report_title" type="text" required>
                    
                    <label for="report_type" style="margin-top: 10px;">Report Type</label>
                    <select id="report_type" name="report_type" required>
                        <option value="Lab Test">Lab Test</option>
                        <option value="Prescription">Prescription</option>
                        <option value="Summary">Summary</option>
                        <option value="Other">Other</option>
                    </select>

                    <div class="form-row">
                        <div class="col">
                            <label for="report_date">Date of Report</label>
                            <input id="report_date" name="report_date" type="date" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col">
                            <label for="report_file">Upload File (PDF/JPG/PNG)</label>
                            <input id="report_file" name="report_file" type="file" required accept=".pdf,.jpg,.jpeg,.png">
                        </div>
                    </div>
                    
                    <button class="btn" type="submit" style="margin-top: 20px; background-color: #1abc9c;">Upload Report</button>
                </form>
            </div>
        </section>
        
        </div>
</main>

<?php include 'footer.php'; ?>