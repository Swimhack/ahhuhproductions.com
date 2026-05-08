<?php 
$page_title = "Professional Event Photography | Ahhuh Productions";
$page_description = "Capture every moment with professional event photography. Our high-end storytelling preserves your memories with cinematic precision and technical excellence.";
include '../includes/header.php'; 
?>

<!-- Hero Section -->
<header style="padding-top: 120px; height: 60vh; min-height: 400px; display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden; background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('/assets/img/hero-bg.png') no-repeat center center/cover;">
    <div class="video-overlay"></div>
    <div class="hero-content">
        <div class="brackets reveal active">
            <h1 style="font-size: clamp(1.5rem, 5vw, 4rem);">Professional <br> <span>Photography</span></h1>
        </div>
        <p class="hero-tagline reveal active" style="transition-delay: 0.2s;">Legendary Storytelling Through High-End Event Photography.</p>
    </div>
</header>

<section class="section-padding container">
    <div class="section-title">
        <h2>Capturing the Essence</h2>
        <div class="line"></div>
    </div>
    
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;">
        <div class="reveal-left active">
            <h3 style="margin-bottom: 1.5rem; font-family: var(--font-heading); text-transform: uppercase; color: var(--primary-color);">Visual Excellence</h3>
            <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">Ahhuh Productions delivers premium photography services for those who demand more than just standard snapshots. We specialize in high-concept event coverage that captures the raw energy and refined details of your celebration.</p>
            <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">Serving top-tier venues across Houston, Katy, and beyond, our photographers combine technical mastery with an artistic eye to ensure your memories are preserved with breathtaking clarity.</p>
            <a href="#booking" class="btn btn-primary">Secure Your Date</a>
        </div>
        <div class="reveal active">
            <img src="/assets/img/photobooth_luxury_event_1775694239611.png" alt="Professional Event Photography" style="width: 100%; border-radius: 8px; box-shadow: 0 20px 50px rgba(0,0,0,0.5);">
        </div>
    </div>
</section>

<!-- Services Grid -->
<section style="background: var(--surface-color); padding: 80px 0;">
    <div class="container">
        <div class="section-title">
            <h2>Photography Capabilities</h2>
        </div>
        <div class="services-grid">
            <div class="service-card">
                <i class="fas fa-camera-retro"></i>
                <h3>Event Coverage</h3>
                <p>Comprehensive, candid, and posed coverage for galas, anniversaries, and high-end celebrations.</p>
            </div>
            <div class="service-card">
                <i class="fas fa-heart"></i>
                <h3>Wedding Stories</h3>
                <p>Narrative-driven wedding photography that focuses on the emotional beats of your unique day.</p>
            </div>
            <div class="service-card">
                <i class="fas fa-users"></i>
                <h3>Corporate Brand</h3>
                <p>Professional headshots and activation coverage that reflects your brand's authority.</p>
            </div>
        </div>
    </div>
</section>

<!-- Booking Section -->
<section id="booking" class="section-padding container">
    <div class="booking-section">
        <div class="section-title">
            <h2>Book Your Photographer</h2>
            <p style="color: var(--text-secondary); margin-top: 10px;">The search ends here. Secure Ahhuh Productions for your next event.</p>
        </div>

        <form method="POST" action="/api/check-availability.php" class="booking-form">
            <input type="hidden" name="page_source" value="photography">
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
                <label for="service">Interested In</label>
                <select id="service" name="service">
                    <option value="photography" selected>Photography Only</option>
                    <option value="combo">Full Event Package (Photo + Video)</option>
                </select>
            </div>
            <div class="form-group form-full">
                <label for="message">Event Details</label>
                <textarea id="message" name="message" rows="4" placeholder="Tell us about your visual goals..."></textarea>
            </div>
            <div class="form-full" style="text-align: center; margin-top: 1rem;">
                <button type="submit" class="btn btn-primary" style="width: 100%; max-width: 400px;">Check Availability</button>
            </div>
        </form>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
