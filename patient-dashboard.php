<?php 
$page_title = "Patient Dashboard | Medicare Plus";
$active_page = "dashboard";
include 'header.php'; // Includes session_start() and the header HTML
include 'db_connect.php'; // Includes database connection

// 1. SECURITY CHECK: Ensure user is logged in AND is a patient
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'patient') {
    // If not logged in as a patient, redirect them immediately
    header("Location: login.php");
    exit();
}

$patient_id = $_SESSION['user_id'];
$patient_name = htmlspecialchars($_SESSION['name']);

// 2. Fetch Patient's Appointments (NOW INCLUDING appointment_id and doctor_id)
$sql_appointments = "SELECT 
                        a.appointment_id,
                        a.doctor_id,
                        a.appointment_date, 
                        a.appointment_time, 
                        a.service_type, 
                        a.status,
                        u.name AS doctor_name, 
                        d.specialization
                    FROM appointments a
                    INNER JOIN doctors d ON a.doctor_id = d.doctor_id
                    INNER JOIN users u ON a.doctor_id = u.user_id
                    WHERE a.patient_id = '$patient_id'
                    ORDER BY a.appointment_date DESC, a.appointment_time DESC
                    LIMIT 5";

$result_appointments = mysqli_query($conn, $sql_appointments);
$appointments = mysqli_fetch_all($result_appointments, MYSQLI_ASSOC);
if ($result_appointments) { mysqli_free_result($result_appointments); }

// 3. Fetch Patient's Medical Reports (Requires Dummy Data in DB)
$sql_reports = "SELECT 
                    report_id, 
                    report_title, 
                    report_date, 
                    file_path
                FROM medical_reports
                WHERE patient_id = '$patient_id'
                ORDER BY report_date DESC
                LIMIT 3"; 

$result_reports = mysqli_query($conn, $sql_reports);
$reports = mysqli_fetch_all($result_reports, MYSQLI_ASSOC);
if ($result_reports) { mysqli_free_result($result_reports); }
mysqli_close($conn); 
?>

<main>
    <div class="dashboard">
        <h2>Welcome Back, <?php echo $patient_name; ?>!</h2>
        <p>Your portal for managing appointments and accessing medical reports.</p>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="success-alert"><?php echo htmlspecialchars($_SESSION['message']); ?></div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

        <section class="dashboard-section">
            <h3>Recent Appointments</h3>
            <?php if (!empty($appointments)): ?>
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Doctor</th>
                        <th>Service</th>
                        <th>Status</th>
                        <th>Action</th> </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $appt): ?>
                    
                    <tr class="<?php echo strtolower($appt['status']); ?>">
                        <td><?php echo date('M d, Y', strtotime($appt['appointment_date'])); ?></td>
                        <td><?php echo date('h:i A', strtotime($appt['appointment_time'])); ?></td>
                        <td>Dr. <?php echo htmlspecialchars($appt['doctor_name']); ?> (<?php echo htmlspecialchars($appt['specialization']); ?>)</td>
                        <td><?php echo htmlspecialchars($appt['service_type']); ?></td>
                        <td><span class="status-badge status-<?php echo strtolower($appt['status']); ?>"><?php echo htmlspecialchars($appt['status']); ?></span></td>
                        
                        <td>
                        <?php if ($appt['status'] == 'Completed'): ?>
                            <a href="#rate_<?php echo $appt['appointment_id']; ?>" 
                               class="btn small" 
                               id="rate_button_<?php echo $appt['appointment_id']; ?>"
                               onclick="document.getElementById('rating_form_row_<?php echo $appt['appointment_id']; ?>').style.display='table-row'; this.style.display='none'; return false;">
                                Rate
                            </a>
                        <?php else: ?>
                            N/A
                        <?php endif; ?>
                        </td>
                    </tr>
                    
                    <?php if ($appt['status'] == 'Completed'): ?>
                    <tr id="rating_form_row_<?php echo $appt['appointment_id']; ?>" style="display:none;">
                        <td colspan="6">
                            <form action="add_rating_process.php" method="POST" style="padding: 15px; background: #f9f9f9; border-left: 5px solid #1abc9c; margin: 5px 0; text-align: left;">
                                <input type="hidden" name="appointment_id" value="<?php echo $appt['appointment_id']; ?>">
                                <input type="hidden" name="doctor_id" value="<?php echo $appt['doctor_id']; ?>"> 
                                <input type="hidden" name="patient_id" value="<?php echo $patient_id; ?>"> 
                                
                                <strong style="margin-right: 15px;">Submit Your Feedback:</strong>
                                
                                <label style="font-weight: normal; margin-right: 5px;">Rating (1-5):</label>
                                <input type="number" name="rating" min="1" max="5" required style="width: 60px; padding: 5px; margin-right: 15px; border: 1px solid #ccc; display: inline-block;">
                                
                                <label style="font-weight: normal; margin-right: 5px;">Comment:</label>
                                <textarea name="feedback_text" placeholder="Optional comments..." rows="1" style="width: 40%; padding: 5px; border: 1px solid #ccc; vertical-align: middle; display: inline-block;"></textarea>
                                
                                <button type="submit" class="btn small" style="margin-left: 10px; background-color: #1abc9c;">Submit Rating</button>
                            </form>
                        </td>
                    </tr>
                    <?php endif; ?>
                    
                    <?php endforeach; ?>
                </tbody>
            </table>
            <p><a href="appointment.php" class="btn small">Book a New Appointment</a></p>
            <?php else: ?>
                <p>You have no recent appointments. <a href="appointment.php">Book your first one!</a></p>
            <?php endif; ?>
        </section>

        <hr/>

        <section class="dashboard-section">
            <h3>Medical Reports</h3>
            <?php if (!empty($reports)): ?>
            <ul class="report-list">
                <?php foreach ($reports as $report): ?>
                <li>
                    <strong><?php echo htmlspecialchars($report['report_title']); ?></strong>
                    (Issued: <?php echo date('M d, Y', strtotime($report['report_date'])); ?>)
                    <a href="<?php echo htmlspecialchars($report['file_path']); ?>" target="_blank" class="download-link">Download</a>
                </li>
                <?php endforeach; ?>
            </ul>
            <?php else: ?>
                <p>No medical reports are currently available in your file.</p>
            <?php endif; ?>
        </section>

    </div>
</main>

<?php include 'footer.php'; ?>