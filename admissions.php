<?php 
include 'db_connect.php';
include 'header.php'; 

// Fetch Site Settings
$settings = [];
$res = $conn->query("SELECT * FROM site_settings");
while($row = $res->fetch_assoc()) { 
    $settings[$row['setting_key']] = $row['setting_value']; 
}
?>

<?php 
  // Map settings for the Admissions page
  $hero_bg_key = 'adm_hero_bg'; 
  $hero_badge  = $settings['adm_hero_badge'] ?? 'ENROLLMENT';
  $hero_h1     = $settings['adm_hero_h1'] ?? 'How to Join Maxwell';
  $hero_p      = $settings['adm_hero_p'] ?? 'Your journey toward academic excellence and spiritual growth begins here. Check Out our Admission Process';

  include 'hero_section.php'; 
?>

<section class="next-content-section">
    <div class="admissions-container-body">
        
        <div class="section-title-area">
            <span class="subtitle"><?php echo $settings['adm_sec_small'] ?? 'STEPS TO JOINING MAA'; ?></span>
            <h2><?php echo $settings['adm_sec_main'] ?? 'Admission Process'; ?></h2>
            <div class="title-underline"></div>
        </div>

        <div class="policy-grid">
            <div class="policy-card main-policy">
                <h3><?php echo $settings['adm_policy_h3'] ?? 'Our Three-Level Acceptance Policy'; ?></h3>
                <p><?php echo $settings['adm_policy_p'] ?? 'Maxwell Adventist Academy maintains a structured priority system to ensure we serve our global and local constituency effectively.'; ?></p>
            </div>

            <div class="policy-levels">
                <div class="level-item">
                    <div class="level-num">01</div>
                    <div class="level-text">
                        <strong><?php echo $settings['adm_lvl1_h'] ?? 'Church Workers'; ?></strong>
                        <p><?php echo $settings['adm_lvl1_p'] ?? 'High school-age children of inter-division workers from the East-Central Africa Division, SDA organizations, or workers from outside this area.'; ?></p>
                    </div>
                </div>

                <div class="level-item">
                    <div class="level-num">02</div>
                    <div class="level-text">
                        <strong><?php echo $settings['adm_lvl2_h'] ?? 'Constituent Families'; ?></strong>
                        <p><?php echo $settings['adm_lvl2_p'] ?? 'Seventh-day Adventists in our service area not directly employed by the Church. Status verification via local conference/union is required.'; ?></p>
                    </div>
                </div>

                <div class="level-item">
                    <div class="level-num">03</div>
                    <div class="level-text">
                        <strong><?php echo $settings['adm_lvl3_h'] ?? 'Community Students'; ?></strong>
                        <p><?php echo $settings['adm_lvl3_p'] ?? 'Non-constituent and Non-SDA students may be considered on a yearly basis as space allows.'; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="application-notice-box">
            <div class="notice-content">
                <i class="fas fa-calendar-alt"></i>
                <div class="notice-text">
                    <h4>Ready to Apply?</h4>
                    <p><?php echo $settings['adm_notice_text'] ?? 'Applications for the <strong>2025-2026</strong> school year open on <strong>March 1, 2025</strong>. All applications must be done via our website. One must receive an acceptance notice before arriving on campus.'; ?></p>
                    
                    <a href="<?php echo $settings['adm_apply_link'] ?? 'onlineapplication.php'; ?>" class="apply-now-link">
                        Click here to apply <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>