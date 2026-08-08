<?php 
// Set the current page name so the header logic knows where it is
$current_page = '404.php'; 
include 'header.php'; 
?>

<?php 
  // Map settings for the 404 page
  $hero_bg_key = 'error_hero_bg'; 
  $hero_badge  = 'ERROR 404';
  $hero_h1     = 'Page Not Found';
  $hero_p      = 'The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.';
  
  // This defines the button to be displayed inside the hero
  $hero_extra = '<div style="margin-top: 30px;">
                    <a href="index.php" class="cta-button" style="background: #f39c12; color: white; padding: 12px 25px; border-radius: 5px; text-decoration: none; font-weight: bold;">
                        Return Home
                    </a>
                 </div>';

  include 'hero_section.php'; 
?>

<section class="error-details" style="padding: 80px 0; text-align: center;">
    <div class="maa-container">
        <h2 class="navy-title">Still lost?</h2>
        <p>You can try searching our <a href="aboutus.php">About Us</a> page or <a href="contact.php">Contacting Us</a> if you believe this is a technical error.</p>
    </div>
</section>

<?php include 'footer.php'; ?>