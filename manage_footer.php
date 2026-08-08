<?php 
include 'db_connect.php';
$message = "";

// Handle Delete immediately at the top to prevent headers already sent error
if (isset($_GET['delete_item'])) {
    $id = intval($_GET['delete_item']);
    $conn->query("DELETE FROM footer_links WHERE id = $id");
    header("Location: manage_footer.php?msg=deleted");
    exit();
}

function updateSetting($conn, $key, $value) {
    $stmt = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
    $stmt->bind_param("ss", $key, $value);
    $stmt->execute();
}

// --- UPDATED DYNAMIC SOCIAL MEDIA LOGIC ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    // 1. Get the current count from DB
    $res = $conn->query("SELECT setting_value FROM site_settings WHERE setting_key = 'social_count'");
    $row = $res->fetch_assoc();
    $current_socials = $row ? intval($row['setting_value']) : 4;

    // 2. Handle ADD
    if ($_POST['action'] == 'add_social') {
        $new_count = $current_socials + 1;
        updateSetting($conn, 'social_count', $new_count);
        header("Location: manage_footer.php?msg=social_added");
        exit();
    }

    // 3. Handle DELETE (Check if action starts with 'delete_social_')
    if (strpos($_POST['action'], 'delete_social_') === 0) {
        // Extract the number from the string (e.g., "delete_social_2" becomes 2)
        $idx = intval(substr($_POST['action'], 14));
        
        if ($idx > 0) {
            // Delete data for that specific slot
            $conn->query("DELETE FROM site_settings WHERE setting_key IN ('social{$idx}_url', 'social{$idx}_icon', 'social{$idx}_name')");
            
            // Shift remaining slots up to close the gap
            for ($i = $idx + 1; $i <= $current_socials; $i++) {
                $old = $i; 
                $new = $i - 1;
                foreach(['_url', '_icon', '_name'] as $suffix) {
                    $conn->query("UPDATE site_settings SET setting_key = 'social{$new}{$suffix}' WHERE setting_key = 'social{$old}{$suffix}'");
                }
            }
            
            // Reduce the total count
            $new_count = $current_socials - 1;
            updateSetting($conn, 'social_count', $new_count);
            header("Location: manage_footer.php?msg=social_deleted");
            exit();
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Update General Info, Socials, and Existing Links
    if (isset($_POST['update_footer_info'])) {
        updateSetting($conn, 'footer_description', $_POST['footer_description']);
        updateSetting($conn, 'footer_address', $_POST['footer_address']);
        updateSetting($conn, 'footer_phone', $_POST['footer_phone']);
        updateSetting($conn, 'footer_email', $_POST['footer_email']);
        updateSetting($conn, 'footer_punchline', $_POST['footer_punchline']);
        
        // Save Dynamic Social Settings
        if (isset($_POST['settings'])) {
            foreach ($_POST['settings'] as $key => $value) {
                updateSetting($conn, $key, $value);
            }
        }

        // --- NEW: Update Existing Quick Links & Services ---
        if (isset($_POST['items'])) {
            foreach ($_POST['items'] as $id => $data) {
                $label = $data['label'];
                $link = $data['link'] ?? null;
                $stmt = $conn->prepare("UPDATE footer_links SET label = ?, link = ? WHERE id = ?");
                $stmt->bind_param("ssi", $label, $link, $id);
                $stmt->execute();
            }
        }

        updateSetting($conn, 'footer_copyright', $_POST['footer_copyright']); 

        if (!empty($_FILES['footer_logo']['name'])) {
            $path = "images/footer_logo_" . time() . "_" . $_FILES['footer_logo']['name'];
            move_uploaded_file($_FILES['footer_logo']['tmp_name'], $path);
            updateSetting($conn, 'footer_logo', $path);
        }
        $message = "Footer updated successfully!";
    }

    // 2. Add New Link/Service
    if (isset($_POST['add_footer_item'])) {
        $label = $_POST['label'];
        $link = !empty($_POST['link']) ? $_POST['link'] : null;
        $section = $_POST['section'];
        $stmt = $conn->prepare("INSERT INTO footer_links (label, link, section) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $label, $link, $section);
        $stmt->execute();
        header("Location: manage_footer.php?msg=added");
        exit();
    }
}

// Fetch current values
$res = $conn->query("SELECT * FROM site_settings");
$current = [];
while($row = $res->fetch_assoc()){ $current[$row['setting_key']] = $row['setting_value']; }

$quick_links = $conn->query("SELECT * FROM footer_links WHERE section = 'quick_links' ORDER BY id ASC");
$services = $conn->query("SELECT * FROM footer_links WHERE section = 'services' ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Footer Content</title>
    <link rel="icon" type="image/png" href="images/MAA-round-logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f7f9; display: flex; margin: 0; }
        :root { --navy: #002D62; --orange: #d47019; --light: #f4f7f9; --red: #d9534f; }
        .sidebar { width: 260px; background: #05203d; color: white; min-height: 100vh; padding: 30px 20px; position: fixed; }
        .main-content { margin-left: 300px; flex: 1; padding: 40px; }
        h2 { color: var(--navy); margin-top: 0; }
        h3 { color: var(--orange) !important; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 0; }
        .admin-card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 30px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; color: #555; margin-top: 15px; }
        input, textarea, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        .btn-save { background: #d47019; color: white; border: none; padding: 12px 25px; border-radius: 6px; cursor: pointer; font-weight: 600; margin-top: 20px; }
        .item-row { display: flex; justify-content: space-between; padding: 10px; border-bottom: 1px solid #eee; align-items: center; }
        .btn-del { color: #dc3545; text-decoration: none; }
        .preview-img { height: 60px; margin-top: 10px; border: 1px solid #ddd; padding: 10px; background: #05203d; border-radius: 4px; object-fit: contain; display: block; }
        
        .alert-box {
            background: #d4edda; 
            color: #155724; 
            padding: 15px; 
            border-radius: 8px; 
            margin-bottom: 20px;
            transition: opacity 0.5s ease;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h3>MAXWELL ADMIN</h3>
    <p><a href="admin_dashboard.php" style="color:white; text-decoration:none;"><i class="fas fa-home"></i> Dashboard</a></p>
</div>

<div class="main-content">
    <h1>Manage Footer Content</h1>

    <?php 
    $displayMsg = "";
    if($message) $displayMsg = $message;
    if(isset($_GET['msg'])){
        if($_GET['msg'] == 'deleted') $displayMsg = "Item removed successfully!";
        if($_GET['msg'] == 'added') $displayMsg = "Item added successfully!";
    }
    
    if($displayMsg): ?>
        <div class="alert-box" id="success-alert">
            <?= $displayMsg ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="admin-card">
            <h3>Brand, Logo & Socials</h3>
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div>
                    <label>Footer Description</label>
                    <textarea name="footer_description" rows="4"><?= htmlspecialchars($current['footer_description'] ?? '') ?></textarea>
                    
                    <label>Copyright Text (Bottom of Page)</label>
                    <input type="text" name="footer_copyright" value="<?= htmlspecialchars($current['footer_copyright'] ?? '© ' . date("Y") . ' Maxwell Adventist Academy. All Rights Reserved.') ?>">
                </div>
                <div>
                    <label>Current Footer Logo</label>
                    <?php 
                        $displayLogo = !empty($current['footer_logo']) ? $current['footer_logo'] : ($current['header_logo'] ?? 'images/MAA-round-logo.png');
                    ?>
                    <img src="<?= $displayLogo ?>" class="preview-img" alt="Footer Logo Preview">
                    <label style="margin-top:10px;">Update Footer Logo</label>
                    <input type="file" name="footer_logo">
                    <small style="color: #666;">Leave blank to keep current logo.</small>
                </div>
            </div>
            
            <div class="card">
                <h3>Social Media Links</h3>
                <?php 
                $social_count = intval($current['social_count'] ?? 4); 
                $defaults = [
                    1 => ['name' => 'WhatsApp', 'icon' => 'fa-whatsapp', 'url' => 'whatsapp_url'],
                    2 => ['name' => 'Twitter (X)', 'icon' => 'fa-x-twitter', 'url' => 'twitter_url'],
                    3 => ['name' => 'Instagram', 'icon' => 'fa-instagram', 'url' => 'instagram_url'],
                    4 => ['name' => 'Facebook', 'icon' => 'fa-facebook-f', 'url' => 'facebook_url']
                ];
                ?>
                
                <div style="display: flex; flex-direction: column; gap: 20px;">
                    <?php for($i=1; $i<=$social_count; $i++): 
                        $name = $current["social{$i}_name"] ?? ($defaults[$i]['name'] ?? 'New Social');
                        $icon = $current["social{$i}_icon"] ?? ($defaults[$i]['icon'] ?? 'fa-link');
                        $url  = $current["social{$i}_url"]  ?? ($current[$defaults[$i]['url'] ?? ''] ?? '');
                    ?>
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr auto; gap: 15px; align-items: end; background: #f9f9f9; padding: 15px; border-radius: 8px;">
                        <div>
                            <label>Platform Name</label>
                            <input type="text" name="settings[social<?php echo $i; ?>_name]" value="<?= htmlspecialchars($name) ?>">
                        </div>
                        <div>
                            <label>Icon Class (e.g., fa-youtube)</label>
                            <input type="text" name="settings[social<?php echo $i; ?>_icon]" value="<?= htmlspecialchars($icon) ?>">
                        </div>
                        <div>
                            <label>URL</label>
                            <input type="text" name="settings[social<?php echo $i; ?>_url]" value="<?= htmlspecialchars($url) ?>">
                        </div>
                        
                        <button type="submit" name="action" value="delete_social_<?= $i ?>" onclick="return confirm('Delete this social link?')" style="background:#dc3545; color:white; border:none; padding: 10px; border-radius:4px; cursor:pointer;">
                            Delete
                        </button>
                    </div>
                    <?php endfor; ?>
                </div>

                <div style="margin-top: 20px;">
                    <button type="submit" name="action" value="add_social" style="background:#001a3d; color:white; border:none; padding:10px 20px; border-radius:4px; cursor:pointer;">+ Add Social Link</button>
                </div>
            </div>
        </div>

        <div class="admin-card">
            <h3>Contact Details</h3>
            <label>Physical Address</label>
            <textarea name="footer_address"><?= htmlspecialchars($current['footer_address'] ?? '') ?></textarea>
            
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div><label>Phone Number</label><input type="text" name="footer_phone" value="<?= htmlspecialchars($current['footer_phone'] ?? '') ?>"></div>
                <div><label>Email Address</label><input type="text" name="footer_email" value="<?= htmlspecialchars($current['footer_email'] ?? '') ?>"></div>
            </div>
        </div>

        <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 30px;">
            <div class="admin-card">
                <h3>Quick Links</h3>
                <?php while($row = $quick_links->fetch_assoc()): ?>
                    <div class="item-row" style="display: flex; gap: 10px; margin-bottom: 10px; align-items: center;">
                        <input type="text" name="items[<?= $row['id'] ?>][label]" value="<?= htmlspecialchars($row['label']) ?>" placeholder="Label" style="flex: 1;">
                        <input type="text" name="items[<?= $row['id'] ?>][link]" value="<?= htmlspecialchars($row['link']) ?>" placeholder="URL" style="flex: 1;">
                        <a href="?delete_item=<?= $row['id'] ?>" class="btn-del" onclick="return confirm('Remove link?')" style="color: #dc3545;"><i class="fas fa-trash"></i></a>
                    </div>
                <?php endwhile; ?>
            </div>

            <div class="admin-card">
                <h3>Our Services</h3>
                <?php while($row = $services->fetch_assoc()): ?>
                    <div class="item-row" style="display: flex; gap: 10px; margin-bottom: 10px; align-items: center;">
                        <input type="text" name="items[<?= $row['id'] ?>][label]" value="<?= htmlspecialchars($row['label']) ?>" placeholder="Service Name" style="flex: 2;">
                        <input type="hidden" name="items[<?= $row['id'] ?>][link]" value="<?= htmlspecialchars($row['link'] ?? '') ?>">
                        <a href="?delete_item=<?= $row['id'] ?>" class="btn-del" onclick="return confirm('Remove service?')" style="color: #dc3545;"><i class="fas fa-trash"></i></a>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>

        <div class="admin-card">
            <h3>Add New Link or Service</h3>
            <div style="display:flex; gap:10px; align-items: flex-end;">
                <div style="flex:1"><label>Label</label><input type="text" name="label"></div>
                <div style="flex:1"><label>Link (Optional)</label><input type="text" name="link" placeholder="e.g. index.php"></div>
                <div style="flex:1">
                    <label>Section</label>
                    <select name="section">
                        <option value="quick_links">Quick Links</option>
                        <option value="services">Our Services</option>
                    </select>
                </div>
                <button type="submit" name="add_footer_item" class="btn-save" style="margin-top:0; padding:10px 20px;">Add Item</button>
            </div>
        </div>

        <div class="admin-card">
            <h3>General Footer Info</h3>
            <div>
                <label>School Punchline</label>
                <input type="text" name="footer_punchline" value="<?= htmlspecialchars($current['footer_punchline'] ?? 'Engaging Minds • Building Character • Preparing for Eternity') ?>" style="width:100%;">
            </div>
            <button type="submit" name="update_footer_info" class="btn-save">Update Footer Settings</button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const alert = document.getElementById('success-alert');
        if (alert) {
            setTimeout(function() {
                alert.style.opacity = '0';
                setTimeout(function() {
                    alert.style.display = 'none';
                }, 500);
            }, 3000);
        }
    });
</script>

<?php include 'timeout_manager.php'; ?>
</body>
</html>