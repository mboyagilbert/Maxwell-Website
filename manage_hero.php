<?php 
include 'db_connect.php';

$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $target_dir = "images/";
    $new_image_path = "";
    
    // 1. Handle File Upload (Look for the global_hero_bg file)
    if (isset($_FILES['global_hero_bg']) && $_FILES['global_hero_bg']['error'] == 0) {
        $filename = time() . "_" . basename($_FILES["global_hero_bg"]["name"]);
        $target_file = $target_dir . $filename;
        if (move_uploaded_file($_FILES["global_hero_bg"]["tmp_name"], $target_file)) {
            $new_image_path = $target_file;
        }
    } else {
        // If no new file, use the existing hidden value
        $new_image_path = $_POST['settings']['global_hero_bg'];
    }

    // 2. Save to ALL keys in the Database
    if (!empty($new_image_path)) {
        // List of all keys used across your different pages
        $all_keys = [
            'global_hero_bg', 'about_hero_bg', 'adm_hero_bg', 'alumni_hero_bg', 
            'asb_hero_bg', 'boys_dorm_hero_bg', 'girls_dorm_hero_bg', 
            'cafeteria_hero_bg', 'cont_hero_bg', 'fees_hero_bg', 'gal_hero_bg', 
            'int_hero_bg', 'news_hero_bg', 'nhs_hero_bg', 'app_hero_bg', 
            'calendar_hero_bg', 'timetable_hero_bg', 'staff_hero_bg', 'error_hero_bg'
        ];

        foreach ($all_keys as $key) {
            $stmt = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) 
                                    ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
            $stmt->bind_param("ss", $key, $new_image_path);
            $stmt->execute();
        }
        $message = "Global hero image updated across all pages!";
    }
}

// 3. Fetch current setting for preview
$res = $conn->query("SELECT * FROM site_settings WHERE setting_key = 'global_hero_bg'");
$s = $res->fetch_assoc();
$current_img = $s['setting_value'] ?? 'images/admissions.jpg';

// Define the display name
$hero_pages = ['global_hero_bg' => 'Global Website Hero Image'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Hero Image - Maxwell Admin</title>
    <link rel="icon" type="image/png" href="images/MAA-round-logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --navy: #002D62; --orange: #d47019; --light-bg: #f4f7f9; }
        body { font-family: sans-serif; background: var(--light-bg); margin: 0; display: flex; }
        .admin-sidebar { width: 250px; background: #05203d; color: white; min-height: 100vh; padding: 20px; }
        .main-content { flex: 1; padding: 40px; overflow-y: auto; max-height: 100vh; }
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); max-width: 600px; }
        .success-msg { background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #c3e6cb; }
        label { display: block; font-weight: bold; margin-bottom: 10px; color: var(--navy); }
        h2 { color: var(--navy); margin-top: 0; font-size: 1.8rem; }
        h3 { color: var(--orange); border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 0; }
        
        .btn-orange { 
            background: var(--orange); color: white; padding: 15px 35px; border: none; border-radius: 5px; 
            cursor: pointer; font-weight: bold; font-size: 1rem; margin-top: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: 0.3s;
        }
        .btn-orange:hover { background: #b86015; transform: translateY(-2px); }

        .section-title { color: var(--navy); border-bottom: 2px solid var(--orange); padding-bottom: 10px; margin-bottom: 25px; display: flex; align-items: center; gap: 10px; }
        .img-preview { width: 100%; height: 300px; object-fit: cover; border-radius: 5px; margin-bottom: 15px; border: 1px solid #ddd; background: #eee; }
        .page-name { font-weight: bold; color: var(--navy); margin-bottom: 15px; display: block; font-size: 1.2rem; }
    </style>
</head>
<body>

<div class="admin-sidebar">
    <h3>MAXWELL ADMIN</h3>
    <p><a href="admin_dashboard.php" style="color:white; text-decoration:none;"><i class="fas fa-home"></i> Dashboard</a></p>
</div>

<div class="main-content">
    <?php if ($message): ?>
        <div id="statusMsg" class="success-msg"><i class="fas fa-check-circle"></i> <?= $message ?></div>
    <?php endif; ?>

    <h2 class="section-title"><i class="fas fa-image"></i> Global Hero Background</h2>
    <p style="color: #666; margin-bottom: 20px;">Uploading a new photo here will instantly update the hero image on <strong>ALL</strong> website pages, excluding <strong>THE HOMEPAGE</strong>.</p>
    
    <form method="POST" enctype="multipart/form-data">
        <div class="card">
            <span class="page-name">Global Website Hero Image</span>
            
            <label>Current Preview</label>
            <img src="<?= $current_img ?>" class="img-preview">
            
            <input type="hidden" name="settings[global_hero_bg]" value="<?= $current_img ?>">
            <label>Upload New Photo</label>
            <input type="file" name="global_hero_bg" accept="image/*">
            
            <br>
            <button type="submit" class="btn-orange">
                <i class="fas fa-save"></i> Save Changes to All Pages
            </button>
        </div>
    </form>
</div>

<script>
    const statusMsg = document.getElementById('statusMsg');
    if (statusMsg) {
        setTimeout(() => { statusMsg.style.display = 'none'; }, 3000);
    }
</script>

<?php include 'timeout_manager.php'; ?>

</body>
</html>