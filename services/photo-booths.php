<?php 
$page_title = "Premium Photo Booth Rentals | Ahhuh Productions";
$page_description = "High-end photo booth rentals for weddings, corporate activations, and parties. Featuring DSLR quality, 360 booths, and instant social sharing.";
include '../includes/header.php'; 
?>

<!-- Hero Section -->
<header style="padding-top: 120px; height: 60vh; min-height: 400px; display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden; background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('/assets/img/360-booth.png') no-repeat center center/cover;">
    <div class="video-overlay"></div>
    <div class="hero-content">
        <div class="brackets reveal active">
            <h1 style="font-size: clamp(1.5rem, 5vw, 4rem);">Professional <br> <span>Photo Booths</span></h1>
        </div>
        <p class="hero-tagline reveal active" style="transition-delay: 0.2s;">DSLR Quality, Custom Overlays, and Instant Social Sharing.</p>
    </div>
</header>

<section class="section-padding container">
    <div class="section-title">
        <h2>Capture the Fun</h2>
        <div class="line"></div>
    </div>
    
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;">
        <div class="reveal-left active">
            <h3 style="margin-bottom: 1.5rem; font-family: var(--font-heading); text-transform: uppercase; color: var(--primary-color);">Elite Booth Experiences</h3>
            <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">Ahhuh Productions provides premium photo booths that become the center of any party. We go beyond basic snapshots, offering studio-quality lighting, professional DSLR cameras, and instant sharing capabilities.</p>
            <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">We offer the latest in event capture technology, including the **360 Rotating Video Booth**, DSLR Glam Booths, and traditional enclosures optimized for high-traffic environments and legendary memories.</p>
            <a href="#booking" class="btn btn-primary">Check Availability</a>
        </div>
        <div class="reveal active">
            <img src="/assets/img/photobooth_luxury_event_1775694239611.png" alt="Premium Photo Booths" style="width: 100%; border-radius: 8px; box-shadow: 0 20px 50px rgba(0,0,0,0.5);">
        </div>
    </div>
</section>

<section style="background: var(--surface-color); padding: 80px 0;">
    <div class="container">
        <div class="section-title">
            <h2>Our Feature Booths</h2>
        </div>
        <div class="services-grid">
            <div class="service-card">
                <i class="fas fa-sync"></i>
                <h3>360 Video Booth</h3>
                <p>High-energy 360-degree slow motion video capture, perfect for galas, proms, and brand activations.</p>
            </div>
            <div class="service-card">
                <i class="fas fa-camera"></i>
                <h3>DSLR Glam Booth</h3>
                <p>Studio-quality "Glam" filter and lighting that makes every guest look like a celebrity.</p>
            </div>
            <div class="service-card">
                <i class="fas fa-share-alt"></i>
                <h3>Instant Sharing</h3>
                <p>Guests receive their high-resolution photos and videos via SMS or Email instantly to share.</p>
            </div>
        </div>
    </div>
</section>

<!-- Booking Section -->
<section id="booking" class="section-padding container">
    <div class="booking-section">
        <div class="section-title">
            <h2>Select Your Experience</h2>
            <p style="color: var(--text-secondary); margin-top: 10px;">Select your date and booth type to secure your booking.</p>
        </div>

        <form method="POST" action="/api/check-availability.php" class="booking-form">
            <input type="hidden" name="page_source" value="photo-booths">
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
                <label for="service">Booth Type</label>
                <select id="service" name="service">
                    <option value="360booth">360 Video Booth</option>
                    <option value="glamboth">DSLR Glam Booth</option>
                    <option value="digitalbooth">Digital Social Booth</option>
                    <option value="combo">The Ultimate Production Combo</option>
                </select>
            </div>
            <div class="form-group form-full">
                <label for="message">Event Location & Neighborhood</label>
                <textarea id="message" name="message" rows="4" placeholder="Tell us about the venue..."></textarea>
            </div>
            <div class="form-full" style="text-align: center; margin-top: 1rem;">
                <button type="submit" class="btn btn-primary" style="width: 100%; max-width: 400px;">Check Availability</button>
            </div>
        </form>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
