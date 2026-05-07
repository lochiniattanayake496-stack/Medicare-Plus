<?php 
$page_title = "Medicare Plus | Home";
$active_page = "home";
include 'header.php'; 
?>

<section class="banner">
    <img src="images/dashboard.jpg" alt="Hospital Banner" />
    <div class="banner-text">
        <h2>Your Health, Our Priority</h2> 
        <p>Quality care and reliable diagnostics — all under one roof.</p>
        <a href="appointment.php" class="btn large-btn">Book Your Appointment Now</a>
    </div>
</section>

<main class="container">
    <h2>Welcome to Medicare Plus!</h2>
    <p>Your trusted healthcare partner for better living.</p>

    
    <section class="prominent-services-section">
        <h3 class="section-title">Seamless Care, Always Available</h3>
        <p class="section-description">From urgent situations to planned procedures, Medicare Plus is equipped to provide comprehensive medical support 24/7.</p>
        
        <div class="service-card-grid">
            
            <div class="service-card">
                <div class="icon">🚑</div>
                <h4>Emergency Treatment Unit</h4>
                <p>Immediate medical attention when you need it most. Our Emergency Care Hub is here for your emergencies, ensuring swift and comprehensive treatment.</p>
                <a href="services.php" class="btn">For Urgent Care</a>
            </div>

            <div class="service-card">
                <div class="icon">🏥</div>
                <h4>Ambulance Service</h4>
                <p>Swift and reliable ambulance service at your service. Count on us for quick and professional medical transportation to ensure your well-being.</p>
                <a href="contact.php" class="btn">Call for Service</a>
            </div>
            
            <div class="service-card">
                <div class="icon">⚕️</div>
                <h4>Surgery Centre</h4>
                <p>Our Surgery Centre provides personalized care with skilled surgeons who guide you through every step, ensuring safe procedures, expert treatment, and compassionate support.</p>
                <a href="services.php" class="btn">Learn About Surgery</a>
            </div>
            
        </div>
    </section>
    
    <section class="services-highlight">
        <h3>Our Core Specialities</h3>
        <p class="small">Dedicated departments ensuring specialized care for every health need.</p>
        
        <div class="features-grid">
            <div class="feature-card">
                <h3>🩺 Cardiology</h3>
                <p>Advanced heart care and non-invasive diagnostic services.</p>
                <a href="services.php" class="small-link">Learn More &rarr;</a>
            </div>
            
            <div class="feature-card">
                <h3>👶 Pediatrics</h3>
                <p>Compassionate care for infants, children, and adolescents.</p>
                <a href="services.php" class="small-link">Learn More &rarr;</a>
            </div>
            
            <div class="feature-card">
                <h3>🧪 Laboratory Services</h3>
                <p>Reliable and fast results for all medical tests and screenings.</p>
                <a href="services.php" class="small-link">Learn More &rarr;</a>
            </div>

            <div class="feature-card">
                <h3>X Radiology & Imaging</h3>
                <p>Advanced X-ray and Ultrasound diagnostics by expert radiologists.</p>
                <a href="services.php" class="small-link">Learn More &rarr;</a>
            </div>

            
            <div class="feature-card">
                <h3>🧠 Neurology</h3>
                <p>Expert diagnosis and treatment for disorders of the brain and nervous system.</p>
                <a href="services.php" class="small-link">Learn More &rarr;</a>
            </div>

            <div class="feature-card">
                <h3>🦴 Orthopedics</h3>
                <p>Comprehensive care for bone, joint, and muscle health, from injury to recovery.</p>
                <a href="services.php" class="small-link">Learn More &rarr;</a>
            </div>
            
            <div class="feature-card">
                <h3>ผิวหนัง Dermatology</h3>
                <p>Specialized care for skin conditions, aesthetics, and dermatological surgery.</p>
                <a href="services.php" class="small-link">Learn More &rarr;</a>
            </div>

            <div class="feature-card">
                <h3>👁️ Ophthalmology</h3>
                <p>Advanced eye care services for vision correction, disease management, and surgery.</p>
                <a href="services.php" class="small-link">Learn More &rarr;</a>
            </div>

        </div>
    </section>
    
    <section class="why-choose-us-section">
        <h3>Why Choose Medicare Plus?</h3>
        
        <div class="split-content-container">
            
            <div class="split-content-image">
                 <img src="images/hospital_room.jpeg" alt="Modern hospital room" />
            </div>

            <div class="split-content-text-box">
                <p class="intro-text">We are committed to providing you with the **highest standard of care**, ensuring safety, comfort, and clinical excellence. **Discover the difference** personalized attention and modern technology can make in your health journey.</p>
                
                <div class="benefit-box-grid">
                    
                    <div class="benefit-card">
                        <h4>⭐ Expert Team</h4>
                        <p>Specialists with decades of experience ensure you receive the highest level of clinical excellence.</p>
                    </div>

                    <div class="benefit-card">
                        <h4>🛡️ Secure Portals</h4>
                        <p>Safe and easy access to all your records, reports, and prescriptions in a protected online environment.</p>
                    </div>
                    
                    <div class="benefit-card">
                        <h4>⏰ 24/7 Care</h4>
                        <p>Our dedicated Emergency Treatment Unit is fully operational around the clock for any urgent needs.</p>
                    </div>

                    <div class="benefit-card">
                        <h4>💲 Transparent Pricing</h4>
                        <p>Clear, upfront consultation fees with no hidden costs, giving you peace of mind.</p>
                    </div>
                    
                    <div class="benefit-card">
                        <h4>⚙️ Modern Infrastructure</h4>
                        <p>Utilizing the latest medical equipment and clean, modern facilities for effective treatment.</p>
                    </div>

                    <div class="benefit-card">
                        <h4>🎓 Continuous Training</h4>
                        <p>Our staff regularly updates their skills through local and international training programs.</p>
                    </div>
                    
                </div>
                <a href="about.php" class="btn small-link" style="margin-top: 20px;">Read Our Full Story &rarr;</a>
            </div>
        </div>
    </section>

    <section class="appointment-cta-section">
        <div class="cta-card">
            <h2>Need a Routine Check-up?</h2>
            <p>Schedule your consultation with a specialist today. It’s quick and easy.</p>
            <a href="appointment.php" class="btn large-btn">Book Appointment Online</a>
        </div>
    </section>

</main>

<?php 
include 'footer.php'; 
?>