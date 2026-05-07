<?php
// Note: session_start() is included in header.php
$page_title = "Contact Us | Medicare Plus";
$active_page = "contact";
include 'header.php'; // Includes session_start() and the header HTML

?>

<section class="contact-banner-section">
    <img src="images/contact.jpg" alt="Contact Us" class="contact-banner" />
    <div class="contact-banner-text">
        <h2>We're Here To Help You</h2>
        <p>Call, email, or visit us - our team is ready to assist you.</p>
    </div>
</section>

<main class="container">
    <?php if (isset($_SESSION['message'])): ?>
        <p style="color: green; font-weight: bold; text-align: center; margin-top: 20px;"><?php echo htmlspecialchars($_SESSION['message']); ?></p>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <p style="color: red; font-weight: bold; text-align: center; margin-top: 20px;"><?php echo htmlspecialchars($_SESSION['error']); ?></p>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <section class="grid">
        <section class="panel">
            <h3>Contact Details</h3>
            <p><strong>Phone:</strong> +94 11 234 5678</p>
            <p><strong>Email:</strong> info@medicareplus.lk</p>
            <p><strong>Address:</strong> 123 Health Street, Kandy</p>
            <h4>Opening Hours</h4>
            <p>Mon - Fri: 8:00 AM - 6:00 PM<br>Sat: 9:00 AM - 5:00 PM</p>
        </section>

        <aside class="panel">
            <h3>Send Us a Message</h3>
            <form id="contactForm" action="contact_process.php" method="POST">
                
                <label for="name">Name</label>
                <input type="text" id="name" name="name" required><br />

                <label for="email">Email</label>
                <input type="email" id="email" name="email" required><br />

                <label for="subject">Subject</label>
                <input type="text" id="subject" name="subject" required><br />
                
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="5" required></textarea><br />

                <button class="btn" type="submit">Send Message</button>
            </form>
        </aside>
    </section>
</main>

<?php include 'footer.php'; ?>