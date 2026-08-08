<?php
session_start();
include 'db_connect.php';

if(!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    foreach ($_POST['settings'] as $key => $value) {
        $stmt = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
        $stmt->bind_param("sss", $key, $value, $value);
        $stmt->execute();
    }
    $success = "Admission Process page updated successfully!";
}

// Fetch current settings
$settings = [];
$res = $conn->query("SELECT * FROM site_settings");
while($row = $res->fetch_assoc()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Admission Process</title>
    <link rel="icon" type="image/png" href="images/MAA-round-logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --navy: #002D62; --orange: #d47019; --light-bg: #f4f7f9; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--light-bg); margin: 0; display: flex; }
        .admin-sidebar { width: 250px; background: #05203d; color: white; min-height: 100vh; padding: 20px; }
        .main-content { flex: 1; padding: 40px; }
        .card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .section-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        label { display: block; font-weight: bold; margin-bottom: 8px; color: var(--navy); margin-top: 15px; }
        input, textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; font-size: 14px; }
        .btn-save { background: var(--orange); color: white; padding: 15px 30px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; font-size: 16px; transition: 0.3s; margin-top: 20px; }
        .btn-save:hover { background: #b55d14; transform: translateY(-2px); }
        .success-msg { background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        h2 { color: var(--navy); margin-top: 0; }
        h3 { color: var(--orange) !important; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 0; }
        .pillar-box { background: #fafafa; padding: 15px; border-left: 4px solid var(--orange); border-radius: 4px; margin-bottom: 10px; }
        .admin-sidebar h3 { color: #fff; border-bottom: 1px solid #1a3a5a; padding-bottom: 15px; }
    </style>
</head>
<body>

<div class="admin-sidebar">
    <h3>MAXWELL ADMIN</h3>
    <p><a href="admin_dashboard.php" style="color:white; text-decoration:none;"><i class="fas fa-home"></i> Dashboard</a></p>
</div>

<div class="main-content">
    <h2>Manage Admission Process Page</h2>

    <?php if(isset($success)) echo "<div class='success-msg' id='success-alert'>$success</div>"; ?>

    <form method="POST">
        <div class="card">
            <h3>Hero Section & Header</h3>
            <div class="section-grid">
                <div>
                    <label>Yellow Badge Title</label>
                    <input type="text" name="settings[adm_hero_badge]" value="<?php echo htmlspecialchars($settings['adm_hero_badge'] ?? 'ENROLLMENT'); ?>">
                </div>
                <div>
                    <label>Main Hero Title</label>
                    <input type="text" name="settings[adm_hero_h1]" value="<?php echo htmlspecialchars($settings['adm_hero_h1'] ?? 'How to Join Maxwell'); ?>">
                </div>
            </div>
            <label>Hero Description</label>
            <textarea name="settings[adm_hero_p]" rows="3"><?php echo htmlspecialchars($settings['adm_hero_p'] ?? 'Your journey toward academic excellence and spiritual growth begins here. Check Out our Admission Process'); ?></textarea>
            
            <div class="section-grid">
                <div>
                    <label>Small Subtitle (Steps)</label>
                    <input type="text" name="settings[adm_sec_small]" value="<?php echo htmlspecialchars($settings['adm_sec_small'] ?? 'STEPS TO JOINING MAA'); ?>">
                </div>
                <div>
                    <label>Section Main Title</label>
                    <input type="text" name="settings[adm_sec_main]" value="<?php echo htmlspecialchars($settings['adm_sec_main'] ?? 'Admission Process'); ?>">
                </div>
            </div>
        </div>

        <div class="card">
            <h3>Acceptance Policy Levels</h3>
            <label>Policy Main Title</label>
            <input type="text" name="settings[adm_policy_h3]" value="<?php echo htmlspecialchars($settings['adm_policy_h3'] ?? 'Our Three-Level Acceptance Policy'); ?>" style="margin-bottom: 15px;">
            
            <label>Policy Introduction</label>
            <textarea name="settings[adm_policy_p]" rows="2"><?php echo htmlspecialchars($settings['adm_policy_p'] ?? 'Maxwell Adventist Academy maintains a structured priority system to ensure we serve our global and local constituency effectively.'); ?></textarea>

            <div class="section-grid" style="margin-top: 20px;">
                <div class="pillar-box">
                    <label>Level 01: Title</label>
                    <input type="text" name="settings[adm_lvl1_h]" value="<?php echo htmlspecialchars($settings['adm_lvl1_h'] ?? 'Church Workers'); ?>">
                    <label>Level 01: Description</label>
                    <textarea name="settings[adm_lvl1_p]"><?php echo htmlspecialchars($settings['adm_lvl1_p'] ?? 'High school-age children of inter-division workers from the East-Central Africa Division, SDA organizations, or workers from outside this area.'); ?></textarea>
                </div>
                <div class="pillar-box">
                    <label>Level 02: Title</label>
                    <input type="text" name="settings[adm_lvl2_h]" value="<?php echo htmlspecialchars($settings['adm_lvl2_h'] ?? 'Constituent Families'); ?>">
                    <label>Level 02: Description</label>
                    <textarea name="settings[adm_lvl2_p]"><?php echo htmlspecialchars($settings['adm_lvl2_p'] ?? 'Seventh-day Adventists in our service area not directly employed by the Church. Status verification via local conference/union is required.'); ?></textarea>
                </div>
            </div>
            <div class="pillar-box">
                <label>Level 03: Title</label>
                <input type="text" name="settings[adm_lvl3_h]" value="<?php echo htmlspecialchars($settings['adm_lvl3_h'] ?? 'Community Students'); ?>">
                <label>Level 03: Description</label>
                <textarea name="settings[adm_lvl3_p]"><?php echo htmlspecialchars($settings['adm_lvl3_p'] ?? 'Non-constituent and Non-SDA students may be considered on a yearly basis as space allows.'); ?></textarea>
            </div>
        </div>

        <div class="card">
            <h3>Call to Action (Apply Box)</h3>
            <label>Notice Content (HTML Allowed for bolding dates)</label>
            <textarea name="settings[adm_notice_text]" rows="3"><?php echo htmlspecialchars($settings['adm_notice_text'] ?? 'Applications for the <strong>2025-2026</strong> school year open on <strong>March 1, 2025</strong>. All applications must be done via our website. One must receive an acceptance notice before arriving on campus.'); ?></textarea>
            
            <div class="section-grid">
                <div>
                    <label>Application Link URL</label>
                    <input type="text" name="settings[adm_apply_link]" value="<?php echo htmlspecialchars($settings['adm_apply_link'] ?? 'onlineapplication.php'); ?>">
                </div>
            </div>
        </div>

        <button type="submit" class="btn-save">Save Admission Process Changes</button>
    </form>
</div>

<script>
    setTimeout(function() {
        var msg = document.getElementById('success-alert');
        if (msg) {
            msg.style.transition = "opacity 0.5s ease";
            msg.style.opacity = "0";
            setTimeout(function() { msg.style.display = "none"; }, 500);
        }
    }, 3000);
</script>

<?php include 'timeout_manager.php'; ?>

</body>
</html>