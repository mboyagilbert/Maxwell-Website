<?php
// Look for the specific hero background key in the settings array
// Falls back to a default image if the database entry is missing
$hero_bg = $settings[$hero_bg_key] ?? 'images/admissions.jpg';
?>

<section class="admissions-hero" style="background-image: linear-gradient(rgba(0,0,0,0.1), rgba(0,0,0,0.1)), url('<?php echo htmlspecialchars($hero_bg); ?>'); background-size: cover; background-position: center;">
    <div class="hero-overlay">
        <div class="admissions-container">
            <div class="est-badge">
                <i class="fas fa-clipboard-list"></i> <?php echo htmlspecialchars($hero_badge); ?>
            </div>
            <h1><?php echo htmlspecialchars($hero_h1); ?></h1>
            <p><?php echo htmlspecialchars($hero_p); ?></p>
            
            <?php echo $hero_extra ?? ''; ?>
            
        </div>
    </div>
    <div class="hero-curve-wrapper">
        <div class="solid-accent-line"></div>
        <div class="curve-container">
            <svg viewBox="0 0 1440 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0,0 Q720,100 1440,0 L1440,120 L0,120 Z" fill="white"></path>
            </svg>
        </div>
    </div>
</section>