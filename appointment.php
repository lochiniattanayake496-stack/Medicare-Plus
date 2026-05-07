<?php 
$page_title = "Book Appointment | Medicare Plus";
$active_page = "appointment";
include 'header.php'; // Includes session_start() and the header HTML
include 'db_connect.php'; // Includes database connection

// 1. SECURITY CHECK: Only logged-in users (assumed to be the patient) can book
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Please log in to book an appointment.";
    header("Location: login.php");
    exit();
}

$patient_id = $_SESSION['user_id'];
$patient_name = htmlspecialchars($_SESSION['name']); // Fetch patient name from session
$patient_email = "Email will be fetched in the DB (or assumed from login)"; 

// 2. Fetch list of doctors dynamically from the database
$sql_doctors = "SELECT 
                    u.user_id, 
                    u.name, 
                    d.specialization, 
                    d.consultation_charge
                FROM users u
                INNER JOIN doctors d ON u.user_id = d.doctor_id
                WHERE u.role = 'doctor'
                ORDER BY u.name ASC";

$result_doctors = mysqli_query($conn, $sql_doctors);
$doctors = mysqli_fetch_all($result_doctors, MYSQLI_ASSOC);
mysqli_free_result($result_doctors);
 

$services_sql = "SELECT service_id, name FROM services ORDER BY name ASC";
$services_result = mysqli_query($conn, $services_sql);
$services = mysqli_fetch_all($services_result, MYSQLI_ASSOC);
mysqli_close($conn);
?>

<main>
    <div class="appointment-banner-section">
        <img src="images/calander.jpeg" alt="Booking Banner" class="appointment-banner" />
        <div class="appointment-banner-text">
            <h2>Book Your Consultation Today</h2>
            <p>Schedule your next appointment with a specialist.</p>
        </div>
    </div>

    <section id="booking-form">
        <form class="form-card" action="book_appointment_process.php" method="POST">
            <h2>New Appointment Request</h2>

            <?php if (isset($_SESSION['error'])): ?>
                <p style="color: red; font-weight: bold; text-align: center;"><?php echo htmlspecialchars($_SESSION['error']); ?></p>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <input type="hidden" name="patient_id" value="<?php echo $patient_id; ?>">
            
            <label>Patient Name (Auto-filled)</label>
            <input type="text" value="<?php echo $patient_name; ?>" disabled>

            <div class="form-row">
                <div class="col">
                    <label for="doctor_id">Select Doctor</label>
                    <select id="doctor_id" name="doctor_id" required>
                        <option value="">-- Choose a Doctor --</option>
                        <?php foreach ($doctors as $doctor): ?>
                            <option value="<?php echo $doctor['user_id']; ?>">
                                Dr. <?php echo htmlspecialchars($doctor['name']); ?> 
                                (<?php echo htmlspecialchars($doctor['specialization']); ?>) - Rs. <?php echo number_format($doctor['consultation_charge'], 2); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col">
                    <label for="service_type">Service / Visit type</label>
                    <select id="service_type" name="service_id" required>
                     <option value="">-- Choose service --</option>
                   <?php foreach ($services as $service): ?>
              <option value="<?php echo htmlspecialchars($service['service_id']); ?>">
                 <?php echo htmlspecialchars($service['name']); ?>
               </option>
          <?php endforeach; ?>
             </select>
                </div>
            </div>

            <div class="form-row">
                <div class="col">
                    <label for="appointment_date">Preferred Date</label>
                    <input id="appointment_date" name="appointment_date" type="date" required min="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="col">
                    <label for="appointment_time">Preferred Time</label>
                    <input id="appointment_time" name="appointment_time" type="time" required>
                </div>
            </div>

            <label for="booking_notes">Reason for Appointment (Briefly)</label>
            <textarea id="booking_notes" name="booking_notes" rows="3" placeholder="e.g., Follow-up for blood pressure check, new symptoms for flu."></textarea>

            <button class="btn" type="submit">Confirm Booking Request</button>
            <p class="small">You will receive a confirmation on your **Dashboard** once the doctor approves the request.</p>
        </form>
    </section>
</main>

<?php include 'footer.php'; ?>