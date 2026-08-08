<?php 
include 'db_connect.php';
include 'header.php'; 

// Fetch settings
$settings = [];
$res = $conn->query("SELECT * FROM site_settings");
while($row = $res->fetch_assoc()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
?>

<?php 
  // Map settings for the Online Application page
  $hero_bg_key = 'app_hero_bg'; 
  $hero_badge  = $settings['app_hero_badge'] ?? 'ONLINE APPLICATION';
  $hero_h1     = $settings['app_hero_h1'] ?? 'Join Our Community';
  $hero_p      = $settings['app_hero_p'] ?? 'Your future at Maxwell starts here...';

  include 'hero_section.php'; 
?>

<section class="application-redirect-section">
    <div class="redirect-container">
        <div class="redirect-header">
            <span class="small-caps-subtitle"><?php echo htmlspecialchars($settings['app_portal_small'] ?? 'START YOUR JOURNEY'); ?></span>
            <h2><?php echo htmlspecialchars($settings['app_portal_h2'] ?? 'Online Application Portal'); ?></h2>
            <div class="title-accent-line"></div>
        </div>

        <div class="application-card">
            <div class="card-icon">
                <i class="fas fa-external-link-alt"></i>
            </div>
            <div class="card-content">
                <p><?php echo htmlspecialchars($settings['app_card_p'] ?? 'To ensure a secure and streamlined process...'); ?></p>
                <a href="<?php echo htmlspecialchars($settings['app_portal_url'] ?? '#'); ?>" class="portal-button" target="_blank">
                    Click here to apply <i class="fas fa-chevron-right"></i>
                </a>
            </div>
        </div>
        
        <p class="support-text">
            <?php echo htmlspecialchars($settings['app_support_text'] ?? 'Having trouble?'); ?> 
            <a href="<?php echo htmlspecialchars($settings['app_contact_link'] ?? '#'); ?>">
                <?php echo htmlspecialchars($settings['app_contact_label'] ?? 'Contact our Admissions Office'); ?>
            </a>
        </p>
    </div>
</section>

<?php include 'footer.php'; ?>