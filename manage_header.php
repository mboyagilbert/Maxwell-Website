<?php 
include 'db_connect.php';
$message = "";

// Helper for site settings
function updateSetting($conn, $key, $value) {
    $stmt = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
    $stmt->bind_param("ss", $key, $value);
    $stmt->execute();
}

// --- 1. HANDLE DELETE (GET Request) ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Step A: Delete sub-pages first if this is a category
    $stmt_child = $conn->prepare("DELETE FROM navbar_menu WHERE parent_id = ?");
    $stmt_child->bind_param("i", $id);
    $stmt_child->execute();
    
    // Step B: Delete the actual item (or the category itself)
    $stmt_parent = $conn->prepare("DELETE FROM navbar_menu WHERE id = ?");
    $stmt_parent->bind_param("i", $id);
    $stmt_parent->execute();

    header("Location: manage_header.php?msg=deleted");
    exit();
}

// --- 2. HANDLE FORM SUBMISSIONS (POST Request) ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Update Identity
    if (isset($_POST['update_identity'])) {
        updateSetting($conn, 'site_name', $_POST['site_name']);
        if (!empty($_FILES['header_logo']['name'])) {
            $path = "images/logo_" . time() . "_" . $_FILES['header_logo']['name'];
            move_uploaded_file($_FILES['header_logo']['tmp_name'], $path);
            updateSetting($conn, 'header_logo', $path);
        }
        if (!empty($_FILES['favicon']['name'])) {
            $path = "images/fav_" . time() . "_" . $_FILES['favicon']['name'];
            move_uploaded_file($_FILES['favicon']['tmp_name'], $path);
            updateSetting($conn, 'favicon', $path);
        }
        $message = "Site identity updated!";
    }

    // Add New Category or Page
    if (isset($_POST['add_item'])) {
        $label = $_POST['label'];
        $link = $_POST['link'];
        $sort = intval($_POST['sort_order']);
        $parent_id = !empty($_POST['parent_id']) ? $_POST['parent_id'] : null;
        $stmt = $conn->prepare("INSERT INTO navbar_menu (label, link, parent_id, sort_order) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssii", $label, $link, $parent_id, $sort);
        $stmt->execute();
        $message = "New item added!";
    }

    // Update Existing Menu Items
    if (isset($_POST['update_menu'])) {
        foreach ($_POST['menu'] as $id => $data) {
            $sort = intval($data['sort_order']);
            $stmt = $conn->prepare("UPDATE navbar_menu SET label = ?, link = ?, sort_order = ? WHERE id = ?");
            $stmt->bind_param("ssii", $data['label'], $data['link'], $sort, $id);
            $stmt->execute();
        }
        $message = "Navigation updated successfully!";
    }
}

// Fetch Identity Settings
$settings_res = $conn->query("SELECT * FROM site_settings");
$current = [];
while($row = $settings_res->fetch_assoc()){ $current[$row['setting_key']] = $row['setting_value']; }

// Fetch Categories (Top level)
$categories = $conn->query("SELECT * FROM navbar_menu WHERE parent_id IS NULL ORDER BY sort_order ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Header & Navigation</title>
    <link rel="icon" type="image/png" href="images/MAA-round-logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f7f9; margin: 0; display: flex; }
        :root { --navy: #002D62; --orange: #d47019; --light-bg: #f4f7f9; }
        .sidebar { width: 260px; background: #05203d; color: white; min-height: 100vh; padding: 30px 20px; position: fixed; }
        .main-content { margin-left: 300px; flex: 1; padding: 40px; }
        .admin-card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 30px; }
        
        .category-group { border: 1px solid #e0e6ed; border-radius: 8px; margin-bottom: 20px; overflow: hidden; }
        .category-header { background: #f8f9fa; padding: 15px; border-bottom: 1px solid #e0e6ed; display: flex; gap: 10px; align-items: center; }
        .page-row { padding: 10px 15px 10px 50px; display: flex; gap: 10px; align-items: center; border-bottom: 1px solid #f1f1f1; }
        
        input[type="text"], input[type="number"] { padding: 8px; border: 1px solid #ddd; border-radius: 5px; }
        input[type="text"] { flex: 1; }
        .sort-input { width: 60px; text-align: center; }
        .btn-save { background: #d47019; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: 600; }
        .btn-add { background: #28a745; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer; font-size: 13px; }
        .btn-del { color: #dc3545; text-decoration: none; font-size: 18px; margin-left: 5px; }
        
        h2 { color: var(--navy); margin-top: 0; }
        h3 { color: var(--orange); border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 0; }

        .section-label { font-weight: bold; font-size: 0.85em; color: #555; display: block; margin-bottom: 5px; }
        .preview-img { max-height: 50px; display: block; margin-top: 10px; border: 1px solid #ddd; padding: 2px; border-radius: 4px; background: #eee; }

        /* Smooth fade for notification */
        #status-msg { transition: opacity 0.5s ease; }
    </style>
</head>
<body>

<div class="sidebar">
    <h3 style="margin-bottom: 40px;">MAXWELL ADMIN</h3>
    <p><a href="admin_dashboard.php" style="color:white; text-decoration:none;"><i class="fas fa-home"></i> Dashboard</a></p>
</div>

<div class="main-content">
    <h1>Manage Header & Navbar</h1>
    
    <?php if($message || (isset($_GET['msg']) && $_GET['msg'] == 'deleted')): ?>
        <div id="status-msg" style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php 
                if ($message) {
                    echo $message; 
                } elseif (isset($_GET['msg']) && $_GET['msg'] == 'deleted') {
                    echo "Item deleted successfully!";
                }
            ?>
        </div>
    <?php endif; ?>

    <div class="admin-card">
        <h3>Site Identity</h3>
        <form method="POST" enctype="multipart/form-data">
            <div style="display:grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px;">
                <div>
                    <label class="section-label">School Name</label>
                    <input type="text" name="site_name" value="<?= htmlspecialchars($current['site_name'] ?? '') ?>" style="width:100%">
                </div>
                <div>
                    <label class="section-label">Main Logo</label>
                    <input type="file" name="header_logo">
                    <?php if(!empty($current['header_logo'])): ?>
                        <img src="<?= $current['header_logo'] ?>" class="preview-img" alt="Current Logo">
                    <?php endif; ?>
                </div>
                <div>
                    <label class="section-label">Favicon</label>
                    <input type="file" name="favicon">
                    <?php if(!empty($current['favicon'])): ?>
                        <img src="<?= $current['favicon'] ?>" class="preview-img" style="height:32px;" alt="Current Favicon">
                    <?php endif; ?>
                </div>
            </div>
            <button type="submit" name="update_identity" class="btn-save" style="margin-top:20px;">Update Identity</button>
        </form>
    </div>

    <div class="admin-card">
        <h3>Navigation Structure</h3>
        <form method="POST">
            <?php while($cat = $categories->fetch_assoc()): ?>
                <div class="category-group">
                    <div class="category-header">
                        <i class="fas fa-folder-open" style="color: #d47019;"></i>
                        <input type="number" name="menu[<?= $cat['id'] ?>][sort_order]" value="<?= $cat['sort_order'] ?>" class="sort-input" title="Order">
                        <input type="text" name="menu[<?= $cat['id'] ?>][label]" value="<?= htmlspecialchars($cat['label']) ?>" placeholder="Category Name">
                        <input type="text" name="menu[<?= $cat['id'] ?>][link]" value="<?= htmlspecialchars($cat['link']) ?>" placeholder="Link (e.g. #)">
                        <a href="?delete=<?= $cat['id'] ?>" class="btn-del" onclick="return confirm('Delete this category and all its sub-pages?')"><i class="fas fa-times-circle"></i></a>
                    </div>

                    <?php 
                    $parent_id = $cat['id'];
                    $pages = $conn->query("SELECT * FROM navbar_menu WHERE parent_id = $parent_id ORDER BY sort_order ASC");
                    while($page = $pages->fetch_assoc()):
                    ?>
                        <div class="page-row">
                            <i class="fas fa-level-up-alt fa-rotate-90" style="color: #ccc;"></i>
                            <input type="number" name="menu[<?= $page['id'] ?>][sort_order]" value="<?= $page['sort_order'] ?>" class="sort-input" title="Order">
                            <input type="text" name="menu[<?= $page['id'] ?>][label]" value="<?= htmlspecialchars($page['label']) ?>">
                            <input type="text" name="menu[<?= $page['id'] ?>][link]" value="<?= htmlspecialchars($page['link']) ?>">
                            <a href="?delete=<?= $page['id'] ?>" class="btn-del" onclick="return confirm('Delete this page?')"><i class="fas fa-trash-can" style="font-size: 14px;"></i></a>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php endwhile; ?>
            
            <button type="submit" name="update_menu" class="btn-save">Save All Changes</button>
        </form>
    </div>

    <div class="admin-card">
        <h3>Add New Page or Category</h3>
        <form method="POST" style="display:flex; gap:10px; align-items: flex-end;">
            <div style="flex:1">
                <label class="section-label">Label</label>
                <input type="text" name="label" required style="width:100%">
            </div>
            <div style="flex:1">
                <label class="section-label">Link (e.g. about.php)</label>
                <input type="text" name="link" required style="width:100%">
            </div>
            <div style="width:80px">
                <label class="section-label">Order</label>
                <input type="number" name="sort_order" value="0" style="width:100%; padding:8px; border:1px solid #ddd; border-radius:5px;">
            </div>
            <div style="flex:1">
                <label class="section-label">Category</label>
                <select name="parent_id" style="width:100%; padding:9px; border:1px solid #ddd; border-radius:5px;">
                    <option value="">None (Create New Category)</option>
                    <?php 
                    $categories->data_seek(0);
                    while($cat = $categories->fetch_assoc()): ?>
                        <option value="<?= $cat['id'] ?>"><?= $cat['label'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <button type="submit" name="add_item" class="btn-add" style="height:40px;">Add Item</button>
        </form>
    </div>
</div>

<script>
    const msg = document.getElementById('status-msg');
    if (msg) {
        setTimeout(() => {
            msg.style.opacity = '0';
            setTimeout(() => {
                msg.style.display = 'none';
            }, 500);
        }, 3000);
    }
</script>

<?php include 'timeout_manager.php'; ?>

</body>
</html>