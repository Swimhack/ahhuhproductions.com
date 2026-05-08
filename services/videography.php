<?php 
$page_title = "Cinematic Videography Services | Ahhuh Productions";
$page_description = "Premium videography and event cinematography. High-end storytelling for weddings, corporate activations, and legendary private events.";
include '../includes/header.php'; 
?>

<!-- Hero Section -->
<header style="padding-top: 120px; height: 60vh; min-height: 400px; display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden; background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('/assets/img/360-booth.png') no-repeat center center/cover;">
    <div class="video-overlay"></div>
    <div class="hero-content">
        <div class="brackets reveal active">
            <h1 style="font-size: clamp(1.5rem, 5vw, 4rem);">Professional <br> <span>Videography</span></h1>
        </div>
        <p class="hero-tagline reveal active" style="transition-delay: 0.2s;">Cinematic Excellence and Professional Narrative Media Production.</p>
    </div>
</header>

<section class="section-padding container">
    <div class="section-title">
        <h2>Legendary Storytelling</h2>
        <div class="line"></div>
    </div>
    
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;">
        <div class="reveal-left active">
            <h3 style="margin-bottom: 1.5rem; font-family: var(--font-heading); text-transform: uppercase; color: var(--primary-color);">Motion Graphics & Cinematic Precision</h3>
            <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">Ahhuh Productions provides more than just a camera operator. We provide a cinematic experience that preserves the energy and atmosphere of your most important moments.</p>
            <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">From corporate highlight reels in the Energy Corridor to emotionally resonant wedding films across Houston and Katy, our team utilizes high-end cinema tools to deliver a production-grade product.</p>
            <a href="#booking" class="btn btn-primary">Check Availability</a>
        </div>
        <div class="reveal active">
            <img src="/assets/img/dj-booth.png" alt="Professional Videography" style="width: 100%; border-radius: 8px; box-shadow: 0 20px 50px rgba(0,0,0,0.5);">
        </div>
    </div>
</section>

<!-- Services Grid -->
<section style="background: var(--surface-color); padding: 80px 0;">
    <div class="container">
        <div class="section-title">
            <h2>Media Production Capabilities</h2>
        </div>
        <div class="services-grid">
            <div class="service-card">
                <i class="fas fa-video"></i>
                <h3>Event Recaps</h3>
                <p>High-octane highlight reels that capture the soul of your party or activation.</p>
            </div>
            <div class="service-card">
                <i class="fas fa-film"></i>
                <h3>Wedding Films</h3>
                <p>Narrative, cinematic storytelling that captures your wedding day perfectly.</p>
            </div>
            <div class="service-card">
                <i class="fas fa-bullhorn"></i>
                <h3>Brand Content</h3>
                <p>Professional video content for businesses looking to elevate their digital presence.</p>
            </div>
        </div>
    </div>
</section>

<!-- Booking Section -->
<section id="booking" class="section-padding container">
    <div class="booking-section">
        <div class="section-title">
            <h2>Book Your Production</h2>
            <p style="color: var(--text-secondary); margin-top: 10px;">Secure cinematic coverage for your next major event.</p>
        </div>

        <form method="POST" action="/api/check-availability.php" class="booking-form">
            <input type="hidden" name="page_source" value="videography">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" placeholder="John Doe" required>
            </div>
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="john@example.com" required>
            </div>
            <div class="form-group">
                <label for="date">Event Date</label>
                <input type="date" id="date" name="date" required>
            </div>
            <div class="form-group">
                <label for="service">Service Type</label>
                <select id="service" name="service">
                    <option value="recap">Event Recap Video</option>
                    <option value="wedding">Wedding Cinematography</option>
                    <option value="corporate">Corporate Brand Video</option>
                </select>
            </div>
            <div class="form-group form-full">
                <label for="message">Describe Your Vision</label>
                <textarea id="message" name="message" rows="4" placeholder="Anything special we should know?"></textarea>
            </div>
            <div class="form-full" style="text-align: center; margin-top: 1rem;">
                <button type="submit" class="btn btn-primary" style="width: 100%; max-width: 400px;">Request A Quote</button>
            </div>
        </form>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
