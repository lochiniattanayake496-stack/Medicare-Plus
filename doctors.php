<?php 
$page_title = "Our Doctors | Medicare Plus";
$active_page = "doctors";
include 'header.php'; // Includes session_start() and the header HTML

include 'db_connect.php'; // Includes database connection

// 1. PHP to Handle Filter Selection
$specialization_filter = "";
if (isset($_GET['spec']) && $_GET['spec'] !== "") {
    // Sanitize the input to prevent SQL injection
    $specialization_filter = mysqli_real_escape_string($conn, $_GET['spec']);
}

// 2. Build the main SQL Query to fetch Doctors
$sql = "SELECT 
            u.user_id, 
            u.name, 
            d.specialization, 
            d.experience_years, 
            d.qualifications, 
            d.consultation_charge, 
            d.availability_schedule,
            d.image_filename 
        FROM users u
        INNER JOIN doctors d ON u.user_id = d.doctor_id
        WHERE u.role = 'doctor'";

// Append filter condition if a specialization is selected
if ($specialization_filter) {
    $sql .= " AND d.specialization = '$specialization_filter'";
}

$sql .= " ORDER BY u.name ASC";

$result = mysqli_query($conn, $sql);
$doctors = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_free_result($result);

// Set the currently selected specialization for the filter form
$current_spec = $specialization_filter;


$sql_specs = "SELECT DISTINCT specialization FROM doctors ORDER BY specialization ASC";
$result_specs = mysqli_query($conn, $sql_specs);

$specs = []; // Initialize an array to hold the specializations

if ($result_specs) {
    // Manual loop replaces mysqli_fetch_all(..., MYSQLI_COLUMN)
    while ($row = mysqli_fetch_assoc($result_specs)) {
        
        $specs[] = $row['specialization']; 
    }
    mysqli_free_result($result_specs);
}
// -------------------------------------------------------------------
?>

<section class="appointment-banner-section small-banner">
    <img src="images/professionals.jpeg" alt="Dedicated Medical Professionals" class="appointment-banner" />
    <div class="appointment-banner-text">
        <h2>Our Dedicated Medical Professionals</h2>
        <p>Find the right specialist for your healthcare journey.</p>
    </div>
</section>

<main class="container">
    <section class="doctors-intro">
        <h2>Meet Our Trusted Specialists</h2>
        <p>Browse our list of experienced doctors. You can filter by specialization or book an appointment directly.</p>
    </section>

    <section class="filter-controls" style="max-width: 800px; margin: 20px auto; padding: 15px; background: #fff; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.05);">
        <form action="doctors.php" method="GET" style="display: flex; gap: 15px; align-items: flex-end; justify-content: center; padding: 0; margin: 0; box-shadow: none;">
            <div style="flex-grow: 1; max-width: 300px;">
                <label for="specialization" style="font-weight: bold; margin-bottom: 5px;">Filter by Specialization: </label>
                <select id="specialization" name="spec" style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ccc;">
                    <option value="">All Specializations</option>
                    
                    <?php 
                    // Loop uses the dynamically generated $specs array
                    foreach ($specs as $spec):
                        $selected = ($current_spec === $spec) ? 'selected' : '';
                        echo "<option value='" . htmlspecialchars($spec) . "' {$selected}>" . htmlspecialchars($spec) . "</option>";
                    endforeach;
                    ?>
                    
                </select>
            </div>
            <button type="submit" class="btn small">Filter</button> 
        </form>
    </section>

    <div class="doctors-grid">
        <?php if (!empty($doctors)): ?>
            <?php foreach ($doctors as $doctor): ?>
                <div class="doctor-card">
                    
                    <img src="images/<?php echo htmlspecialchars($doctor['image_filename']); ?>" 
                         alt="Dr. <?php echo htmlspecialchars($doctor['name']); ?>" />
                    
                    <section class="doctor-details">
                        <h4>Dr. <?php echo htmlspecialchars($doctor['name']); ?></h4>
                        <p class="specialty" style="color: #004AAD; font-weight: bold; margin-top: -10px; margin-bottom: 10px;"><?php echo htmlspecialchars($doctor['specialization']); ?></p>
                        
                        <p style="font-size: 0.9em; line-height: 1.4; text-align: left;">
                            <strong>Experience:</strong> <?php echo htmlspecialchars($doctor['experience_years']); ?> years<br>
                            <strong>Qualifications:</strong> <?php echo htmlspecialchars($doctor['qualifications']); ?><br>
                            <strong>Fee:</strong> Rs. <?php echo number_format($doctor['consultation_charge'], 2); ?><br>
                            <strong>Available:</strong> <?php echo htmlspecialchars($doctor['availability_schedule']); ?>
                        </p>
                        
                        <p class="rating-placeholder" style="color: #FFD700; margin: 10px 0;">★ ★ ★ ★ ☆ (4.5)</p>
                        
                        <a href="appointment.php?doctor_id=<?php echo $doctor['user_id']; ?>" class="btn">Book Now</a>
                    </section>
                </div> 
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align: center; grid-column: 1 / -1;">No doctors found matching your criteria. Please try a different specialization.</p>
        <?php endif; ?>
    </div>
</main>
<?php 
mysqli_close($conn); 
include 'footer.php'; 
?>