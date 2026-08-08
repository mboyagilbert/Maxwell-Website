<?php 
include 'db_connect.php';

$message = "";
$edit_data = null; 
$edit_sponsor = null; // New variable for editing sponsors

// --- 1. HANDLE SETTINGS UPDATE (Hero, President, CTA) ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_settings'])) {
    $fields = [
        'hero_badge', 'hero_title', 'hero_description', 
        'intro_label', 'intro_title', 'intro_description', 
        'pres_label', 'pres_title', 'pres_quote', 'pres_name', 'pres_year', 
        'sponsor_label', 'sponsor_title', 'sponsor_desc',
        'cta_title', 'cta_description', 'cta_link'
    ];
    
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            $val = $_POST[$field];
            $stmt = $conn->prepare("UPDATE asb_settings SET $field = ? WHERE id = 1");
            $stmt->bind_param("s", $val);
            $stmt->execute();
        }
    }

    if ($_FILES['pres_image']['error'] == 0) {
        $path = "images/" . time() . "_" . $_FILES['pres_image']['name'];
        if (move_uploaded_file($_FILES['pres_image']['tmp_name'], $path)) {
            $conn->query("UPDATE asb_settings SET pres_image = '$path' WHERE id = 1");
        }
    }

    $message = "General settings updated successfully!";
}

// --- 2. HANDLE ADDING/UPDATING MEMBER ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && (isset($_POST['add_member']) || isset($_POST['update_member']))) {
    $name = $_POST['m_name'];
    $role = $_POST['m_role'];
    $quals = $_POST['m_quals'];
    $skills = $_POST['m_skills'];
    $id = $_POST['member_id'] ?? null;

    if (!empty($name) && !empty($role)) {
        if (isset($_POST['update_member']) && $id) {
            $stmt = $conn->prepare("UPDATE asb_members SET name=?, role=?, qualifications=?, technical_skills=? WHERE id=?");
            $stmt->bind_param("ssssi", $name, $role, $quals, $skills, $id);
            $stmt->execute();

            if ($_FILES['m_image']['error'] == 0) {
                $img_path = "images/" . time() . "_" . $_FILES['m_image']['name'];
                move_uploaded_file($_FILES['m_image']['tmp_name'], $img_path);
                $conn->query("UPDATE asb_members SET image_path = '$img_path' WHERE id = $id");
            }
            $message = "Member updated successfully!";
        } else {
            $img_path = "";
            if ($_FILES['m_image']['error'] == 0) {
                $img_path = "images/" . time() . "_" . $_FILES['m_image']['name'];
                move_uploaded_file($_FILES['m_image']['tmp_name'], $img_path);
            }
            $stmt = $conn->prepare("INSERT INTO asb_members (name, role, qualifications, technical_skills, image_path) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $name, $role, $quals, $skills, $img_path);
            $stmt->execute();
            $message = "New member added successfully!";
        }
    }
}

// --- 3. NEW: HANDLE ADDING/UPDATING SPONSORS ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && (isset($_POST['add_sponsor']) || isset($_POST['update_sponsor']))) {
    $s_name = $_POST['s_name'];
    $s_role = $_POST['s_role'];
    $sid = $_POST['sponsor_id'] ?? null;

    if (!empty($s_name)) {
        if (isset($_POST['update_sponsor']) && $sid) {
            $stmt = $conn->prepare("UPDATE asb_sponsors SET name=?, role=? WHERE id=?");
            $stmt->bind_param("ssi", $s_name, $s_role, $sid);
            $stmt->execute();

            if ($_FILES['s_image']['error'] == 0) {
                $s_path = "images/" . time() . "_" . $_FILES['s_image']['name'];
                move_uploaded_file($_FILES['s_image']['tmp_name'], $s_path);
                $conn->query("UPDATE asb_sponsors SET image_path = '$s_path' WHERE id = $sid");
            }
        } else {
            $s_path = "";
            if ($_FILES['s_image']['error'] == 0) {
                $s_path = "images/" . time() . "_" . $_FILES['s_image']['name'];
                move_uploaded_file($_FILES['s_image']['tmp_name'], $s_path);
            }
            $stmt = $conn->prepare("INSERT INTO asb_sponsors (name, role, image_path) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $s_name, $s_role, $s_path);
            $stmt->execute();
        }
        $message = "Sponsor list updated!";
    }
}

// --- 4. HANDLE DELETION ---
if (isset($_GET['delete_member'])) {
    $id = (int)$_GET['delete_member'];
    $conn->query("DELETE FROM asb_members WHERE id = $id");
    header("Location: manage_asb.php?msg=deleted");
    exit();
}
if (isset($_GET['delete_sponsor'])) {
    $id = (int)$_GET['delete_sponsor'];
    $conn->query("DELETE FROM asb_sponsors WHERE id = $id");
    header("Location: manage_asb.php?msg=deleted");
    exit();
}

// --- 5. FETCH DATA ---
if (isset($_GET['edit_member'])) {
    $id = (int)$_GET['edit_member'];
    $edit_data = $conn->query("SELECT * FROM asb_members WHERE id = $id")->fetch_assoc();
}
if (isset($_GET['edit_sponsor'])) {
    $id = (int)$_GET['edit_sponsor'];
    $edit_sponsor = $conn->query("SELECT * FROM asb_sponsors WHERE id = $id")->fetch_assoc();
}

$asb = $conn->query("SELECT * FROM asb_settings WHERE id = 1")->fetch_assoc();
$members = $conn->query("SELECT * FROM asb_members ORDER BY id DESC");
$sponsors_list = $conn->query("SELECT * FROM asb_sponsors ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage ASB - Maxwell Admin</title>
    <link rel="icon" type="image/png" href="images/MAA-round-logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --navy: #002D62; --orange: #d47019; --light: #f4f7f9; }
        body { font-family: sans-serif; background: var(--light); margin: 0; display: flex; }
        .sidebar { width: 250px; background: #05203d; color: white; min-height: 100vh; padding: 20px; }
        .content { flex: 1; padding: 40px; }
        .card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); margin-bottom: 30px; }
        label { display: block; font-weight: bold; margin: 15px 0 5px; color: var(--navy); }
        input, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .btn-save { background: var(--orange); color: white; }
        .btn-add { background: var(--navy); color: white; }
        h2 { color: var(--navy); margin-top: 0; }
        h3 { color: var(--orange) !important; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 0; }
        .btn-edit { background: #2980b9; color: white; text-decoration: none; padding: 5px 10px; font-size: 12px; border-radius: 3px; margin-right: 5px; }
        .btn-del { background: #dc3545; color: white; text-decoration: none; padding: 5px 10px; font-size: 12px; border-radius: 3px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    </style>
</head>
<body>

<div class="sidebar">
    <h3>MAXWELL ADMIN</h3>
    <p><a href="admin_dashboard.php" style="color:white; text-decoration:none;"><i class="fas fa-home"></i> Dashboard</a></p>
</div>

<div class="content">
    <?php if($message || isset($_GET['msg'])): ?>
        <div id="status-message" style="background:#d4edda; color:#155724; padding:15px; margin-bottom:20px; border-radius:5px;">
            <?= $message ?: "Operation successful!" ?>
        </div>
    <?php endif; ?>

    <h2>Manage ASB Page</h2>

    <form method="POST" enctype="multipart/form-data">
        <div class="card">
            <h3 style="color:var(--orange)"><i class="far fa-image"></i> Hero & Introduction</h3>
            <div class="grid-2">
                <div>
                    <label>Yellow Badge Text</label>
                    <input type="text" name="hero_badge" value="<?= htmlspecialchars($asb['hero_badge'] ?? '') ?>">
                </div>
                <div>
                    <label>Hero Main Title</label>
                    <input type="text" name="hero_title" value="<?= htmlspecialchars($asb['hero_title'] ?? '') ?>">
                </div>
            </div>
            <label>Hero Description</label>
            <textarea name="hero_description" rows="3"><?= htmlspecialchars($asb['hero_description'] ?? '') ?></textarea>
            <hr style="margin:25px 0; border:0; border-top:1px dashed #ddd;">
            <div class="grid-2">
                <div>
                    <label>Intro Label (Orange)</label>
                    <input type="text" name="intro_label" value="<?= htmlspecialchars($asb['intro_label'] ?? '') ?>">
                </div>
                <div>
                    <label>Intro Title</label>
                    <input type="text" name="intro_title" value="<?= htmlspecialchars($asb['intro_title'] ?? '') ?>">
                </div>
            </div>
            <label>Intro Paragraph</label>
            <textarea name="intro_description" rows="3"><?= htmlspecialchars($asb['intro_description'] ?? '') ?></textarea>
        </div>

        <div class="card">
            <h3 style="color:var(--orange)">President's Spotlight</h3>
            <div class="grid-2">
                <div>
                    <label>President Photo</label>
                    <?php if(!empty($asb['pres_image'])): ?>
                        <img src="<?= $asb['pres_image'] ?>" style="height:80px; border-radius:5px; margin-bottom:5px; display:block;">
                    <?php endif; ?>
                    <input type="file" name="pres_image">
                    <label>President Name</label>
                    <input type="text" name="pres_name" value="<?= htmlspecialchars($asb['pres_name'] ?? '') ?>">
                </div>
                <div>
                    <label>Spotlight Title</label>
                    <input type="text" name="pres_title" value="<?= htmlspecialchars($asb['pres_title'] ?? '') ?>">
                    <label>Service Year</label>
                    <input type="text" name="pres_year" value="<?= htmlspecialchars($asb['pres_year'] ?? '') ?>">
                </div>
            </div>
            <label>President's Message / Quote</label>
            <textarea name="pres_quote"><?= htmlspecialchars($asb['pres_quote'] ?? '') ?></textarea>
        </div>

        <div class="card" id="member-form">
            <h3 style="color:var(--navy)"><?= $edit_data ? 'Edit Member' : 'Add New ASB Member' ?></h3>
            <input type="hidden" name="member_id" value="<?= $edit_data['id'] ?? '' ?>">
            <div class="grid-2">
                <div>
                    <label>Name</label>
                    <input type="text" name="m_name" value="<?= htmlspecialchars($edit_data['name'] ?? '') ?>">
                    <label>Role</label>
                    <input type="text" name="m_role" value="<?= htmlspecialchars($edit_data['role'] ?? '') ?>">
                    <label>Photo</label>
                    <input type="file" name="m_image">
                </div>
                <div>
                    <label>Qualifications</label>
                    <textarea name="m_quals"><?= htmlspecialchars($edit_data['qualifications'] ?? '') ?></textarea>
                    <label>Technical Skills</label>
                    <textarea name="m_skills"><?= htmlspecialchars($edit_data['technical_skills'] ?? '') ?></textarea>
                </div>
            </div>
            <button type="submit" name="<?= $edit_data ? 'update_member' : 'add_member' ?>" class="btn btn-add" style="margin-top:15px;">
                <i class="fas <?= $edit_data ? 'fa-check' : 'fa-user-plus' ?>"></i> <?= $edit_data ? 'Update Member' : 'Add Member' ?>
            </button>
            <?php if($edit_data): ?> <a href="manage_asb.php" class="btn" style="background:#6c757d; color:white; text-decoration:none;">Cancel</a> <?php endif; ?>

            <h3 style="margin-top:40px;">Current ASB Members</h3>
            <table>
                <thead><tr><th>Photo</th><th>Name</th><th>Role</th><th>Action</th></tr></thead>
                <tbody>
                    <?php while($row = $members->fetch_assoc()): ?>
                    <tr>
                        <td><img src="<?= $row['image_path'] ?>" width="40" height="40" style="object-fit:cover; border-radius:50%;"></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['role']) ?></td>
                        <td>
                            <a href="?edit_member=<?= $row['id'] ?>#member-form" class="btn-edit">Edit</a>
                            <a href="?delete_member=<?= $row['id'] ?>" class="btn-del" onclick="return confirm('Remove?')">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="card" id="sponsor-form">
            <h3 style="color:var(--orange)"><i class="fas fa-hands-helping"></i> ASB Sponsors Section</h3>
            <div class="grid-2">
                <div>
                    <label>Section Label</label>
                    <input type="text" name="sponsor_label" value="<?= htmlspecialchars($asb['sponsor_label'] ?? '') ?>">
                </div>
                <div>
                    <label>Section Title</label>
                    <input type="text" name="sponsor_title" value="<?= htmlspecialchars($asb['sponsor_title'] ?? '') ?>">
                </div>
            </div>
            <label>Section Description</label>
            <textarea name="sponsor_desc" rows="2"><?= htmlspecialchars($asb['sponsor_desc'] ?? '') ?></textarea>

            <div style="background:#f9f9f9; padding:20px; border-radius:8px; margin-top:20px; border:1px solid #eee;">
                <h4><?= $edit_sponsor ? 'Edit Sponsor' : 'Add New Sponsor' ?></h4>
                <input type="hidden" name="sponsor_id" value="<?= $edit_sponsor['id'] ?? '' ?>">
                <div class="grid-2">
                    <div>
                        <label>Sponsor Name</label>
                        <input type="text" name="s_name" value="<?= htmlspecialchars($edit_sponsor['name'] ?? '') ?>">
                    </div>
                    <div>
                        <label>Sponsor Role</label>
                        <input type="text" name="s_role" value="<?= htmlspecialchars($edit_sponsor['role'] ?? '') ?>">
                    </div>
                </div>
                <label>Sponsor Photo</label>
                <input type="file" name="s_image">
                <button type="submit" name="<?= $edit_sponsor ? 'update_sponsor' : 'add_sponsor' ?>" class="btn btn-save" style="margin-top:15px; background:var(--navy)">
                    <?= $edit_sponsor ? 'Update Sponsor' : 'Add Sponsor' ?>
                </button>
                <?php if($edit_sponsor): ?> <a href="manage_asb.php#sponsor-form" style="margin-left:10px;">Cancel</a> <?php endif; ?>
            </div>

            <h4 style="margin-top:30px;">Current Sponsors List</h4>
            <table>
                <thead><tr><th>Photo</th><th>Name</th><th>Role</th><th>Action</th></tr></thead>
                <tbody>
                    <?php while($srow = $sponsors_list->fetch_assoc()): ?>
                    <tr>
                        <td><img src="<?= $srow['image_path'] ?>" width="40" height="40" style="object-fit:cover; border-radius:4px;"></td>
                        <td><?= htmlspecialchars($srow['name']) ?></td>
                        <td><?= htmlspecialchars($srow['role']) ?></td>
                        <td>
                            <a href="?edit_sponsor=<?= $srow['id'] ?>#sponsor-form" class="btn-edit">Edit</a>
                            <a href="?delete_sponsor=<?= $srow['id'] ?>" class="btn-del" onclick="return confirm('Remove?')">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="card">
            <h3 style="color:var(--orange)"><i class="fas fa-bullhorn"></i> Bottom Call to Action</h3>
            <label>CTA Title</label>
            <input type="text" name="cta_title" value="<?= htmlspecialchars($asb['cta_title'] ?? '') ?>">
            <label>CTA Description</label>
            <textarea name="cta_description" rows="2"><?= htmlspecialchars($asb['cta_description'] ?? '') ?></textarea>
            <label>Button Link</label>
            <input type="text" name="cta_link" value="<?= htmlspecialchars($asb['cta_link'] ?? '') ?>">

            <div style="margin-top:25px; border-top:1px solid #eee; padding-top:20px;">
                <button type="submit" name="update_settings" class="btn btn-save">
                    <i class="fas fa-save"></i> Save All Text Settings
                </button>
            </div>
        </div>
    </form>
</div>

<?php include 'timeout_manager.php'; ?>

</body>
</html>