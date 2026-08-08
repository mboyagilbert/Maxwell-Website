<?php 
include 'db_connect.php';

$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $target_dir = "images/";
    
    // Process File Uploads
    foreach ($_FILES as $key => $file) {
        if ($file['error'] == 0) {
            $filename = time() . "_" . basename($file["name"]);
            $target_file = $target_dir . $filename;
            if (move_uploaded_file($file["tmp_name"], $target_file)) {
                $_POST['settings'][$key] = $target_file;
            }
        }
    }

    // Save Settings
    foreach ($_POST['settings'] as $key => $value) {
        $stmt = $conn->prepare("UPDATE cafeteria_settings SET meta_value = ? WHERE meta_key = ?");
        $stmt->bind_param("ss", $value, $key);
        $stmt->execute();
    }
    $message = "Cafeteria content updated successfully!";
}

// Fetch current data
$res = $conn->query("SELECT * FROM cafeteria_settings");
$d = [];
if ($res) {
    while($row = $res->fetch_assoc()) { 
        $d[$row['meta_key']] = $row['meta_value']; 
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Cafeteria - Maxwell</title>
    <link rel="icon" type="image/png" href="images/MAA-round-logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --navy: #002D62; --orange: #d47019; --light-bg: #f4f7f9; }
        body { font-family: sans-serif; background: var(--light-bg); margin: 0; display: flex; }
        .admin-sidebar { width: 250px; background: #05203d; color: white; min-height: 100vh; padding: 20px; }
        .main-content { flex: 1; padding: 40px; overflow-y: auto; max-height: 100vh; }
        .card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .success-msg { background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #c3e6cb; }
        label { display: block; font-weight: bold; margin: 15px 0 5px; color: var(--navy); }
        input, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        textarea { height: 80px; }
        h2 { color: var(--navy); margin-top: 0; }
        h3 { color: var(--orange) !important; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 0; }
        .btn-save { background: var(--orange); color: white; padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .img-preview { width: 100%; height: 150px; object-fit: cover; border-radius: 8px; margin-bottom: 10px; background: #eee; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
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

    <h2 style="color: var(--navy); border-bottom: 2px solid var(--orange); padding-bottom: 10px;">
        <i class="fas fa-utensils"></i> Manage Cafeteria Page
    </h2>

    <form method="POST" enctype="multipart/form-data">
        <div class="card">
            <h3><i class="fas fa-image"></i> Hero & Introduction</h3>
            <div class="grid-2">
                <div>
                    <label>Yellow Badge Text</label>
                    <input type="text" name="settings[hero_badge]" value="<?= htmlspecialchars($d['hero_badge'] ?? '') ?>">
                </div>
                <div>
                    <label>Hero Main Title</label>
                    <input type="text" name="settings[hero_title]" value="<?= htmlspecialchars($d['hero_title'] ?? '') ?>">
                </div>
            </div>
            
            <label>Hero Description</label>
            <textarea name="settings[hero_desc]"><?= htmlspecialchars($d['hero_desc'] ?? '') ?></textarea>
            
            <div style="margin-top: 20px; border-top: 1px dashed #ddd; padding-top: 10px;">
                <div class="grid-2">
                    <div>
                        <label>Intro Label (Orange)</label>
                        <input type="text" name="settings[intro_label]" value="<?= htmlspecialchars($d['intro_label'] ?? '') ?>">
                    </div>
                    <div>
                        <label>Intro Title</label>
                        <input type="text" name="settings[intro_title]" value="<?= htmlspecialchars($d['intro_title'] ?? '') ?>">
                    </div>
                </div>
                <label>Intro Paragraph</label>
                <textarea name="settings[intro_desc]"><?= htmlspecialchars($d['intro_desc'] ?? '') ?></textarea>
            </div>
        </div>

        <h3>Dining Experience Features</h3>
        <div class="grid-2">
            <?php for($i=1; $i<=4; $i++): ?>
            <div class="card">
                <h4 style="margin:0; color:var(--orange)">Feature 0<?= $i ?></h4>
                <label>Image</label>
                <img src="<?= $d["f{$i}_img"] ?? '' ?>" class="img-preview" onerror="this.src='https://via.placeholder.com/300x150'">
                <input type="file" name="f<?= $i ?>_img">
                <input type="hidden" name="settings[f<?= $i ?>_img]" value="<?= $d["f{$i}_img"] ?? '' ?>">
                
                <label>Title</label>
                <input type="text" name="settings[f<?= $i ?>_title]" value="<?= htmlspecialchars($d["f{$i}_title"] ?? '') ?>">
                <label>Description</label>
                <textarea name="settings[f<?= $i ?>_desc]"><?= htmlspecialchars($d["f{$i}_desc"] ?? '') ?></textarea>
            </div>
            <?php endfor; ?>
        </div>

        <div class="card">
            <h3 style="color: var(--navy);"><i class="fas fa-users-cog"></i> Catering Team Section</h3>
            <div class="grid-2">
                <div>
                    <label>Section Orange Label</label>
                    <input type="text" name="settings[team_label]" value="<?= htmlspecialchars($d['team_label'] ?? 'Behind the Scenes') ?>">
                </div>
                <div>
                    <label>Section Main Title</label>
                    <input type="text" name="settings[team_title]" value="<?= htmlspecialchars($d['team_title'] ?? '') ?>">
                </div>
            </div>
            <label>Description</label>
            <textarea name="settings[team_desc]"><?= htmlspecialchars($d['team_desc'] ?? '') ?></textarea>
            
            <label>Team Group Photo</label>
            <img src="<?= $d['team_img'] ?? '' ?>" style="width: 100%; max-height: 300px; object-fit: cover; border-radius: 10px; margin-bottom: 10px;">
            <input type="file" name="team_img">
            <input type="hidden" name="settings[team_img]" value="<?= $d['team_img'] ?? '' ?>">
        </div>

        <button type="submit" class="btn-save"><i class="fas fa-save"></i> Save All Changes</button>
    </form>
</div>

<script>
    const statusMsg = document.getElementById('statusMsg');
    if (statusMsg) {
        setTimeout(() => {
            statusMsg.style.transition = 'opacity 0.5s ease';
            statusMsg.style.opacity = '0';
            setTimeout(() => statusMsg.style.display = 'none', 500);
        }, 3000);
    }
</script>

<?php include 'timeout_manager.php'; ?>

</body>
</html>