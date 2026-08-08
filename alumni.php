<?php 
include 'db_connect.php';
include 'header.php'; 

// Fetch Site Settings
$settings = [];
$res = $conn->query("SELECT * FROM site_settings");
while($row = $res->fetch_assoc()) { 
    $settings[$row['setting_key']] = $row['setting_value']; 
}

// Fetch Alumni List from Database
$alumni_res = $conn->query("SELECT * FROM alumni ORDER BY id DESC");
?>

<?php 
  // Map settings for the Alumni page
  $hero_bg_key = 'alumni_hero_bg'; 
  $hero_badge  = $settings['alumni_hero_badge'] ?? 'THE MAXWELL LEGACY';
  $hero_h1     = $settings['alumni_hero_h1'] ?? 'Always Part of Maxwell';
  $hero_p      = $settings['alumni_hero_p'] ?? "Our story doesn't end at graduation. For over 75 years, Maxwell Academy has sent leaders into every corner of the globe. As an alum, you are a vital part of a diverse global community that continues to serve God and humanity with the integrity instilled within these walls.";

  include 'hero_section.php'; 
?>

<section class="alumni-body">
    <div class="maa-container text-center mb-50 tight-header" style="padding-top: 80px;">
        <span class="orange-label"><?php echo $settings['alumni_legacy_label'] ?? 'Maxwell Community'; ?></span>
        <h2 class="navy-title"><?php echo $settings['alumni_legacy_h2'] ?? 'A Legacy of Excellence'; ?></h2>
        <p class="body-grey" style="max-width: 700px; margin: 0 auto;">
            <?php echo $settings['alumni_legacy_p'] ?? 'Our alumni are the heartbeat of Maxwell Academy. Discover the impact our graduates are making around the globe.'; ?>
        </p>
    </div>

    <div class="alumni-stats-bar">
        <div class="maa-container">
            <div class="stats-grid">
                <div class="stat-item">
                    <span class="stat-number"><?php echo $settings['alumni_stat_years'] ?? '75+'; ?></span>
                    <p class="stat-label">Years of Excellence</p>
                </div>
                <div class="stat-item">
                    <span class="stat-number"><?php echo $settings['alumni_stat_countries'] ?? '40+'; ?></span>
                    <p class="stat-label">Countries Represented</p>
                </div>
                <div class="stat-item">
                    <span class="stat-number"><?php echo $settings['alumni_stat_total'] ?? '2,500+'; ?></span>
                    <p class="stat-label">Global Alumni</p>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="maa-container py-100 mb-50 tight-header">
    <div class="alumni-intro-grid">
        <div class="alumni-text">
            <span class="orange-label">Our Journey Together</span>
            <h2 class="navy-title"><?php echo $settings['alumni_journey_h2'] ?? 'A Legacy Written in Lives'; ?></h2>
            <p class="body-grey">
                <?php echo $settings['alumni_journey_p'] ?? 'From the first graduating class to our most recent alumni, the Maxwell spirit remains unchanged. Our graduates are more than just former students; they are ambassadors of our mission, carrying the values of Scholarship, Leadership, and Integrity into diverse fields.'; ?>
            </p>
            <a href="#" class="cta-button-orange">Join the Alumni Network</a>
        </div>
        <div class="alumni-image-feature">
            <?php 
                $journeyImg = !empty($settings['alumni_journey_img']) ? 'images/'.$settings['alumni_journey_img'] : 'images/maxwell-wallpaper.jpeg';
            ?>
            <img src="<?php echo $journeyImg; ?>" alt="Maxwell Legacy" class="feature-img">
            <div class="experience-badge">Since 1947</div>
        </div>
    </div>
</div>

<div class="text-center mb-50 tight-header">
    <div class="maa-container">
        <div class="text-center mb-50">
            <span class="orange-label"><?php echo $settings['alumni_spotlight_label'] ?? 'Alumni Spotlight'; ?></span>
            <h2 class="navy-title"><?php echo $settings['alumni_spotlight_h2'] ?? 'Global Leaders in Action'; ?></h2>
        </div>
        
        <div class="staff-grid"> 
            <?php while($alum = $alumni_res->fetch_assoc()): ?>
                <div class="staff-card-v2" onclick="openStaffModal('<?php echo addslashes($alum['name']); ?>', 'Class of <?php echo addslashes($alum['graduation_year']); ?>', '<?php echo addslashes($alum['testimonial']); ?>', '<?php echo addslashes($alum['current_profession']); ?>', 'The Alumni Story')">
                    <div class="staff-card-inner">
                        <img src="images/<?php echo $alum['img']; ?>" alt="<?php echo htmlspecialchars($alum['name']); ?>" class="staff-photo">
                        <div class="staff-info-overlay">
                            <div class="overlay-content">
                                <h3 class="staff-name"><?php echo $alum['name']; ?></h3>
                                <p class="staff-role"><?php echo $alum['current_profession']; ?></p>
                                <div class="view-btn-container">
                                    <span class="view-btn">Read Story <i class="fas fa-chevron-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div> 
    </div>
</div>

<div id="staffModal" class="modal-overlay">
    <div class="modal-content">
        <span class="close-modal" onclick="closeStaffModal()">&times;</span>
        <h2 id="modalName" class="navy-title" style="font-size: 2rem;"></h2>
        <p id="modalTitle" class="orange-label"></p>
        <hr class="modal-divider">
        <h4 id="skillsHeading" class="navy-text">Current Profession</h4>
        <p id="modalSkills" class="body-grey"></p>
        <h4 id="modalHeading" class="navy-text" style="margin-top: 20px;">The Alumni Story</h4>
        <p id="modalQuals" class="body-grey"></p>
    </div>
</div>

<section class="alumni-chapters py-100" style="background-color: #f4f4f4;">
    <div class="maa-container">
        <div class="text-center mb-50 tight-header">
            <span class="orange-label"><?php echo $settings['alumni_reach_label'] ?? 'Global Reach'; ?></span>
            <h2 class="navy-title"><?php echo $settings['alumni_reach_h2'] ?? 'Find a Chapter Near You'; ?></h2>
        </div>
        <div class="chapters-grid">
            <div class="chapter-card">
                <i class="fas fa-map-marker-alt"></i>
                <h3>North America</h3>
                <p class="body-grey"><?php echo $settings['chapter_na_p'] ?? 'Connecting Maxwellites across the US and Canada.'; ?></p>
            </div>
            <div class="chapter-card">
                <i class="fas fa-map-marker-alt"></i>
                <h3>Europe</h3>
                <p class="body-grey"><?php echo $settings['chapter_eu_p'] ?? 'A growing community in the UK and European Union.'; ?></p>
            </div>
            <div class="chapter-card">
                <i class="fas fa-map-marker-alt"></i>
                <h3>Africa</h3>
                <p class="body-grey"><?php echo $settings['chapter_af_p'] ?? 'Our largest home-based network in Nairobi & beyond.'; ?></p>
            </div>
            <div class="chapter-card">
                <i class="fas fa-map-marker-alt"></i>
                <h3>Asia-Pacific</h3>
                <p class="body-grey"><?php echo $settings['chapter_ap_p'] ?? 'Spreading the Maxwell spirit across the East.'; ?></p>
            </div>
        </div>
        
        <div class="alumni-notice-wrapper" style="padding: 60px 0; margin-top: 20px;">
            <div class="application-notice-box">
                <div class="notice-content">
                    <i class="fas fa-user-graduate"></i> 
                    <div class="notice-text">
                        <h4><?php echo $settings['alumni_notice_h4'] ?? 'Join the Alumni Network'; ?></h4>
                        
                        <p>
                            <?php 
                            // Dynamically pull the Description
                            echo $settings['alumni_notice_text'] ?? 'Are you a Maxwell Academy graduate? We want to stay connected! Please register in our official alumni database to receive updates on events and networking opportunities.'; 
                            ?>
                        </p>
                        
                        <a href="<?php echo $settings['alumni_reg_link'] ?? '#'; ?>" target="_blank" class="apply-now-link">
                            Click here to register <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<script>
function openStaffModal(name, title, quals, skills, heading) {
    document.getElementById('modalName').innerText = name;
    document.getElementById('modalTitle').innerText = title;
    document.getElementById('modalQuals').innerText = quals;
    document.getElementById('modalSkills').innerText = skills || "N/A";
    document.getElementById('modalHeading').innerText = heading;
    
    // Show/Hide Profession section
    if(!skills) {
        document.getElementById('skillsHeading').style.display = 'none';
        document.getElementById('modalSkills').style.display = 'none';
    } else {
        document.getElementById('skillsHeading').style.display = 'block';
        document.getElementById('modalSkills').style.display = 'block';
    }

    document.getElementById('staffModal').style.display = 'flex';
}

function closeStaffModal() {
    document.getElementById('staffModal').style.display = 'none';
}

// Close modal when clicking outside the content
window.onclick = function(event) {
    var modal = document.getElementById('staffModal');
    if (event.target == modal) {
        modal.style.display = "none";
    }
}
</script>

<?php include 'footer.php'; ?>