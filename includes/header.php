<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . " | Ahhuh Productions" : "Ahhuh Productions | Premium Photo Booths & Event Services"; ?></title>
    <meta name="description" content="<?php echo isset($page_description) ? $page_description : "Ahhuh Productions provides premium photo booths, DJ services, photography, and videography to make your events legendary. Check availability now!"; ?>">
    
    <!-- Paths are relative to root -->
    <link rel="stylesheet" href="/assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <!-- Vertical Social Bar -->
    <div class="vertical-social-bar" style="position: fixed; left: 20px; top: 50%; transform: translateY(-50%); z-index: 1001; display: flex; flex-direction: column; gap: 20px; color: var(--text-secondary); font-size: 0.8rem; letter-spacing: 2px;">
        <span style="writing-mode: vertical-rl; text-transform: uppercase;">Follow Us —</span>
        <a href="#" style="color: inherit; text-decoration: none;"><i class="fab fa-instagram"></i></a>
        <a href="#" style="color: inherit; text-decoration: none;"><i class="fab fa-facebook"></i></a>
        <a href="#" style="color: inherit; text-decoration: none;"><i class="fab fa-youtube"></i></a>
    </div>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="/" class="logo-container">
                <img src="/assets/img/logo1.jpg" alt="Ahhuh Productions Logo">
            </a>
            <div class="nav-links" id="nav-links">
                <a href="/services/photography.php">Photography</a>
                <a href="/services/videography.php">Videography</a>
                <a href="/services/dj.php">DJ</a>
                <a href="/services/photo-booths.php">Photo Booths</a>
                <a href="/#booking">Book Now</a>
            </div>
            <div class="menu-btn" id="menu-btn">
                <div class="menu-btn__burger"></div>
            </div>
        </div>
    </nav>
