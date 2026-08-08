<?php 
include 'db_connect.php';

$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Handle File Uploads first
    $target_dir = "images/";
    
    // Process Features and Deans for potential file uploads
    foreach ($_FILES as $key => $file) {
        if ($file['error'] == 0) {
            $filename = time() . "_" . basename($file["name"]);
            $target_file = $target_dir . $filename;
            if (move_uploaded_file($file["tmp_name"], $target_file)) {
                // Update the settings array so it gets saved to DB in the next loop
                $_POST['settings'][$key] = $target_file;
            }
        }
    }

    // Save all text settings and updated image paths
    foreach ($_POST['settings'] as $key => $value) {
        $stmt = $conn->prepare("UPDATE girls_dorm_settings SET meta_value = ? WHERE meta_key = ?");
        $stmt->bind_param("ss", $value, $key);
        $stmt->execute();
    }
    $message = "McKee Hall updated successfully!";
}

// Fetch from girls table
$res = $conn->query("SELECT * FROM girls_dorm_settings");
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
    <title>Manage Girls Dorm - McKee Hall</title>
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
        input, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; font-family: inherit; }
        textarea { height: 80px; resize: vertical; }
        h2 { color: var(--navy); margin-top: 0; }
        h3 { color: var(--orange) !important; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 0; }
        
        /* Fixed Button Styling */
        .btn-orange { 
            background: var(--orange); 
            color: white; 
            padding: 12px 25px; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer; 
            font-weight: bold; 
            font-size: 0.9rem; 
            width: auto; 
            display: inline-flex; 
            align-items: center; 
            gap: 8px;
            transition: 0.3s; 
        }
        .btn-orange:hover { background: #b86015; }

        .section-title { color: var(--navy); border-bottom: 2px solid var(--orange); padding-bottom: 10px; margin-bottom: 25px; display: flex; align-items: center; gap: 10px; }
        .feature-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
        .dean-row { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
        .dean-col { background: #f9f9f9; padding: 20px; border-radius: 8px; border: 1px solid #eee; }
        .img-preview { width: 100%; height: 120px; object-fit: cover; border-radius: 5px; margin-bottom: 10px; border: 1px solid #ddd; background: #eee; }
        hr { border: 0; border-top: 1px solid #eee; margin: 25px 0; }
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

    <h2 class="section-title"><i class="fas fa-venus"></i> Edit Girls Dorm Page (McKee Hall)</h2>

    <form method="POST" enctype="multipart/form-data">
        <div class="card">
            <h3 style="color: var(--navy); margin-top: 0;"><i class="fas fa-image"></i> Hero & Introduction</h3>
            <div class="feature-grid">
                <div>
                    <label>Badge Icon Text</label>
                    <input type="text" name="settings[hero_badge]" value="<?= htmlspecialchars($d['hero_badge'] ?? 'MCKEE HALL') ?>">
                </div>
                <div>
                    <label>Hero Main Title</label>
                    <input type="text" name="settings[hero_title]" value="<?= htmlspecialchars($d['hero_title'] ?? 'Growing in Grace') ?>">
                </div>
            </div>
            <label>Hero Description</label>
            <textarea name="settings[hero_desc]"><?= htmlspecialchars($d['hero_desc'] ?? '') ?></textarea>
            
            <hr>
            
            <div class="feature-grid">
                <div>
                    <label>Intro Label (Orange)</label>
                    <input type="text" name="settings[intro_label]" value="<?= htmlspecialchars($d['intro_label'] ?? 'A Sanctuary of Growth') ?>">
                </div>
                <div>
                    <label>Intro Title</label>
                    <input type="text" name="settings[intro_title]" value="<?= htmlspecialchars($d['intro_title'] ?? 'Life Inside McKee Hall') ?>">
                </div>
            </div>
            <label>Intro Paragraph</label>
            <textarea name="settings[intro_desc]"><?= htmlspecialchars($d['intro_desc'] ?? '') ?></textarea>
        </div>

        <h3 class="section-title"><i class="fas fa-list-stars"></i> Dorm Features</h3>
        <div class="feature-grid">
            <?php for($i=1; $i<=5; $i++): ?>
            <div class="card" style="margin-bottom: 0;">
                <h4 style="color: var(--orange); margin: 0;">Feature 0<?= $i ?></h4>
                <label>Current Image</label>
                <img src="<?= $d["f{$i}_img"] ?? '' ?>" class="img-preview" onerror="this.src='https://via.placeholder.com/300x120?text=No+Image'">
                <input type="hidden" name="settings[f<?= $i ?>_img]" value="<?= $d["f{$i}_img"] ?? '' ?>">
                <input type="file" name="f<?= $i ?>_img" class="mb-2">
                
                <label>Title</label>
                <input type="text" name="settings[f<?= $i ?>_title]" value="<?= htmlspecialchars($d["f{$i}_title"] ?? '') ?>">
                <label>Description</label>
                <textarea name="settings[f<?= $i ?>_desc]"><?= htmlspecialchars($d["f{$i}_desc"] ?? '') ?></textarea>
            </div>
            <?php endfor; ?>
        </div>

        <div style="margin-top: 30px;"></div>

        <div class="card">
            <h3 style="color: var(--navy); margin-top: 0;"><i class="fas fa-users"></i> Leadership Team</h3>
            <label>Section Title</label>
            <input type="text" name="settings[lead_title]" value="<?= htmlspecialchars($d['lead_title'] ?? 'The McKee Leadership Team') ?>">
            
            <hr>
            
            <div class="dean-row">
                <?php for($j=1; $j<=2; $j++): ?>
                <div class="dean-col">
                    <h4 style="color: var(--navy); margin-top: 0;">Dean <?= $j ?> (<?= $j==1 ? 'Head' : 'Assistant' ?>)</h4>
                    <label>Current Image</label>
                    <img src="<?= $d["dean{$j}_img"] ?? '' ?>" class="img-preview" style="height: 200px;" onerror="this.src='https://via.placeholder.com/200x200?text=No+Image'">
                    <input type="hidden" name="settings[dean<?= $j ?>_img]" value="<?= $d["dean{$j}_img"] ?? '' ?>">
                    <input type="file" name="dean<?= $j ?>_img" class="mb-2">
                    
                    <label>Name</label>
                    <input type="text" name="settings[dean<?= $j ?>_name]" value="<?= htmlspecialchars($d["dean{$j}_name"] ?? '') ?>">
                    <label>Quote</label>
                    <textarea name="settings[dean<?= $j ?>_quote]"><?= htmlspecialchars($d["dean{$j}_quote"] ?? '') ?></textarea>
                    <label>Email Address</label>
                    <input type="email" name="settings[dean<?= $j ?>_email]" value="<?= htmlspecialchars($d["dean{$j}_email"] ?? '') ?>">
                </div>
                <?php endfor; ?>
            </div>
        </div>

        <button type="submit" class="btn-orange">
            <i class="fas fa-save"></i> Save All Changes
        </button>
    </form>
</div>

<script>
    // Automatically hide success message after 3 seconds
    const statusMsg = document.getElementById('statusMsg');
    if (statusMsg) {
        setTimeout(() => {
            statusMsg.style.display = 'none';
        }, 3000);
    }
</script>

<?php include 'timeout_manager.php'; ?>

</body>
</html>