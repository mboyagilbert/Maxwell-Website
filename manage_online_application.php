<?php
session_start();
include 'db_connect.php';

if(!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    foreach ($_POST['settings'] as $key => $value) {
        $stmt = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
        $stmt->bind_param("sss", $key, $value, $value);
        $stmt->execute();
    }
    $success = "Online Application page updated successfully!";
}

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
    <title>Manage Online Application</title>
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
        .admin-sidebar h3 { color: #fff; border-bottom: 1px solid #1a3a5a; padding-bottom: 15px; }
    </style>
</head>
<body>

<div class="admin-sidebar">
    <h3>MAXWELL ADMIN</h3>
    <p><a href="admin_dashboard.php" style="color:white; text-decoration:none;"><i class="fas fa-home"></i> Dashboard</a></p>
</div>

<div class="main-content">
    <h2>Manage Online Application Portal</h2>

    <?php if(isset($success)) echo "<div class='success-msg' id='success-alert'>$success</div>"; ?>

    <form method="POST">
        <div class="card">
            <h3>Hero Section</h3>
            <div class="section-grid">
                <div>
                    <label>Badge Title</label>
                    <input type="text" name="settings[app_hero_badge]" value="<?php echo htmlspecialchars($settings['app_hero_badge'] ?? 'ONLINE APPLICATION'); ?>">
                </div>
                <div>
                    <label>Main Title</label>
                    <input type="text" name="settings[app_hero_h1]" value="<?php echo htmlspecialchars($settings['app_hero_h1'] ?? 'Join Our Community'); ?>">
                </div>
            </div>
            <label>Hero Description</label>
            <textarea name="settings[app_hero_p]" rows="3"><?php echo htmlspecialchars($settings['app_hero_p'] ?? 'Your future at Maxwell Adventist Academy starts here. We are excited to learn more about you and welcome you into our global family.'); ?></textarea>
        </div>

        <div class="card">
            <h3>Application Portal Details</h3>
            <div class="section-grid">
                <div>
                    <label>Small Subtitle</label>
                    <input type="text" name="settings[app_portal_small]" value="<?php echo htmlspecialchars($settings['app_portal_small'] ?? 'START YOUR JOURNEY'); ?>">
                </div>
                <div>
                    <label>Portal Main Title</label>
                    <input type="text" name="settings[app_portal_h2]" value="<?php echo htmlspecialchars($settings['app_portal_h2'] ?? 'Online Application Portal'); ?>">
                </div>
            </div>
            <label>Portal Description (Card Text)</label>
            <textarea name="settings[app_card_p]" rows="2"><?php echo htmlspecialchars($settings['app_card_p'] ?? 'To ensure a secure and streamlined process, all our formal applications are done online through our Website.'); ?></textarea>
            
            <label>Application Portal Link (URL)</label>
            <input type="text" name="settings[app_portal_url]" value="<?php echo htmlspecialchars($settings['app_portal_url'] ?? 'https://sis.factsmgt.com/...'); ?>">
        </div>

        <div class="card">
            <h3>Support & Contact</h3>
            <div class="section-grid">
                <div>
                    <label>Support Text (Before link)</label>
                    <input type="text" name="settings[app_support_text]" value="<?php echo htmlspecialchars($settings['app_support_text'] ?? 'Having trouble?'); ?>">
                </div>
                <div>
                    <label>Contact Link Text</label>
                    <input type="text" name="settings[app_contact_label]" value="<?php echo htmlspecialchars($settings['app_contact_label'] ?? 'Contact our Admissions Office'); ?>">
                </div>
            </div>
            <label>Contact Link (Email or URL)</label>
            <input type="text" name="settings[app_contact_link]" value="<?php echo htmlspecialchars($settings['app_contact_link'] ?? 'mailto:admissions@maxwell.edu'); ?>">
        </div>

        <button type="submit" class="btn-save">Save Portal Changes</button>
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