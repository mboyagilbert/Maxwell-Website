<?php
session_start();
include 'db_connect.php';

if(!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

// 1. Handle Text/Header Updates (Works for all settings)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_text'])) {
    foreach ($_POST['settings'] as $key => $value) {
        $stmt = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) 
                                ON DUPLICATE KEY UPDATE setting_value = ?");
        $stmt->bind_param("sss", $key, $value, $value);
        $stmt->execute();
    }
    $success = "All gallery settings updated successfully!";
}

// 2. Handle Photo Uploads
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['upload_photo'])) {
    $title = mysqli_real_escape_string($conn, $_POST['photo_title']);
    $desc = mysqli_real_escape_string($conn, $_POST['photo_desc']);
    $cat = $_POST['category']; 
    $featured = isset($_POST['is_featured']) ? 1 : 0;

    $target_dir = "images/";
    $file_extension = pathinfo($_FILES["photo_file"]["name"], PATHINFO_EXTENSION);
    $file_name = time() . "_" . uniqid() . "." . $file_extension;
    $target_file = $target_dir . $file_name;

    if (move_uploaded_file($_FILES["photo_file"]["tmp_name"], $target_file)) {
        $stmt = $conn->prepare("INSERT INTO gallery (image_path, title, description, category, is_featured) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssi", $target_file, $title, $desc, $cat, $featured);
        $stmt->execute();
        $success = "New photo added to $cat successfully!";
    }
}

// Handle Photo Edits
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_photo'])) {
    $id = intval($_POST['photo_id']);
    $title = mysqli_real_escape_string($conn, $_POST['edit_title']);
    $desc = mysqli_real_escape_string($conn, $_POST['edit_desc']);
    $cat = $_POST['edit_category'];
    $featured = isset($_POST['edit_featured']) ? 1 : 0;

    if (!empty($_FILES["edit_file"]["name"])) {
        $target_dir = "images/";
        $file_name = time() . "_" . uniqid() . "." . pathinfo($_FILES["edit_file"]["name"], PATHINFO_EXTENSION);
        $target_file = $target_dir . $file_name;
        
        if (move_uploaded_file($_FILES["edit_file"]["tmp_name"], $target_file)) {
            $old = $conn->query("SELECT image_path FROM gallery WHERE id=$id")->fetch_assoc();
            if(file_exists($old['image_path'] ?? '')) unlink($old['image_path']);
            $conn->query("UPDATE gallery SET image_path='$target_file' WHERE id=$id");
        }
    }

    $stmt = $conn->prepare("UPDATE gallery SET title=?, description=?, category=?, is_featured=? WHERE id=?");
    $stmt->bind_param("sssii", $title, $desc, $cat, $featured, $id);
    $stmt->execute();
    $success = "Photo details updated successfully!";
}

// 3. Handle Deletion
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $res = $conn->query("SELECT image_path FROM gallery WHERE id = $id");
    if($row = $res->fetch_assoc()) {
        if(file_exists($row['image_path'])) unlink($row['image_path']);
        $conn->query("DELETE FROM gallery WHERE id = $id");
        $success = "Photo removed from gallery.";
    }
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
    <title>Manage Gallery</title>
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
        input, textarea, select { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; font-size: 14px; }
        .btn-save { background: var(--orange); color: white; padding: 15px 30px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; font-size: 16px; transition: 0.3s; margin-top: 20px; }
        .btn-save:hover { background: #b55d14; transform: translateY(-2px); }
        .success-msg { background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        h2 { color: var(--navy); margin-top: 0; }
        h3 { color: var(--orange) !important; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 0; }
        .photo-preview { width: 80px; height: 50px; object-fit: cover; border-radius: 4px; }
        .table-manage { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .table-manage th { text-align: left; background: #f8f9fa; padding: 12px; color: var(--navy); }
        .table-manage td { padding: 12px; border-bottom: 1px solid #eee; }
        .badge-cat { background: #e9ecef; padding: 4px 8px; border-radius: 4px; font-size: 12px; }
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); }
        .modal-content { background: white; margin: 5% auto; padding: 20px; width: 50%; border-radius: 12px; }
    </style>
</head>
<body>

<div class="admin-sidebar">
    <h3>MAXWELL ADMIN</h3>
    <p><a href="admin_dashboard.php" style="color:white; text-decoration:none;"><i class="fas fa-home"></i> Dashboard</a></p>
</div>

<div class="main-content">
    <h2>Gallery Management System</h2>

    <?php if(isset($success)) echo "<div class='success-msg' id='success-alert'>$success</div>"; ?>

    <form method="POST" id="settingsForm">
        <div class="card">
            <h3>1. Hero Section & Titles</h3>
            <div class="section-grid">
                <div>
                    <label>Orange Badge Title</label>
                    <input type="text" name="settings[gal_badge]" value="<?php echo htmlspecialchars($settings['gal_badge'] ?? 'OUR MEMORIES CAPTURED'); ?>">
                </div>
                <div>
                    <label>Main Hero Title</label>
                    <input type="text" name="settings[gal_hero_title]" value="<?php echo htmlspecialchars($settings['gal_hero_title'] ?? 'Maxwell through the Lens'); ?>">
                </div>
            </div>
            <label>Hero Description</label>
            <textarea name="settings[gal_hero_desc]" rows="2"><?php echo htmlspecialchars($settings['gal_hero_desc'] ?? 'Excellence isn\'t just taught; it’s lived...'); ?></textarea>
            
            <div class="section-grid" style="margin-top: 10px;">
                <div>
                    <label>Small Label (Orange)</label>
                    <input type="text" name="settings[gal_visual_label]" value="<?php echo htmlspecialchars($settings['gal_visual_label'] ?? 'Visual Legacy'); ?>">
                </div>
                <div>
                    <label>Section Title</label>
                    <input type="text" name="settings[gal_section_title]" value="<?php echo htmlspecialchars($settings['gal_section_title'] ?? 'Explore Our Memories'); ?>">
                </div>
            </div>
        </div>
    </form>

    <div class="card">
        <h3>2. Upload New Memory</h3>
        <form method="POST" enctype="multipart/form-data">
            <div class="section-grid">
                <div>
                    <label>Photo Title</label>
                    <input type="text" name="photo_title" placeholder="e.g. Sabbath Morning" required>
                </div>
                <div>
                    <label>Category</label>
                    <select name="category" required>
                        <option value="Maxwell Life">Maxwell Life</option>
                        <option value="Mission Trips">Mission Trips</option>
                        <option value="School Events">School Events</option>
                        <option value="Camping & Trips">Camping & Trips</option>
                    </select>
                </div>
            </div>
            <label>Description</label>
            <textarea name="photo_desc" rows="2" placeholder="Tell the story behind this photo..."></textarea>
            
            <div class="section-grid" style="align-items: center;">
                <div>
                    <label>Select Image</label>
                    <input type="file" name="photo_file" accept="image/*" required>
                </div>
                <div style="padding-top: 35px;">
                    <label style="display: inline-flex; align-items: center; cursor: pointer;">
                        <input type="checkbox" name="is_featured" style="width: 20px; margin-right: 10px;">
                        <span>Show in \"All Photos\" (Main Grid)</span>
                    </label>
                </div>
            </div>
            <button type="submit" name="upload_photo" class="btn-save">Add to Gallery</button>
        </form>
    </div>

    <div class="card">
        <h3>3. Existing Gallery Items</h3>
        <table class="table-manage">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Details</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $res = $conn->query("SELECT * FROM gallery ORDER BY id DESC");
                while($row = $res->fetch_assoc()):
                ?>
                <tr>
                    <td><img src="<?php echo $row['image_path']; ?>" class="photo-preview"></td>
                    <td>
                        <strong><?php echo $row['title']; ?></strong><br>
                        <small style="color: #666;"><?php echo substr($row['description'], 0, 50); ?>...</small>
                    </td>
                    <td><span class="badge-cat"><?php echo $row['category']; ?></span></td>
                    <td><?php echo $row['is_featured'] ? '<i class="fas fa-star" style="color: #f1c40f;"></i> Featured' : 'Standard'; ?></td>
                    <td>
                        <a href="javascript:void(0)" onclick='openEditModal(<?php echo json_encode($row); ?>)' style="color: #3498db; margin-right: 10px;"><i class="fas fa-edit"></i></a>
                        <a href="?delete_id=<?php echo $row['id']; ?>" style="color: #e74c3c;" onclick="return confirm('Remove this photo permanently?')"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <div class="card">
        <h3>4. Bottom "Ready" Section Settings</h3>
        <div class="section-grid">
            <div>
                <label>Orange Label</label>
                <input type="text" form="settingsForm" name="settings[gal_ready_label]" value="<?php echo htmlspecialchars($settings['gal_ready_label'] ?? 'JOIN OUR COMMUNITY'); ?>">
            </div>
            <div>
                <label>Main Title</label>
                <input type="text" form="settingsForm" name="settings[gal_ready_title]" value="<?php echo htmlspecialchars($settings['gal_ready_title'] ?? 'Ready to Experience Maxwell Academy?'); ?>">
            </div>
        </div>
        <label>Description Paragraph</label>
        <textarea form="settingsForm" name="settings[gal_ready_desc]" rows="3"><?php echo htmlspecialchars($settings['gal_ready_desc'] ?? 'Whether you are a prospective student, a parent, or an alum, there is always a place for you in our growing family.'); ?></textarea>
        
        <div class="section-grid">
            <div>
                <label>Button Text</label>
                <input type="text" form="settingsForm" name="settings[gal_ready_btn_text]" value="<?php echo htmlspecialchars($settings['gal_ready_btn_text'] ?? 'Plan Your Visit'); ?>">
            </div>
            <div>
                <label>Button Link (URL)</label>
                <input type="text" form="settingsForm" name="settings[gal_ready_btn_link]" value="<?php echo htmlspecialchars($settings['gal_ready_btn_link'] ?? 'contact.php'); ?>">
            </div>
        </div>
        
        <button type="submit" form="settingsForm" name="update_text" class="btn-save">Save All Changes</button>
    </div>
</div>

<div id="editModal" class="modal">
    <div class="modal-content">
        <h3>Edit Memory</h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="photo_id" id="edit_id">
            <div class="section-grid">
                <div>
                    <label>Title</label>
                    <input type="text" name="edit_title" id="edit_title" required>
                </div>
                <div>
                    <label>Category</label>
                    <select name="edit_category" id="edit_category" required>
                        <option value="Maxwell Life">Maxwell Life</option>
                        <option value="Mission Trips">Mission Trips</option>
                        <option value="School Events">School Events</option>
                        <option value="Camping & Trips">Camping & Trips</option>
                    </select>
                </div>
            </div>
            <label>Description</label>
            <textarea name="edit_desc" id="edit_desc" rows="3"></textarea>
            <label>Replace Image (Leave blank to keep current)</label>
            <input type="file" name="edit_file" accept="image/*">
            <label style="display: flex; align-items: center; margin-top:15px;">
                <input type="checkbox" name="edit_featured" id="edit_featured" style="width:20px; margin-right:10px;">
                <span>Featured in Main Grid</span>
            </label>
            <div style="text-align: right;">
                <button type="button" onclick="closeModal()" style="background:#ccc; padding:10px 20px; border:none; border-radius:8px; cursor:pointer;">Cancel</button>
                <button type="submit" name="edit_photo" class="btn-save" style="margin-top:0; padding:10px 20px;">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditModal(data) {
        document.getElementById('edit_id').value = data.id;
        document.getElementById('edit_title').value = data.title;
        document.getElementById('edit_desc').value = data.description;
        document.getElementById('edit_category').value = data.category;
        document.getElementById('edit_featured').checked = data.is_featured == 1;
        document.getElementById('editModal').style.display = 'block';
    }
    function closeModal() { document.getElementById('editModal').style.display = 'none'; }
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