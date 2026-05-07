<?php 
$page_title = "Manage Users | Medicare Plus Admin";
$active_page = "dashboard";
include 'header.php'; // Includes session_start() and the header HTML
include 'db_connect.php'; // Includes database connection

// 1. SECURITY CHECK: Ensure user is logged in AND is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['error'] = "Access denied. You must be an administrator.";
    header("Location: login.php");
    exit();
}

// 2. Determine Filter (if viewing only Doctors or Patients)
$filter_role = $_GET['role'] ?? 'all';
$where_clause = '';
$display_title = 'All System Users';

if ($filter_role !== 'all' && in_array($filter_role, ['patient', 'doctor', 'admin'])) {
    $where_clause = "WHERE role = '" . mysqli_real_escape_string($conn, $filter_role) . "'";
    $display_title = ucfirst($filter_role) . 's List';
}

// 3. Fetch Users
$sql_users = "SELECT 
                user_id, 
                name, 
                email, 
                role, 
                contact_number, 
                dob 
            FROM users 
            $where_clause
            ORDER BY user_id ASC";

$result_users = mysqli_query($conn, $sql_users);
$users = mysqli_fetch_all($result_users, MYSQLI_ASSOC);
mysqli_free_result($result_users);
mysqli_close($conn); 
?>

<main class="container">
    <div class="dashboard">
        <h2><?php echo $display_title; ?></h2>
        <p>Total users found: **<?php echo count($users); ?>**</p>

        <a href="admin-dashboard.php" class="btn small secondary" style="margin-bottom: 20px;">
            &larr; Back to Admin Dashboard
        </a>

        <?php if (!empty($users)): ?>
        
        <div class="table-responsive">
            <table class="dashboard-table full-width">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Role</th>
                        <th>Email</th>
                        <th>Contact</th>
                        <th>Date of Birth</th>
                        </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td>#<?php echo $user['user_id']; ?></td>
                        <td><?php echo htmlspecialchars($user['name']); ?></td>
                        <td>
                            <span class="status-badge status-<?php echo strtolower($user['role']); ?>">
                                <?php echo ucfirst($user['role']); ?>
                            </span>
                        </td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo htmlspecialchars($user['contact_number']); ?></td>
                        <td><?php echo date('M d, Y', strtotime($user['dob'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <?php else: ?>
            <p class="no-appointments">No <?php echo $display_title; ?> found in the system.</p>
        <?php endif; ?>
    </div>
</main>

<?php include 'footer.php'; ?>