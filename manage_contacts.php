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
    $success = "Contact Page details updated successfully!";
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
    <title>Manage Contact Us Page</title>
    <link rel="icon" type="image/png" href="images/MAA-round-logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --navy: #002D62; --orange: #d47019; --light-bg: #f4f7f9; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--light-bg); margin: 0; display: flex; }
        .admin-sidebar { width: 250px; background: #05203d; color: white; min-height: 100vh; padding: 20px; position: sticky; top: 0; }
        .main-content { flex: 1; padding: 40px; }
        .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 25px; }
        label { display: block; font-weight: bold; margin: 15px 0 5px; color: var(--navy); }
        input, textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-family: inherit; }
        .btn-save { background: var(--orange); color: white; padding: 15px 40px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; float: left; margin-top: 10px; }
        h2 { color: var(--navy); margin-top: 0; }
        h3 { color: var(--orange); border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 0; }
        
        #success-alert {
            transition: opacity 0.5s ease;
        }
    </style>
</head>
<body>

<div class="admin-sidebar">
    <h3>MAXWELL ADMIN</h3>
    <p><a href="admin_dashboard.php" style="color:white; text-decoration:none;"><i class="fas fa-home"></i> Dashboard</a></p>
</div>

<div class="main-content">
    <h2>Manage Contact Us Page</h2>
    <?php if(isset($success)) echo "<div id='success-alert' style='color:green; padding:15px; background:#e1f7e7; margin-bottom:20px; border-radius:8px;'>$success</div>"; ?>

    <form method="POST">
        <div class="card">
            <h3>1. Hero Section</h3>
            <label>Hero Badge Text</label>
            <input type="text" name="settings[cont_hero_badge]" value="<?php echo htmlspecialchars($settings['cont_hero_badge'] ?? 'CONTACT US'); ?>">
            
            <label>Main Title (H1)</label>
            <input type="text" name="settings[cont_hero_h1]" value="<?php echo htmlspecialchars($settings['cont_hero_h1'] ?? 'Get in Touch'); ?>">
            
            <label>Hero Description</label>
            <textarea name="settings[cont_hero_p]"><?php echo htmlspecialchars($settings['cont_hero_p'] ?? 'Continuing the Maxwell Story through connection. We are here to support our global community.'); ?></textarea>
        </div>

        <div class="card">
            <h3>2. Contact Form Instructions</h3>
            <label>Form Title</label>
            <input type="text" name="settings[cont_form_h2]" value="<?php echo htmlspecialchars($settings['cont_form_h2'] ?? 'Send Us a Message'); ?>">
            <label>Form Description</label>
            <textarea name="settings[cont_form_p]"><?php echo htmlspecialchars($settings['cont_form_p'] ?? "Fill out the form below and we'll get back to you as soon as possible."); ?></textarea>
        </div>

        <div class="card">
            <h3>3. Office & Contact Info</h3>
            <label>Address</label>
            <textarea name="settings[cont_address]"><?php echo htmlspecialchars($settings['cont_address'] ?? "Magadi Road, Ongata Rongai\nNairobi, Kenya\nP.O Box 12345-00100"); ?></textarea>
            <label>Office Phone</label>
            <input type="text" name="settings[cont_phone_off]" value="<?php echo htmlspecialchars($settings['cont_phone_off'] ?? '+254 712 345 678'); ?>">
            <label>Emergency Phone</label>
            <input type="text" name="settings[cont_phone_em]" value="<?php echo htmlspecialchars($settings['cont_phone_em'] ?? '+254 701 345 789'); ?>">
            <label>Contact Email</label>
            <input type="email" name="settings[cont_email]" value="<?php echo htmlspecialchars($settings['cont_email'] ?? 'info@maxwell.co.ke'); ?>">
        </div>

        <div class="card">
            <h3>4. Business Hours</h3>
            <label>Monday - Thursday</label>
            <input type="text" name="settings[cont_hours_mt]" value="<?php echo htmlspecialchars($settings['cont_hours_mt'] ?? '8:30 AM - 5:30 PM'); ?>">
            <label>Friday</label>
            <input type="text" name="settings[cont_hours_fri]" value="<?php echo htmlspecialchars($settings['cont_hours_fri'] ?? '8:30 AM - 12:30 PM'); ?>">
            <label>Saturday</label>
            <input type="text" name="settings[cont_hours_sat]" value="<?php echo htmlspecialchars($settings['cont_hours_sat'] ?? 'Closed'); ?>">
            <label>Sunday</label>
            <input type="text" name="settings[cont_hours_sun]" value="<?php echo htmlspecialchars($settings['cont_hours_sun'] ?? 'Closed'); ?>">
        </div>

        <button type="submit" class="btn-save"><i class="fas fa-save"></i> Save All Changes</button>
    </form>
</div>

<script>
    window.onload = function() {
        const alert = document.getElementById('success-alert');
        if (alert) {
            setTimeout(function() {
                alert.style.opacity = '0';
                setTimeout(function() {
                    alert.style.display = 'none';
                }, 500); 
            }, 3000);
        }
    };
</script>

<?php include 'timeout_manager.php'; ?>

</body>
</html>