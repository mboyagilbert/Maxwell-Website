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
    $success = "NHS Page updated successfully!";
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
    <title>Manage NHS Page</title>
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
    </style>
</head>
<body>

<div class="admin-sidebar">
    <h3>MAXWELL ADMIN</h3>
    <p><a href="admin_dashboard.php" style="color:white; text-decoration:none;"><i class="fas fa-home"></i> Dashboard</a></p>
</div>

<div class="main-content">
    <h2>Manage National Honor Society Page</h2>

    <?php if(isset($success)) echo "<div class='success-msg' id='success-alert'>$success</div>"; ?>

    <form method="POST">
        <div class="card">
            <h3>Hero Section & Header</h3>
            <div class="section-grid">
                <div>
                    <label>Orange Badge Title</label>
                    <input type="text" name="settings[nhs_badge]" value="<?php echo htmlspecialchars($settings['nhs_badge'] ?? 'NHS MAXWELL CHAPTER'); ?>">
                </div>
                <div>
                    <label>Main Hero Title</label>
                    <input type="text" name="settings[nhs_hero_title]" value="<?php echo htmlspecialchars($settings['nhs_hero_title'] ?? 'Honoring Excellence'); ?>">
                </div>
            </div>
            <label>Hero Description</label>
            <textarea name="settings[nhs_hero_desc]" rows="3"><?php echo htmlspecialchars($settings['nhs_hero_desc'] ?? 'Celebrating students who demonstrate outstanding scholarship, leadership, service, and character.'); ?></textarea>
            
            <div class="section-grid">
                <div>
                    <label>Small Subtitle (Intro)</label>
                    <input type="text" name="settings[nhs_intro_small]" value="<?php echo htmlspecialchars($settings['nhs_intro_small'] ?? 'AFFILIATED CHAPTER'); ?>">
                </div>
                <div>
                    <label>Section Main Title</label>
                    <input type="text" name="settings[nhs_intro_main]" value="<?php echo htmlspecialchars($settings['nhs_intro_main'] ?? 'Distinction & Purpose'); ?>">
                </div>
            </div>
            <label>Intro Paragraph</label>
            <textarea name="settings[nhs_intro_text]" rows="2"><?php echo htmlspecialchars($settings['nhs_intro_text'] ?? 'The Maxwell Chapter of the National Honor Society (NHS) is a duly chartered and affiliated chapter...'); ?></textarea>
        </div>

        <div class="card">
            <h3>The Four Pillars</h3>
            <div class="section-grid">
                <div class="pillar-box">
                    <label>Pillar 1: Scholarship (Description)</label>
                    <textarea name="settings[nhs_p1_desc]"><?php echo htmlspecialchars($settings['nhs_p1_desc'] ?? 'Creating an enthusiasm for academic excellence and lifelong learning.'); ?></textarea>
                </div>
                <div class="pillar-box">
                    <label>Pillar 2: Service (Description)</label>
                    <textarea name="settings[nhs_p2_desc]"><?php echo htmlspecialchars($settings['nhs_p2_desc'] ?? 'Stimulating a desire to render selfless service to our community and world.'); ?></textarea>
                </div>
                <div class="pillar-box">
                    <label>Pillar 3: Leadership (Description)</label>
                    <textarea name="settings[nhs_p3_desc]"><?php echo htmlspecialchars($settings['nhs_p3_desc'] ?? 'Promoting worthy leadership qualities in secondary school students.'); ?></textarea>
                </div>
                <div class="pillar-box">
                    <label>Pillar 4: Character (Description)</label>
                    <textarea name="settings[nhs_p4_desc]"><?php echo htmlspecialchars($settings['nhs_p4_desc'] ?? 'Encouraging the development of high moral integrity and ethical standards.'); ?></textarea>
                </div>
            </div>
        </div>

        <div class="card">
            <h3>Membership & Advantage Box</h3>
            <label>Membership Selection Description</label>
            <textarea name="settings[nhs_member_desc]" rows="3"><?php echo htmlspecialchars($settings['nhs_member_desc'] ?? 'Students are evaluated in all four areas by a five-member faculty council...'); ?></textarea>
            
            <div class="section-grid">
                <div>
                    <label>Requirement 1 (Grade)</label>
                    <input type="text" name="settings[nhs_req_grade]" value="<?php echo htmlspecialchars($settings['nhs_req_grade'] ?? 'Sophomore, Junior, or Senior'); ?>">
                </div>
                <div>
                    <label>Requirement 2 (Residency)</label>
                    <input type="text" name="settings[nhs_req_res]" value="<?php echo htmlspecialchars($settings['nhs_req_res'] ?? 'one semester'); ?>">
                </div>
                <div>
                    <label>Requirement 3 (GPA)</label>
                    <input type="text" name="settings[nhs_req_gpa]" value="<?php echo htmlspecialchars($settings['nhs_req_gpa'] ?? '3.25 or above'); ?>">
                </div>
                <div>
                    <label>Advantage Title</label>
                    <input type="text" name="settings[nhs_adv_title]" value="<?php echo htmlspecialchars($settings['nhs_adv_title'] ?? 'The NHS Advantage'); ?>">
                </div>
            </div>
            
            <label>Advantage Description</label>
            <textarea name="settings[nhs_adv_desc]"><?php echo htmlspecialchars($settings['nhs_adv_desc'] ?? 'Being a member of NHS plays a significant role in College & University applications...'); ?></textarea>
            
            <label>Seal Text (e.g., OFFICIAL CHAPTER)</label>
            <input type="text" name="settings[nhs_seal]" value="<?php echo htmlspecialchars($settings['nhs_seal'] ?? 'OFFICIAL CHAPTER'); ?>">
        </div>

        <button type="submit" class="btn-save">Save All NHS Changes</button>
    </form>
</div>

<script>
    // Auto-hide success message after 3 seconds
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