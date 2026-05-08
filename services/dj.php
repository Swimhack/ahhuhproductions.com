<?php 
$page_title = "Elite DJ Entertainment & Event Production | Ahhuh Productions";
$page_description = "High-octane DJ entertainment and event production. Specializing in weddings, corporate galas, and private celebrations across the region.";
include '../includes/header.php'; 
?>

<!-- Hero Section -->
<header style="padding-top: 120px; height: 60vh; min-height: 400px; display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden; background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('/assets/img/dj-booth.png') no-repeat center center/cover;">
    <div class="video-overlay"></div>
    <div class="hero-content">
        <div class="brackets reveal active">
            <h1 style="font-size: clamp(1.5rem, 5vw, 4rem);">Professional <br> <span>DJ Entertainment</span></h1>
        </div>
        <p class="hero-tagline reveal active" style="transition-delay: 0.2s;">Premiere Entertainment for Weddings, Corporate, and Major Private Events.</p>
    </div>
</header>

<section class="section-padding container">
    <div class="section-title">
        <h2>Unrivaled Energy</h2>
        <div class="line"></div>
    </div>
    
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;">
        <div class="reveal-left active">
            <h3 style="margin-bottom: 1.5rem; font-family: var(--font-heading); text-transform: uppercase; color: var(--primary-color);">Sound & Atmosphere</h3>
            <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">Ahhuh Productions isn't just another DJ service. We provide production-level soundscapes and high-octane energy for events that demand excellence.</p>
            <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">Our DJs are masters of reading the room, mixing seamless transitions with state-of-the-art sound and lighting. Whether it's a high-profile corporate gala or an intimate luxury wedding, we bring the atmosphere that keeps the dance floor packed.</p>
            <a href="#booking" class="btn btn-primary">Secure Your Date</a>
        </div>
        <div class="reveal active">
            <img src="/assets/img/hero-bg.png" alt="Professional DJ Services" style="width: 100%; border-radius: 8px; box-shadow: 0 20px 50px rgba(0,0,0,0.5);">
        </div>
    </div>
</section>

<!-- Services Grid -->
<section style="background: var(--surface-color); padding: 80px 0;">
    <div class="container">
        <div class="section-title">
            <h2>Elite Entertainment Services</h2>
        </div>
        <div class="services-grid">
            <div class="service-card">
                <i class="fas fa-heart"></i>
                <h3>Wedding Galas</h3>
                <p>Sophisticated sound and MC services tailored to your unique love story and celebration style.</p>
            </div>
            <div class="service-card">
                <i class="fas fa-building"></i>
                <h3>Corporate Impact</h3>
                <p>Professional entertainment that reflects your brand's authority at high-profile corporate functions.</p>
            </div>
            <div class="service-card">
                <i class="fas fa-star"></i>
                <h3>Exclusive Parties</h3>
                <p>From milestone birthdays to VIP neighborhood events, we bring the premium production beats.</p>
            </div>
        </div>
    </div>
</section>

<!-- Booking Section -->
<section id="booking" class="section-padding container">
    <div class="booking-section">
        <div class="section-title">
            <h2>Book Your DJ</h2>
            <p style="color: var(--text-secondary); margin-top: 10px;">Don't settle for average. Secure Ahhuh Productions for your celebration.</p>
        </div>

        <form method="POST" action="/api/check-availability.php" class="booking-form">
            <input type="hidden" name="page_source" value="dj">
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
                <label for="type">Event Type</label>
                <select id="type" name="type">
                    <option value="wedding">Wedding</option>
                    <option value="corporate">Corporate Activation</option>
                    <option value="party">Birthday / Private Party</option>
                </select>
            </div>
            <div class="form-group">
                <label for="service">Interests</label>
                <select id="service" name="service">
                    <option value="dj" selected>DJ Services Only</option>
                    <option value="combo">DJ + Photo Booth Combo</option>
                </select>
            </div>
            <div class="form-group form-full">
                <label for="message">Event Location & Details</label>
                <textarea id="message" name="message" rows="4" placeholder="Tell us about your event..."></textarea>
            </div>
            <div class="form-full" style="text-align: center; margin-top: 1rem;">
                <button type="submit" class="btn btn-primary" style="width: 100%; max-width: 400px;">Check My Date</button>
            </div>
        </form>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
