<?php
// Start the session to manage user login status and role
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Define a default title and link style if not set in the page
$page_title = $page_title ?? "Medicare Plus";
$active_page = $active_page ?? "home";


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <!-- ADDING THE FAVICON LINK HERE -->
    <link rel="icon" type="image/jpg" href="images/logo.jpg">
  
    
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    
    

    <header>
        <!-- Site Title as H1, wrapped in a link for navigation -->
        <a href="index.php" class="site-title-link">
            <h1>Medicare Plus</h1>
        </a>

        <!-- HAMBURGER MENU CHECKBOX & ICON -->
        <input type="checkbox" id="menu-toggle" class="menu-toggle">
        <label for="menu-toggle" class="menu-icon">
            <div class="bar"></div>
            <div class="bar"></div>
            <div class="bar"></div>
        </label>
        
        <!-- Navigation Container -->
        <nav class="main-nav">
            <a href="index.php" class="<?php echo ($active_page == 'home') ? 'active' : ''; ?>">Home</a>
            <a href="about.php" class="<?php echo ($active_page == 'about') ? 'active' : ''; ?>">About</a>
            <a href="services.php" class="<?php echo ($active_page == 'services') ? 'active' : ''; ?>">Services</a>
            <a href="doctors.php" class="<?php echo ($active_page == 'doctors') ? 'active' : ''; ?>">Doctors</a>
            <a href="appointment.php" class="<?php echo ($active_page == 'appointment') ? 'active' : ''; ?>">Book Appointment</a>
            
            <?php if (isset($_SESSION['user_id'])): 
                $dashboard_link = ($_SESSION['role'] === 'doctor') ? 'doctor-dashboard.php' : 'patient-dashboard.php';
            ?>
                <a href="<?php echo $dashboard_link; ?>" class="<?php echo ($active_page == 'dashboard') ? 'active' : ''; ?>">Dashboard</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php" class="<?php echo ($active_page == 'login') ? 'active' : ''; ?>">Login</a>
                <a href="register.php" class="<?php echo ($active_page == 'register') ? 'active' : ''; ?>">Register</a> 
            <?php endif; ?>

            <a href="contact.php" class="<?php echo ($active_page == 'contact') ? 'active' : ''; ?>">Contact</a>
        </nav>
    </header>