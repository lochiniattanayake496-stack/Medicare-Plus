<?php 
$page_title = "Our Services | Medicare Plus";
$active_page = "services";
include 'header.php'; 
?>

<section class="appointment-banner-section small-banner">
    <img src="images/medical.jpeg" alt="Medical Expertise at Your Service" class="appointment-banner" />
    <div class="appointment-banner-text">
        <h2>Medical Expertise at Your Service</h2>
        <p>A comprehensive range of clinical and diagnostic services designed for seamless care.</p>
        <a href="doctors.php" class="btn large-btn" style="background-color: #1abc9c; color: white;">Consult Now!</a>
    </div>
</section>

<main class="container">
    
    <section class="services-intro" style="margin-top: 20px;">
        <h2>Discover Our Specialized Units</h2>
        <p class="small">We offer advanced, focused care across numerous medical disciplines.</p>
    </section>

    <section class="doctors-grid" style="padding: 20px; max-width: 1200px; margin: 0 auto;">
        
        <div class="doctor-card">
            <img src="images/baby_unit.jpeg" alt="Baby Unit" />
            <div class="doctor-details">
                <h3>👶 Baby Unit</h3>
                <p>Specialized care supporting mothers and newborns, ensuring a healthy start to life with dedicated pediatric staff.</p>
            </div>
        </div>
        
        <div class="doctor-card">
            <img src="images/ecg.jpeg" alt="Mobile Laboratory & ECG Service" />
            <div class="doctor-details">
                <h3>🧪 Mobile Lab & ECG</h3>
                <p>Hospital-quality testing brought to wherever you are—offering convenience for laboratory and cardiac monitoring.</p>
            </div>
        </div>
        
        <div class="doctor-card">
            <img src="images/maternity.jpeg" alt="Maternity Ward" />
            <div class="doctor-details">
                <h3>🤰 Maternity Ward</h3>
                <p>Comfortable, safe maternity ward providing expert obstetric support and compassionate prenatal/postnatal care.</p>
            </div>
        </div>
        
        <div class="doctor-card">
            <img src="images/cardiology.jpeg" alt="Cardiology" />
            <div class="doctor-details">
                <h3>🩺 Cardiology Services</h3>
                <p>Advanced heart care, including ECG, stress testing, and expert cardiac rehabilitation programs.</p>
            </div>
        </div>

        <div class="doctor-card">
            <img src="images/radiology.jpg" alt="Radiology & Imaging" />
            <div class="doctor-details">
                <h3>X Radiology & Imaging</h3>
                <p>State-of-the-art X-ray, Ultrasound, and CT scanning services with swift reporting for accurate diagnosis.</p>
            </div>
        </div>

        <div class="doctor-card">
            <img src="images/orthopedic.jpeg" alt="Orthopedics" />
            <div class="doctor-details">
                <h3>🦴 Orthopedic Centre</h3>
                <p>Comprehensive treatment for bone, joint, and muscle health, from minimally invasive surgery to physical therapy.</p>
            </div>
        </div>
        
        <div class="doctor-card">
            <img src="images/dermatology.jpeg" alt="Dermatology" />
            <div class="doctor-details">
                <h3>ผิวหนัง Dermatology Clinic</h3>
                <p>Diagnosis and treatment of skin, hair, and nail conditions, including cosmetic and minor surgical procedures.</p>
            </div>
        </div>

        <div class="doctor-card">
            <img src="images/physiotherepy.jpeg" alt="Physiotherapy" />
            <div class="doctor-details">
                <h3>🚶 Physiotherapy & Rehab</h3>
                <p>Personalized rehabilitation programs to restore function and mobility after injury or surgery.</p>
            </div>
        </div>
        
        <div class="doctor-card">
            <img src="images/pharmacy.jpeg" alt="Pharmacy" />
            <div class="doctor-details">
                <h3>💊 24/7 In-House Pharmacy</h3>
                <p>Fully stocked pharmacy ensuring immediate access to prescription medications and essential healthcare items.</p>
            </div>
        </div>
        
        <div class="doctor-card">
            <img src="images/dental.jpeg" alt="Dental Clinic" />
            <div class="doctor-details">
                <h3>🦷 Dental Care</h3>
                <p>General check-ups, cleanings, root canals, and cosmetic dentistry provided by skilled dental surgeons.</p>
            </div>
        </div>

        <div class="doctor-card">
            <img src="images/ent.jpeg" alt="ENT Clinic" />
            <div class="doctor-details">
                <h3>👂 ENT Clinic</h3>
                <p>Specialized diagnosis and treatment for conditions affecting the Ear, Nose, and Throat for both adults and children.</p>
            </div>
        </div>

        <div class="doctor-card">
            <img src="images/wellness.jpeg" alt="Wellness & Check-up Center" />
            <div class="doctor-details">
                <h3>💚 Wellness Center</h3>
                <p>Customized full body check-up packages, health screenings, and preventative care consultations.</p>
            </div>
        </div>
        
    </section>
    
    <section class="appointment-cta-section" style="margin: 40px auto;">
        <div class="cta-card">
            <h2>Need Urgent Assistance?</h2>
            <p>Our dedicated Emergency Treatment Unit is available 24/7 for immediate, comprehensive care.</p>
            <a href="contact.php" class="btn large-btn">Call Emergency Hotline</a>
        </div>
    </section>

</main>

<?php 
include 'footer.php'; 
?>