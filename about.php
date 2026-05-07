<?php
$page_title = "About Us | Medicare Plus";
$active_page = "about";
// Includes session start, <head>, <body> tag, and the dynamic navigation bar
include 'header.php';
?>

<!-- Large Banner Section for About Page (Using the updated style) -->
<section class="appointment-banner-section small-banner">
    <!-- Using the existing image path from your file -->
    <img src="images/about.jpg" alt="About Medicare Plus Banner" class="appointment-banner" />
    <div class="appointment-banner-text">
        <h2>About Medicare Plus</h2>
        <p>A legacy of care, powered by innovation.</p>
    </div>
</section>

<main class="container">
    <div class="about-details">
        
        <!-- Main Story Section -->
        <h3>Our Story: Dedicated to Your Well-being</h3>
        
        <!-- Two-Column Layout -->
        <div class="split-content-container">
            
            <!-- Left Side: Paragraph Content -->
            <div class="split-content-text-box">
                
                <p>
                    <b>Founding Vision and Commitment (1998):</b>
                    Medicare Plus was founded in 1998 with a singular vision: to establish a world-class healthcare center accessible to the community. We aimed to fuse cutting-edge medical technology with genuinely compassionate patient-centric care. Our commitment remains rooted in holistic healing, treating not just the illness, but the individual.
                </p>

                <p>
                    <b>A Beacon of Modern Medicine:</b>
                    Over two decades, Medicare Plus has grown into a leading multi-specialty hospital, recognized for our excellence in Cardiology, Neurology, and advanced diagnostic imaging. Our continuous investment in **modern infrastructure** and specialized units ensures that our patients receive efficient, accurate, and rapid treatment, especially in critical care scenarios.
                </p>
                
                <p>
                    <b>Empowering Our Community Through Education:</b>
                    We believe true healthcare extends beyond the hospital doors. Medicare Plus actively engages in community health initiatives, offering free screenings, educational workshops, and wellness programs. Our mission is to empower individuals to take proactive steps toward healthier lives, making wellness a shared community goal.
                </p>
                
                <p>
                    <b>Our Promise for the Future:</b>
                    Looking forward, Medicare Plus is dedicated to pioneering future advancements in medical treatment. This involves expanding our telemedicine capabilities, fostering international collaborations for knowledge exchange, and maintaining our status as a top-tier training facility for the next generation of medical experts. Your trust inspires our ongoing pursuit of excellence.
                </p>
                
                <a href="contact.php" class="btn small-link" style="margin-top: 20px;">Contact Our Administration Team &rarr;</a>
            </div>

            <!-- Right Side: Image Holder (Hospital Building) -->
            <div class="split-content-image">
                  <img src="images/hospital.jpg" alt="Modern hospital" />
                 
            </div>

        </div>

    </div>
    
    <!-- Core Values Section (Kept for balance) -->
    <section style="margin-top: 40px; text-align: center;">
        <h3>Our Core Values</h3>
        <!-- This grid uses the styles defined in style.css for benefit-box-grid -->
        <div class="benefit-box-grid" style="max-width: 900px; margin: 20px auto;">
            <div class="benefit-card"><h4>Integrity</h4><p>Upholding the highest ethical standards in all patient interactions and treatments.</p></div>
            <div class="benefit-card"><h4>Excellence</h4><p>Striving for clinical perfection through continuous learning and technological adoption.</p></div>
            <div class="benefit-card"><h4>Compassion</h4><p>Providing care with empathy, respect, and sensitivity to every patient's needs.</p></div>
        </div>
        <p style="margin-top: 25px;"><a href="doctors.php" class="btn small-link">View All Doctors & Specialists &rarr;</a></p>
    </section>

</main>

<?php
include 'footer.php';
?>