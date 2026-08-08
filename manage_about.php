<?php 
include 'db_connect.php';
$message = "";

function updateSetting($conn, $key, $value) {
    $stmt = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
    $stmt->bind_param("ss", $key, $value);
    $stmt->execute();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Loop through all text inputs
    foreach($_POST as $key => $value) {
        if($key != 'update_about') {
            updateSetting($conn, $key, $value);
        }
    }

    // Handle Image Uploads (Hero, About, and Principal)
    $images = ['about_hero_bg', 'about_main_img', 'principal_img'];
    foreach($images as $img_key) {
        if (!empty($_FILES[$img_key]['name'])) {
            $path = "images/" . time() . "_" . $_FILES[$img_key]['name'];
            if(move_uploaded_file($_FILES[$img_key]['tmp_name'], $path)) {
                updateSetting($conn, $img_key, $path);
            }
        }
    }
    $message = "About Us page updated successfully!";
}

// Fetch current values
$res = $conn->query("SELECT * FROM site_settings");
$current = [];
while($row = $res->fetch_assoc()){ $current[$row['setting_key']] = $row['setting_value']; }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage About Us</title>
    <link rel="icon" type="image/png" href="images/MAA-round-logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f7f9; display: flex; margin: 0; }
        .sidebar { width: 260px; background: #05203d; color: white; min-height: 100vh; padding: 30px 20px; position: fixed; }
        .main-content { margin-left: 300px; flex: 1; padding: 40px; }
        .admin-card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 30px; }
        h3 { color: #d47019; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        label { display: block; font-weight: bold; margin-top: 15px; color: #555; }
        input, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; margin-top: 5px; }
        .btn-save { background: #d47019; color: white; padding: 15px 40px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; float: left; margin-top: 10px; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        
        /* Image Preview Styles */
        .preview-container { margin-top: 10px; }
        .img-preview { 
            max-width: 180px; 
            max-height: 120px; 
            border: 2px solid #ddd; 
            border-radius: 8px; 
            display: block;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h3>MAXWELL ADMIN</h3>
    <p><a href="admin_dashboard.php" style="color:white; text-decoration:none;"><i class="fas fa-home"></i> Dashboard</a></p>
</div>

<div class="main-content">
    <h1>Manage About Us Content</h1>
    <?php if($message): ?>
        <div id="success-message" style="background:#d4edda; color:#155724; padding:15px; border-radius:8px; margin-bottom:20px;">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        
        <div class="admin-card">
            <h3>1. Hero & Intro Section</h3>
            <label>Orange Badge Title (Hero)</label><input type="text" name="about_hero_badge" value="<?= htmlspecialchars($current['about_hero_badge'] ?? 'ABOUT MAXWELL') ?>">
            <label>Hero Title</label><input type="text" name="about_hero_title" value="<?= htmlspecialchars($current['about_hero_title'] ?? 'The Maxwell Story') ?>">
            <label>Hero Description</label><textarea name="about_hero_desc"><?= htmlspecialchars($current['about_hero_desc'] ?? '') ?></textarea>
            
            <label>Intro Subtitle</label><input type="text" name="about_intro_sub" value="<?= htmlspecialchars($current['about_intro_sub'] ?? 'WHO WE ARE') ?>">
            <label>Intro Title</label><input type="text" name="about_intro_title" value="<?= htmlspecialchars($current['about_intro_title'] ?? 'About Maxwell Adventist Academy') ?>">
            <label>Intro Paragraph 1</label><textarea name="about_intro_p1"><?= htmlspecialchars($current['about_intro_p1'] ?? '') ?></textarea>
            <label>Intro Paragraph 2</label><textarea name="about_intro_p2"><?= htmlspecialchars($current['about_intro_p2'] ?? '') ?></textarea>
            
            <label>Experience Badge (e.g. 79+)</label><input type="text" name="about_exp_years" value="<?= htmlspecialchars($current['about_exp_years'] ?? '79+') ?>">
            
            <label>Main About Image</label>
            <input type="file" name="about_main_img">
            <?php if(!empty($current['about_main_img'])): ?>
                <div class="preview-container">
                    <img src="<?= $current['about_main_img'] ?>" class="img-preview" alt="Current About Image">
                </div>
            <?php endif; ?>

            <h4 style="margin-top:25px; color: #05203d;">Feature Grid (Who We Are)</h4>
            <div class="grid-2">
                <div>
                    <label>Feature 1 Title</label><input type="text" name="feat1_title" value="<?= htmlspecialchars($current['feat1_title'] ?? 'Expert Faculty') ?>">
                    <label>Feature 1 Desc</label><input type="text" name="feat1_desc" value="<?= htmlspecialchars($current['feat1_desc'] ?? 'Professional Christian educators') ?>">
                </div>
                <div>
                    <label>Feature 2 Title</label><input type="text" name="feat2_title" value="<?= htmlspecialchars($current['feat2_title'] ?? 'Holistic Growth') ?>">
                    <label>Feature 2 Desc</label><input type="text" name="feat2_desc" value="<?= htmlspecialchars($current['feat2_desc'] ?? 'Physical, Mental & Spiritual') ?>">
                </div>
                <div>
                    <label>Feature 3 Title</label><input type="text" name="feat3_title" value="<?= htmlspecialchars($current['feat3_title'] ?? 'Global Alumni') ?>">
                    <label>Feature 3 Desc</label><input type="text" name="feat3_desc" value="<?= htmlspecialchars($current['feat3_desc'] ?? 'Connected worldwide network') ?>">
                </div>
                <div>
                    <label>Feature 4 Title</label><input type="text" name="feat4_title" value="<?= htmlspecialchars($current['feat4_title'] ?? 'Safe Environment') ?>">
                    <label>Feature 4 Desc</label><input type="text" name="feat4_desc" value="<?= htmlspecialchars($current['feat4_desc'] ?? 'Gated, serene 60-acre campus') ?>">
                </div>
            </div>
        </div>

        <div class="admin-card">
            <h3>2. Mission & Philosophy</h3>
            <label>Our Mission Statement</label><textarea name="about_mission"><?= htmlspecialchars($current['about_mission'] ?? '') ?></textarea>
            <label>Our Philosophy Statement</label><textarea name="about_philosophy"><?= htmlspecialchars($current['about_philosophy'] ?? '') ?></textarea>
        </div>

        <div class="admin-card">
            <h3>3. Core Values</h3>
            <div class="grid-2">
                <div>
                    <label>Value 1: Spirituality Desc</label><textarea name="val_spirit_desc"><?= htmlspecialchars($current['val_spirit_desc'] ?? 'Nurturing a deep, personal connection with God.') ?></textarea>
                    <label>Value 2: Excellence Desc</label><textarea name="val_excel_desc"><?= htmlspecialchars($current['val_excel_desc'] ?? 'High standards in all aspects of academics.') ?></textarea>
                </div>
                <div>
                    <label>Value 3: Integrity Desc</label><textarea name="val_integ_desc"><?= htmlspecialchars($current['val_integ_desc'] ?? 'Building character through honesty.') ?></textarea>
                    <label>Value 4: Service Desc</label><textarea name="val_serv_desc"><?= htmlspecialchars($current['val_serv_desc'] ?? 'Developing a heart that seeks to help.') ?></textarea>
                </div>
            </div>
        </div>

        <div class="admin-card">
            <h3>4. Key Statistics</h3>
            <div class="grid-2">
                <div><label>Alumni Count</label><input type="number" name="stat_alumni" value="<?= $current['stat_alumni'] ?? '1200' ?>"></div>
                <div><label>Nations Count</label><input type="number" name="stat_nations" value="<?= $current['stat_nations'] ?? '22' ?>"></div>
                <div><label>Years Experience</label><input type="number" name="stat_years" value="<?= $current['stat_years'] ?? '79' ?>"></div>
                <div><label>Dedication %</label><input type="number" name="stat_dedication" value="<?= $current['stat_dedication'] ?? '100' ?>"></div>
            </div>
        </div>

        <div class="admin-card">
            <h3>5. Leadership (Principal)</h3>
            <label>Principal Name</label><input type="text" name="principal_name" value="<?= htmlspecialchars($current['principal_name'] ?? 'Lari Rusenescu') ?>">
            <label>Principal Title</label><input type="text" name="principal_title" value="<?= htmlspecialchars($current['principal_title'] ?? 'Principal') ?>">
            <label>Principal Description</label><textarea name="principal_desc"><?= htmlspecialchars($current['principal_desc'] ?? '') ?></textarea>
            <label>Principal Quote</label><textarea name="principal_quote"><?= htmlspecialchars($current['principal_quote'] ?? '') ?></textarea>
            
            <label>Principal Image</label>
            <input type="file" name="principal_img">
            <?php if(!empty($current['principal_img'])): ?>
                <div class="preview-container">
                    <img src="<?= $current['principal_img'] ?>" class="img-preview" alt="Current Principal Image">
                </div>
            <?php endif; ?>
        </div>

        <div class="admin-card">
            <h3>6. Why Choose Maxwell</h3>
            <div class="grid-2">
                <div>
                    <label>Why 1 Title</label><input type="text" name="why1_title" value="<?= htmlspecialchars($current['why1_title'] ?? 'Personalized Care') ?>">
                    <label>Why 1 Desc</label><textarea name="why1_desc"><?= htmlspecialchars($current['why1_desc'] ?? '') ?></textarea>
                </div>
                <div>
                    <label>Why 2 Title</label><input type="text" name="why2_title" value="<?= htmlspecialchars($current['why2_title'] ?? 'Safe & Secure') ?>">
                    <label>Why 2 Desc</label><textarea name="why2_desc"><?= htmlspecialchars($current['why2_desc'] ?? '') ?></textarea>
                </div>
            </div>
            <label>Why 3 Title</label><input type="text" name="why3_title" value="<?= htmlspecialchars($current['why3_title'] ?? 'Global Network') ?>">
            <label>Why 3 Desc</label><textarea name="why3_desc"><?= htmlspecialchars($current['why3_desc'] ?? '') ?></textarea>
        </div>

        <div class="admin-card">
            <h3>7. Ready to Start Journey (CTA)</h3>
            <label>CTA Title</label><input type="text" name="cta_about_title" value="<?= htmlspecialchars($current['cta_about_title'] ?? 'Ready to Start Your Journey?') ?>">
            <label>CTA Description</label><input type="text" name="cta_about_desc" value="<?= htmlspecialchars($current['cta_about_desc'] ?? '') ?>">
            
            <div class="grid-2">
                <div>
                    <label>Link 1 Text (Orange)</label><input type="text" name="cta_link1_text" value="<?= $current['cta_link1_text'] ?? 'Get in Touch' ?>">
                    <label>Link 1 URL</label><input type="text" name="cta_link1_url" value="<?= $current['cta_link1_url'] ?? 'contact.php' ?>">
                </div>
                <div>
                    <label>Link 2 Text (Outline)</label><input type="text" name="cta_link2_text" value="<?= $current['cta_link2_text'] ?? 'View Admissions' ?>">
                    <label>Link 2 URL</label><input type="text" name="cta_link2_url" value="<?= $current['cta_link2_url'] ?? 'admissions.php' ?>">
                </div>
            </div>
        </div>

        <button type="submit" name="update_about" class="btn-save">Save All Changes</button>
    </form>
</div>

<script>
    // Auto-hide the success message after 3 seconds
    const msg = document.getElementById('success-message');
    if (msg) {
        setTimeout(() => {
            msg.style.display = 'none';
        }, 3000);
    }
</script>

<?php include 'timeout_manager.php'; ?>

</body>
</html>