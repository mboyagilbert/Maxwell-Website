<?php 
include 'header.php'; 
include 'db_connect.php';

// Fetch Settings
$settings = [];
$res = $conn->query("SELECT * FROM site_settings");
if($res) {
    while($row = $res->fetch_assoc()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
}
?>

<?php 
  // Map settings for the NHS page
  $hero_bg_key = 'nhs_hero_bg'; 
  $hero_badge  = $settings['nhs_badge'] ?? 'NHS MAXWELL CHAPTER';
  $hero_h1     = $settings['nhs_hero_title'] ?? 'Honoring Excellence';
  $hero_p      = $settings['nhs_hero_desc'] ?? 'Celebrating students who demonstrate outstanding scholarship, leadership, service, and character.';

  include 'hero_section.php'; 
?>

<section class="nhs-content-section">
    <div class="requirements-container">
        
        <div class="section-title-area centered">
            <span class="small-caps-subtitle"><?php echo htmlspecialchars($settings['nhs_intro_small'] ?? 'AFFILIATED CHAPTER'); ?></span>
            <h2><?php echo htmlspecialchars($settings['nhs_intro_main'] ?? 'Distinction & Purpose'); ?></h2>
            <div class="title-accent-line centered"></div>
            <p class="curriculum-intro"><?php echo htmlspecialchars($settings['nhs_intro_text'] ?? 'The Maxwell Chapter of the National Honor Society (NHS) is a duly chartered and affiliated chapter...'); ?></p>
        </div>

        <div class="nhs-pillars-grid">
            <div class="pillar-card">
                <i class="fas fa-graduation-cap"></i>
                <h4>Scholarship</h4>
                <p><?php echo htmlspecialchars($settings['nhs_p1_desc'] ?? 'Creating an enthusiasm for academic excellence.'); ?></p>
            </div>
            <div class="pillar-card">
                <i class="fas fa-hands-helping"></i>
                <h4>Service</h4>
                <p><?php echo htmlspecialchars($settings['nhs_p2_desc'] ?? 'Stimulating a desire to render selfless service.'); ?></p>
            </div>
            <div class="pillar-card">
                <i class="fas fa-users"></i>
                <h4>Leadership</h4>
                <p><?php echo htmlspecialchars($settings['nhs_p3_desc'] ?? 'Promoting worthy leadership qualities.'); ?></p>
            </div>
            <div class="pillar-card">
                <i class="fas fa-gem"></i>
                <h4>Character</h4>
                <p><?php echo htmlspecialchars($settings['nhs_p4_desc'] ?? 'Encouraging high moral integrity.'); ?></p>
            </div>
        </div>

        <div class="nhs-eligibility-row">
            <div class="eligibility-card">
                <h3>Membership Selection</h3>
                <p><?php echo htmlspecialchars($settings['nhs_member_desc'] ?? 'Students are evaluated by a faculty council...'); ?></p>
                <ul class="check-list">
                    <li><i class="fas fa-check-circle"></i> Grade Level: <strong><?php echo htmlspecialchars($settings['nhs_req_grade'] ?? 'Sophomore, Junior, or Senior'); ?></strong></li>
                    <li><i class="fas fa-check-circle"></i> Residency: Minimum of <strong><?php echo htmlspecialchars($settings['nhs_req_res'] ?? 'one semester'); ?></strong> at M.A.A.</li>
                    <li><i class="fas fa-check-circle"></i> Academic: Cumulative GPA of <strong><?php echo htmlspecialchars($settings['nhs_req_gpa'] ?? '3.25 or above'); ?></strong> (4.00 scale)</li>
                </ul>
            </div>

            <div class="value-highlight-box">
                <div class="value-icon"><i class="fas fa-university"></i></div>
                <h4><?php echo htmlspecialchars($settings['nhs_adv_title'] ?? 'The NHS Advantage'); ?></h4>
                <p><?php echo htmlspecialchars($settings['nhs_adv_desc'] ?? 'Being a member plays a significant role in applications...'); ?></p>
                <div class="gold-seal"><?php echo htmlspecialchars($settings['nhs_seal'] ?? 'OFFICIAL CHAPTER'); ?></div>
            </div>
        </div>

    </div>
</section>

<?php include 'footer.php'; ?>