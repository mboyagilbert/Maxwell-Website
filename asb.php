<?php 
include 'header.php'; 
include 'db_connect.php';

// Fetch General Settings
$asb_settings = $conn->query("SELECT * FROM asb_settings WHERE id = 1")->fetch_assoc();

// Fetch All Members
$members_query = $conn->query("SELECT * FROM asb_members ORDER BY id ASC");

// NEW: Fetch All Sponsors from the new table
$sponsors_query = $conn->query("SELECT * FROM asb_sponsors ORDER BY id ASC");
?>

<style>
    /* Modal Styles */
    .modal-overlay {
        display: none;
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0,0,0,0.7);
        z-index: 1000;
        justify-content: center;
        align-items: center;
    }
    .modal-content {
        background: white;
        padding: 40px;
        border-radius: 15px;
        max-width: 600px;
        width: 90%;
        position: relative;
        animation: modalFadeIn 0.3s ease;
    }
    @keyframes modalFadeIn {
        from { transform: translateY(-20px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
    .close-modal {
        position: absolute;
        top: 20px; right: 20px;
        font-size: 2rem;
        cursor: pointer;
        color: #666;
    }
    .modal-divider { border: 0; border-top: 1px solid #eee; margin: 20px 0; }
    .navy-text { color: #002d5b; font-weight: 700; margin-bottom: 10px; }

    /* New CSS for dynamic grid columns (Sponsors and Staff) */
    .staff-grid, .sponsors-grid {
        display: grid;
        gap: 30px;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    }
</style>

<?php 
  // Map settings for the ASB page
  $hero_bg_key = 'asb_hero_bg'; 
  $hero_badge  = $asb_settings['hero_badge'] ?? 'STUDENT LEADERSHIP (ASB)';
  $hero_h1     = $asb_settings['hero_title'] ?? 'The Voice of the Students';
  $hero_p      = $asb_settings['hero_description'] ?? 'Leadership is at the heart of the Maxwell experience.';

  include 'hero_section.php'; 
?>

<section class="asb-intro" style="padding-top: 100px; padding-bottom: 20px;">
    <div class="maa-container">
        <div class="tight-header text-center" style="margin-bottom: 100px;">
            <span class="orange-label"><?= htmlspecialchars($asb_settings['intro_label'] ?? 'Student Governance') ?></span>
            <h2 class="navy-title"><?= htmlspecialchars($asb_settings['intro_title'] ?? 'The Student Council') ?></h2>
            <p class="body-grey" style="max-width: 750px; margin: 20px auto 0;">
                <?= htmlspecialchars($asb_settings['intro_description'] ?? 'Leading with integrity...') ?>
            </p>
        </div>
    </div>
</section>

<section class="president-spotlight" style="padding-bottom: 80px;">
    <div class="maa-container">
        <div class="president-box">
            <div class="pres-img">
                <img src="<?= htmlspecialchars($asb_settings['pres_image'] ?? 'images/default-pres.jpg') ?>" alt="ASB President">
            </div>
            <div class="pres-text">
                <span class="pres-label"><?= htmlspecialchars($asb_settings['pres_label'] ?? 'A Message from the President') ?></span>
                <h2><?= htmlspecialchars($asb_settings['pres_title'] ?? 'Leading the Way') ?></h2>
                <p class="pres-quote">
                    "<?= htmlspecialchars($asb_settings['pres_quote'] ?? '') ?>"
                </p>
                <h4 class="pres-name"><?= htmlspecialchars($asb_settings['pres_name'] ?? '') ?></h4>
                <p class="pres-year">ASB President, <?= htmlspecialchars($asb_settings['pres_year'] ?? '') ?></p>
            </div>
        </div>
    </div>
</section>

<section class="staff-directory">
    <div class="staff-container">
        <div class="staff-grid">
            <?php while($member = $members_query->fetch_assoc()): ?>
                <div class="staff-card-v2" onclick="openStaffModal(
                    '<?= addslashes(htmlspecialchars($member['name'])) ?>', 
                    '<?= addslashes(htmlspecialchars($member['role'])) ?>', 
                    '<?= addslashes(htmlspecialchars($member['qualifications'])) ?>', 
                    '<?= addslashes(htmlspecialchars($member['technical_skills'])) ?>'
                )">
                    <div class="staff-card-inner">
                        <img src="<?= htmlspecialchars($member['image_path']) ?>" alt="<?= htmlspecialchars($member['name']) ?>" class="staff-photo">
                        <div class="staff-info-overlay">
                            <div class="overlay-content">
                                <h3 class="staff-name"><?= htmlspecialchars($member['name']) ?></h3>
                                <p class="staff-role"><?= htmlspecialchars($member['role']) ?></p>
                                <div class="view-btn-container">
                                    <span class="view-btn">Full Profile <i class="fas fa-chevron-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<div id="staffModal" class="modal-overlay">
    <div class="modal-content">
        <span class="close-modal" onclick="closeStaffModal()">&times;</span>
        <h2 id="modalName" class="navy-title" style="font-size: 2rem; text-align: left; margin-bottom: 5px; color:#002d5b;"></h2>
        <p id="modalTitle" class="orange-label" style="color:#d47019; font-weight:bold; text-transform:uppercase;"></p>
        <hr class="modal-divider">
        
        <h4 class="navy-text">Professional Qualifications</h4>
        <p id="modalQuals" class="body-grey" style="white-space: pre-line;"></p>
        
        <h4 class="navy-text" style="margin-top: 20px;">Technical Skills</h4>
        <p id="modalSkills" class="body-grey" style="white-space: pre-line;"></p>
    </div>
</div>

<section class="asb-sponsors py-100" style="background-color: #f8faff; padding: 100px 0;">
    <div class="maa-container">
        <div class="tight-header text-center" style="margin-bottom: 80px;">
            <span class="orange-label"><?= htmlspecialchars($asb_settings['sponsor_label'] ?? 'Mentorship & Wisdom') ?></span>
            <h2 class="navy-title" style="font-size: 2.8rem; font-weight: 800;"><?= htmlspecialchars($asb_settings['sponsor_title'] ?? 'ASB Faculty Guidance') ?></h2>
            <p class="body-grey" style="max-width: 700px; margin: 20px auto 0; line-height: 1.6;">
                <?= htmlspecialchars($asb_settings['sponsor_desc'] ?? '') ?>
            </p>
        </div>
        
        <div class="deans-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 40px; max-width: 1200px; margin: 0 auto;">
            <?php while($sponsor = $sponsors_query->fetch_assoc()): ?>
            <div class="dean-card-v2" style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 15px 35px rgba(0,0,0,0.07); text-align: center; transition: transform 0.3s ease;">
                <div class="dean-image-wrapper" style="width: 100%; height: 300px; overflow: hidden;">
                    <img src="<?= htmlspecialchars($sponsor['image_path'] ?: "images/default_dean.jpg") ?>" 
                         style="width: 100%; height: 100%; object-fit: cover;" 
                         alt="<?= htmlspecialchars($sponsor['name']) ?>">
                </div>
                
                <div class="dean-content-v2" style="padding: 40px 20px;">
                    <span class="orange-label" style="font-size: 0.9rem; letter-spacing: 1.5px; text-transform:uppercase; font-weight: 800; display: block; margin-bottom: 12px;">
                        <?= htmlspecialchars($sponsor['role'] ?? 'Sponsor') ?>
                    </span>
                    <h3 class="navy-title" style="font-size: 2.4rem; color:#002d5b; margin: 0; font-weight: 800; line-height: 1.2;">
                        <?= htmlspecialchars($sponsor['name']) ?>
                    </h3>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<section class="asb-cta" style="padding: 100px 0; background: rgb(8, 4, 45); text-align: center; color: white;">
    <div class="staff-container">
        <h2 style="font-size: 2.8rem; font-weight: 800; margin-bottom: 20px;"><?= htmlspecialchars($asb_settings['cta_title'] ?? 'Have an idea?') ?></h2>
        <p style="font-size: 1.2rem; opacity: 0.9; max-width: 700px; margin: 0 auto 40px; line-height: 1.8;">
            <?= htmlspecialchars($asb_settings['cta_description'] ?? '') ?>
        </p>
        <a href="<?= htmlspecialchars($asb_settings['cta_link'] ?? 'contact.php') ?>" class="asb-btn-cta">
            Contact the Board <i class="fas fa-paper-plane" style="margin-left: 10px;"></i>
        </a>
    </div>
</section>

<script>
function openStaffModal(name, role, quals, skills) {
    document.getElementById('modalName').innerText = name;
    document.getElementById('modalTitle').innerText = role;
    document.getElementById('modalQuals').innerText = quals;
    document.getElementById('modalSkills').innerText = skills;
    document.getElementById('staffModal').style.display = 'flex';
}

function closeStaffModal() {
    document.getElementById('staffModal').style.display = 'none';
}

window.onclick = function(event) {
    var modal = document.getElementById('staffModal');
    if (event.target == modal) {
        closeStaffModal();
    }
}
</script>

<?php include 'footer.php'; ?>