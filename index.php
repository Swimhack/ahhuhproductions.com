<?php
// Ahhuh Productions - High Conversion Landing Page
// Tech Stack: PHP, HTML, CSS, JS, Postgres

// Placeholder for database connection logic
// require_once 'db/db_connect.php';

$success_msg = "";
$error_msg = "";

if (isset($_GET['status'])) {
    if ($_GET['status'] == 'success') {
        $success_msg = "Your request has been sent! We will check availability and get back to you shortly.";
    } elseif ($_GET['status'] == 'error') {
        $error_msg = "Something went wrong. Please check your fields and try again.";
    }
}
?>
<?php 
$page_title = "Home";
include 'includes/header.php'; 
?>

    <!-- Hero Section -->
    <header style="padding-top: 80px;">
        <!-- Video Loop Background -->
        <div class="video-bg-container">
            <!-- Replace with actual .mp4 loop for final production -->
            <video autoplay muted loop playsinline poster="assets/img/hero-bg.png">
                <source src="assets/video/hero.mp4" type="video/mp4">
            </video>
            <div class="video-overlay"></div>
        </div>

        <!-- Production Elements -->
        <div class="scanline"></div>
        <div class="viewfinder-corner top-left"></div>
        <div class="viewfinder-corner top-right"></div>
        <div class="viewfinder-corner bottom-left"></div>
        <div class="viewfinder-corner bottom-right"></div>

        <!-- Floating Accents -->
        <div class="floating-accent" style="top: 25%; left: 20%;"></div>
        <div class="floating-accent" style="top: 75%; right: 15%; animation-delay: 1s;"></div>

        <div class="hero-content">
            <div class="brackets reveal">
                <h1>AHHUH <br> <span>PRODUCTIONS</span></h1>
            </div>
            <p class="hero-tagline reveal" style="transition-delay: 0.2s;">Professional Photography, Videography, DJ Services, and Premium Photo Booths.</p>
            <div class="hero-btns reveal" style="transition-delay: 0.4s;">
                <a href="#booking" class="btn btn-primary">Check Availability</a>
                <a href="#services" class="btn" style="color: #fff; border: 1px solid #fff; margin-left: 10px;">The Studio</a>
            </div>
        </div>
    </header>

    <!-- Markets Section: Private & Corporate -->
    <section class="section-padding" style="background: linear-gradient(to right, #000 50%, #0c0c0c 50%); overflow: hidden;">
        <div class="container" style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;">
            <div class="reveal-left">
                <h2 style="font-size: 3rem; margin-bottom: 2rem;">Private <span style="color: var(--primary-color);">Parties</span></h2>
                <p style="color: var(--text-secondary); margin-bottom: 2rem;">Elevate your celebration with high-octane energy and flawless media capture. We keep the party alive and the memories vivid.</p>
                <ul style="list-style: none; color: var(--text-secondary);">
                    <li style="margin-bottom: 10px;"><i class="fas fa-check" style="color: var(--primary-color);"></i> Weddings & Galas</li>
                    <li style="margin-bottom: 10px;"><i class="fas fa-check" style="color: var(--primary-color);"></i> Birthday Experiences</li>
                    <li style="margin-bottom: 10px;"><i class="fas fa-check" style="color: var(--primary-color);"></i> VIP Private Events</li>
                </ul>
            </div>
            <div class="reveal">
                <h2 style="font-size: 3rem; margin-bottom: 2rem;">Corporate <span style="color: var(--primary-color);">Events</span></h2>
                <p style="color: var(--text-secondary); margin-bottom: 2rem;">Professionalism meets creativity. Our team delivers high-end DJ production and video recaps that reflect your brand's excellence.</p>
                <ul style="list-style: none; color: var(--text-secondary);">
                    <li style="margin-bottom: 10px;"><i class="fas fa-check" style="color: var(--primary-color);"></i> Brand Activations</li>
                    <li style="margin-bottom: 10px;"><i class="fas fa-check" style="color: var(--primary-color);"></i> Corporate Recaps</li>
                    <li style="margin-bottom: 10px;"><i class="fas fa-check" style="color: var(--primary-color);"></i> Professional Sound & Lighting</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- Stats Counter Bar -->
    <section style="padding: 60px 0; background: var(--surface-color); border-top: 1px solid #222; border-bottom: 1px solid #222;">
        <div class="container" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 2rem;">
            <div class="counter-box">
                <span class="counter-number" data-target="500">0</span>
                <p style="text-transform: uppercase; font-size: 0.8rem; letter-spacing: 2px;">Events Delivered</p>
            </div>
            <div class="counter-box">
                <span class="counter-number" data-target="150">0</span>
                <p style="text-transform: uppercase; font-size: 0.8rem; letter-spacing: 2px;">Booth Bookings</p>
            </div>
            <div class="counter-box">
                <span class="counter-number" data-target="1000">0</span>
                <p style="text-transform: uppercase; font-size: 0.8rem; letter-spacing: 2px;">Smiles Captured</p>
            </div>
            <div class="counter-box">
                <span class="counter-number" data-target="25">0</span>
                <p style="text-transform: uppercase; font-size: 0.8rem; letter-spacing: 2px;">Corporate Partners</p>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="section-padding container">
        <div class="section-title">
            <h2>Our Offerings</h2>
            <div class="line"></div>
        </div>
        <div class="services-grid">
            <div class="service-card">
                <i class="fas fa-camera-retro"></i>
                <h3>Photography</h3>
                <p>High-end event photography capturing every storytelling detail and narrative moment.</p>
                <a href="/services/photography.php" style="color: var(--primary-color); text-decoration: none; font-size: 0.8rem; display: inline-block; margin-top: 10px;">Explore Portfolio &rarr;</a>
            </div>
            <div class="service-card">
                <i class="fas fa-video"></i>
                <h3>Videography</h3>
                <p>Cinematic production-grade video recaps and emotionally resonant wedding films.</p>
                <a href="/services/videography.php" style="color: var(--primary-color); text-decoration: none; font-size: 0.8rem; display: inline-block; margin-top: 10px;">View Productions &rarr;</a>
            </div>
            <div class="service-card">
                <i class="fas fa-headphones"></i>
                <h3>DJ Entertainment</h3>
                <p>Elite soundscapes and high-energy mixing for corporate, weddings, and private events.</p>
                <a href="/services/dj.php" style="color: var(--primary-color); text-decoration: none; font-size: 0.8rem; display: inline-block; margin-top: 10px;">Check the Vibe &rarr;</a>
            </div>
            <div class="service-card">
                <i class="fas fa-sync"></i>
                <h3>Photo Booths</h3>
                <p>360 Video, DSLR Glam, and Digital booths with instant sharing for legendary memories.</p>
                <a href="/services/photo-booths.php" style="color: var(--primary-color); text-decoration: none; font-size: 0.8rem; display: inline-block; margin-top: 10px;">Choose Your Booth &rarr;</a>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section id="gallery" class="section-padding container">
        <div class="section-title">
            <h2>The Experience</h2>
            <div class="line"></div>
        </div>
        <div class="gallery-grid">
            <div class="gallery-item">
                <img src="assets/img/hero-bg.png" alt="Photo Booth Setup">
                <div class="gallery-overlay"><span>View Booth</span></div>
            </div>
            <div class="gallery-item">
                <img src="assets/img/dj-booth.png" alt="Professional DJ Sound">
                <div class="gallery-overlay"><span>View DJ</span></div>
            </div>
            <div class="gallery-item">
                <img src="assets/img/360-booth.png" alt="360 Rotating Booth">
                <div class="gallery-overlay"><span>View 360</span></div>
            </div>
        </div>
    </section>

    <!-- Booking Section ("Virtual Employee") -->
    <section id="booking" class="section-padding" style="background: #111;">
        <div class="container">
            <div class="booking-section">
                <div class="section-title">
                    <h2>Check Availability</h2>
                    <p style="color: var(--text-secondary); margin-top: 10px;">The search is over. Secure your date in less than 60 seconds.</p>
                </div>

                <?php if ($error_msg): ?>
                    <div style="background: #e60000; color: #fff; padding: 1.5rem; border-radius: 4px; margin-bottom: 2rem; text-align: center;">
                        <i class="fas fa-exclamation-triangle"></i> <?php echo $error_msg; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="api/check-availability.php" class="booking-form">
                    <input type="hidden" name="page_source" value="home">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" placeholder="John Doe" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="john@example.com" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" placeholder="(555) 000-0000">
                    </div>
                    <div class="form-group">
                        <label for="date">Event Date</label>
                        <input type="date" id="date" name="date" required>
                    </div>
                    <div class="form-group">
                        <label for="type">Event Type</label>
                        <select id="type" name="type">
                            <option value="wedding">Wedding</option>
                            <option value="corporate">Corporate Activation</option>
                            <option value="party">Birthday / Private Party</option>
                            <option value="concert">Concert / Festival</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="service">Interested In</label>
                        <select id="service" name="service">
                            <option value="booth">Photo Booth Only</option>
                            <option value="dj">DJ Services</option>
                            <option value="combo">Full Event Package (DJ + Booth)</option>
                            <option value="media">Media Only (Photo/Video)</option>
                        </select>
                    </div>
                    <div class="form-group form-full">
                        <label for="message">Tell us about your event (Details)</label>
                        <textarea id="message" name="message" rows="4" placeholder="Anything else we should know?"></textarea>
                    </div>
                    <div class="form-full" style="text-align: center; margin-top: 1rem;">
                        <button type="submit" class="btn btn-primary" style="width: 100%; max-width: 400px;">Check My Date</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Merchandise (Future Proofing) -->
    <section class="section-padding container" style="text-align: center;">
        <div class="section-title">
            <h2>The Collection</h2>
            <div class="line"></div>
        </div>
        <div style="background: var(--surface-color); padding: 5rem; border-radius: 8px; border: 1px dashed var(--primary-color);">
            <i class="fas fa-tshirt" style="font-size: 4rem; color: var(--primary-color); margin-bottom: 2rem;"></i>
            <h3>Ahhuh Merch Coming Soon</h3>
            <p style="color: var(--text-secondary); margin-top: 1rem;">We're crafting something special. Stay tuned for official Ahhuh Productions gear.</p>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
