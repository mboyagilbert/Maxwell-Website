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
  // Map settings for the International Students page
  $hero_bg_key = 'int_hero_bg'; 
  $hero_badge  = $settings['int_hero_badge'] ?? 'WELCOMING THE WORLD';
  $hero_h1     = $settings['int_hero_h1'] ?? 'Your Global Campus';
  $hero_p      = nl2br(htmlspecialchars($settings['int_hero_p'] ?? 'Join a diverse and vibrant community of scholars from across the globe. We provide a supportive home-away-from-home environment where international students thrive academically, socially, and spiritually.'));

  include 'hero_section.php'; 
?>

<section class="international-info-section">
    <div class="requirements-container">
        
        <div class="section-title-area centered">
            <span class="small-caps-subtitle"><?php echo htmlspecialchars($settings['int_legacy_sub'] ?? 'A GLOBAL LEGACY SINCE 1947'); ?></span>
            <h2><?php echo htmlspecialchars($settings['int_legacy_h2'] ?? 'International Excellence'); ?></h2>
            <div class="title-accent-line centered"></div>
            <p class="curriculum-intro"><?php echo nl2br(htmlspecialchars($settings['int_legacy_p'] ?? 'Maxwell Adventist Academy has been a home for students from across the globe for over 75 years. We look forward to having you contribute to our rich, international culture.')); ?></p>
        </div>

        <div class="immigration-alert-box">
            <div class="alert-header">
                <i class="fas fa-passport"></i>
                <h3><?php echo htmlspecialchars($settings['int_immig_title'] ?? 'Kenyan Immigration Requirements'); ?></h3>
            </div>
            <div class="alert-content">
                <p><?php echo nl2br(htmlspecialchars($settings['int_immig_desc'] ?? 'The Kenyan government requires that all international students obtain a Pupil Pass for their entire period of study. It is an offense to attend school without one.')); ?></p>
                <div class="action-notice">
                    <p><?php echo nl2br(htmlspecialchars($settings['int_immig_notice'] ?? 'Maxwell applies for the pass on your behalf. To avoid jeopardizing admission, you must send all documents prior to arrival. Ensure your entry visa/stamp is validated for three months at the airport to allow for processing time.')); ?></p>
                </div>
            </div>
        </div>

        <div class="international-grid">
            <div class="info-card">
                <h4><i class="fas fa-plane-arrival"></i> Visa Guidance</h4>
                <p>
                    <?php 
                    $visa_text = htmlspecialchars($settings['int_visa_text'] ?? 'Most countries can obtain a visa on arrival at Jomo Kenyatta International Airport, but some require pre-application at evisa.go.ke.');
                    // Re-injecting the link functionality
                    echo str_replace('evisa.go.ke', '<a href="https://evisa.go.ke" target="_blank">evisa.go.ke</a>', nl2br($visa_text)); 
                    ?>
                </p>
                <div class="contact-box">
                    <span>Questions? Email our team:</span>
                    <a href="mailto:<?php echo htmlspecialchars($settings['int_contact_email'] ?? 'immigration@maxwellsda.org'); ?>">
                        <?php echo htmlspecialchars($settings['int_contact_email'] ?? 'immigration@maxwellsda.org'); ?>
                    </a>
                </div>
            </div>

            <div class="checklist-card">
                <h4><i class="fas fa-file-import"></i> Documents Required</h4>
                <p class="checklist-intro">Send these clear, legible scans to the school before you arrive:</p>
                <ul class="doc-list">
                    <?php 
                    $docs = explode("\n", $settings['int_doc_list'] ?? "");
                    foreach($docs as $doc) {
                        if(trim($doc) != "") {
                            echo '<li><i class="fas fa-check"></i> ' . htmlspecialchars(trim($doc)) . '</li>';
                        }
                    }
                    ?>
                </ul>
            
            </div>
        </div>

    </div>
</section>

<?php include 'footer.php'; ?>