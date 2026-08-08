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
    $success = "International Student details updated successfully!";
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
    <title>Manage International Students Page</title>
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
        textarea { resize: vertical; min-height: 100px; }
        .btn-save { background: var(--orange); color: white; padding: 15px 40px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; float: left; margin-top: 10px; }
        h2 { color: var(--navy); margin-top: 0; }
        h3 { color: var(--orange); border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 0; }
        .hint { font-size: 0.85rem; color: #666; margin-bottom: 5px; }
    </style>
</head>
<body>

<div class="admin-sidebar">
    <h3>MAXWELL ADMIN</h3>
    <p><a href="admin_dashboard.php" style="color:white; text-decoration:none;"><i class="fas fa-home"></i> Dashboard</a></p>
</div>

<div class="main-content">
    <h2>Manage International Students Page</h2>
    <?php if(isset($success)) echo "<div id='success-alert' style='color:green; padding:15px; background:#e1f7e7; margin-bottom:20px; border-radius:8px;'>$success</div>"; ?>

    <form method="POST">
        
        <div class="card">
            <h3>1. Hero Header Content</h3>
            <label>Badge Text</label>
            <input type="text" name="settings[int_hero_badge]" value="<?php echo htmlspecialchars($settings['int_hero_badge'] ?? 'WELCOMING THE WORLD'); ?>">
            
            <label>Main Title (H1)</label>
            <input type="text" name="settings[int_hero_h1]" value="<?php echo htmlspecialchars($settings['int_hero_h1'] ?? 'Your Global Campus'); ?>">
            
            <label>Hero Description</label>
            <textarea name="settings[int_hero_p]"><?php echo htmlspecialchars($settings['int_hero_p'] ?? 'Join a diverse and vibrant community of scholars from across the globe. We provide a supportive home-away-from-home environment where international students thrive academically, socially, and spiritually.'); ?></textarea>
        </div>

        <div class="card">
            <h3>2. Global Legacy Section</h3>
            <label>Small Subtitle</label>
            <input type="text" name="settings[int_legacy_sub]" value="<?php echo htmlspecialchars($settings['int_legacy_sub'] ?? 'A GLOBAL LEGACY SINCE 1947'); ?>">
            
            <label>Section Heading (H2)</label>
            <input type="text" name="settings[int_legacy_h2]" value="<?php echo htmlspecialchars($settings['int_legacy_h2'] ?? 'International Excellence'); ?>">
            
            <label>Legacy Introduction Paragraph</label>
            <textarea name="settings[int_legacy_p]"><?php echo htmlspecialchars($settings['int_legacy_p'] ?? 'Maxwell Adventist Academy has been a home for students from across the globe for over 75 years. We look forward to having you contribute to our rich, international culture.'); ?></textarea>
        </div>

        <div class="card">
            <h3>3. Kenyan Immigration & Pupil Pass</h3>
            <label>Immigration Section Title</label>
            <input type="text" name="settings[int_immig_title]" value="<?php echo htmlspecialchars($settings['int_immig_title'] ?? 'Kenyan Immigration Requirements'); ?>">
            
            <label>Pupil Pass Description</label>
            <textarea name="settings[int_immig_desc]"><?php echo htmlspecialchars($settings['int_immig_desc'] ?? 'The Kenyan government requires that all international students obtain a Pupil Pass for their entire period of study. It is an offense to attend school without one.'); ?></textarea>
            
            <label>Action/Warning Notice</label>
            <textarea name="settings[int_immig_notice]"><?php echo htmlspecialchars($settings['int_immig_notice'] ?? 'Maxwell applies for the pass on your behalf. To avoid jeopardizing admission, you must send all documents prior to arrival. Ensure your entry visa/stamp is validated for three months at the airport to allow for processing time.'); ?></textarea>
        </div>

        <div class="card">
            <h3>4. Visa Guidance & Checklist</h3>
            <label>Visa Guidance Text</label>
            <textarea name="settings[int_visa_text]"><?php echo htmlspecialchars($settings['int_visa_text'] ?? 'Most countries can obtain a visa on arrival at Jomo Kenyatta International Airport, but some require pre-application at evisa.go.ke. Please consult the Kenyan Embassy in your country of residence to confirm if you need a visa before arrival.'); ?></textarea>
            
            <label>Immigration Contact Email</label>
            <input type="email" name="settings[int_contact_email]" value="<?php echo htmlspecialchars($settings['int_contact_email'] ?? 'immigration@maxwellsda.org'); ?>">

            <label>Required Documents Checklist</label>
            <p class="hint">Enter each document on a new line.</p>
            <textarea name="settings[int_doc_list]" rows="6"><?php echo htmlspecialchars($settings['int_doc_list'] ?? "Birth Certificate (English copy)\nLetter of Financial Support\nLetter of Consent for Pupil Pass\nCopy of Parents' Passports\nTwo (2) Recent Passport Photos"); ?></textarea>
        </div>

        <button type="submit" class="btn-save"><i class="fas fa-save"></i> Save All Changes</button>
    </form>
</div>

<script>
    // Auto-hide success message after 3 seconds
    const alert = document.getElementById('success-alert');
    if (alert) {
        setTimeout(() => {
            alert.style.display = 'none';
        }, 3000);
    }
</script>

<?php include 'timeout_manager.php'; ?>

</body>
</html>