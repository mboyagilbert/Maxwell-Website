<?php
session_start();
include 'db_connect.php'; // Connect to the database

if(!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

// --- HEADER & TESTIMONIAL TITLES EDIT LOGIC ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_staff_header'])) {
    if(isset($_POST['settings'])){
        foreach ($_POST['settings'] as $key => $value) {
            $stmt = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
            $stmt->bind_param("sss", $key, $value, $value);
            $stmt->execute();
        }
    }
    header("Location: manage_staff.php?success=1");
    exit();
}

// Fetch Current Settings
$settings = [];
$res_settings = $conn->query("SELECT * FROM site_settings");
if($res_settings) {
    while($s = $res_settings->fetch_assoc()) { 
        $settings[$s['setting_key']] = $s['setting_value']; 
    }
}

// Fetch all staff
$query = "SELECT * FROM staff ORDER BY id DESC";
$result = $conn->query($query);

// Fetch all testimonials
$test_query = "SELECT * FROM testimonials ORDER BY id DESC";
$test_result = $conn->query($test_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Staff | Admin</title>
    <link rel="icon" type="image/png" href="images/MAA-round-logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --navy: #002D62; --orange: #d47019; --light: #f4f7f9; }
        body { font-family: sans-serif; background: #f4f7f9; display: flex; margin: 0; }
        .sidebar { width: 250px; background: #05203d; color: white; height: 100vh; position: fixed; padding: 20px; }
        .main { margin-left: 290px; padding: 40px; width: calc(100% - 340px); }
        .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; color: white; font-weight: bold; display: inline-block; }
        .btn-add { background: #27ae60; margin-bottom: 20px; }
        .btn-save { background: var(--orange); margin-top: 10px; }
        .btn-edit { background: #2980b9; font-size: 0.8rem; }
        .btn-delete { background: #c0392b; font-size: 0.8rem; }
        h2 { color: var(--navy); margin-top: 0; }
        h3 { color: var(--orange) !important; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 0; }
        
        .card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .full { grid-column: span 2; }
        label { display: block; font-weight: bold; margin-bottom: 5px; color: var(--navy); }
        input[type="text"], textarea { width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; margin-top: 20px; margin-bottom: 40px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #002D62; color: white; }
        .thumb { border-radius: 50%; object-fit: cover; width: 50px; height: 50px; }

        #success-alert { transition: opacity 0.5s ease; }
        .section-divider { border: 0; border-top: 2px solid #eee; margin: 50px 0; }
    </style>
</head>
<body>

<div class="sidebar">
    <h3>MAXWELL ADMIN</h3>
    <p><a href="admin_dashboard.php" style="color:white; text-decoration:none;"><i class="fas fa-home"></i> Dashboard</a></p>
</div>

<div class="main">
    <h1>Manage Staff Directory</h1>

    <?php if(isset($_GET['success'])): ?>
        <div id="success-alert" style="background: #d4edda; padding: 15px; border-radius: 5px; margin-bottom: 20px; color: #155724;">Updated successfully!</div>
    <?php endif; ?>

    <div class="card">
        <h3>Page Header & Hero Titles</h3>
        <form method="POST">
            <div class="grid">
                <div>
                    <label>Orange Badge Title</label>
                    <input type="text" name="settings[staff_badge]" value="<?php echo htmlspecialchars($settings['staff_badge'] ?? 'OUR DEDICATED FACULTY'); ?>">
                </div>
                <div>
                    <label>Main Hero Title</label>
                    <input type="text" name="settings[staff_hero_title]" value="<?php echo htmlspecialchars($settings['staff_hero_title'] ?? 'Staff Corner'); ?>">
                </div>
                <div class="full">
                    <label>Hero Description</label>
                    <textarea name="settings[staff_hero_desc]" rows="2"><?php echo htmlspecialchars($settings['staff_hero_desc'] ?? ''); ?></textarea>
                </div>
                <div>
                    <label>Section Small Title</label>
                    <input type="text" name="settings[staff_section_small]" value="<?php echo htmlspecialchars($settings['staff_section_small'] ?? 'OUR COMMUNITY'); ?>">
                </div>
                <div>
                    <label>Section Main Title</label>
                    <input type="text" name="settings[staff_section_main]" value="<?php echo htmlspecialchars($settings['staff_section_main'] ?? 'Meet Our Dedicated Staff Members'); ?>">
                </div>
                <div class="full">
                    <label>Section Subtitle</label>
                    <textarea name="settings[staff_section_sub]" rows="2"><?php echo htmlspecialchars($settings['staff_section_sub'] ?? ''); ?></textarea>
                </div>
            </div>
            <button type="submit" name="update_staff_header" class="btn btn-save">Save Headers</button>
        </form>
    </div>

    <hr class="section-divider">

    <h3>Staff Members List</h3>
    <a href="add_staff.php" class="btn btn-add"><i class="fas fa-plus"></i> Add New Staff Member</a>

    <table>
        <thead>
            <tr>
                <th>Photo</th>
                <th>Name</th>
                <th>Role</th>
                <th>Qualifications</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><img src="images/<?php echo $row['img']; ?>" class="thumb"></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['role']; ?></td>
                <td><?php echo substr($row['quals'], 0, 50); ?>...</td>
                <td>
                    <a href="edit_staff.php?id=<?php echo $row['id']; ?>" class="btn btn-edit">Edit</a>
                    <a href="delete_staff.php?id=<?php echo $row['id']; ?>" class="btn btn-delete" onclick="return confirm('Delete this staff member?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <hr class="section-divider">

    <div class="card">
        <h3>Testimonials Titles</h3>
        <form method="POST">
            <div class="grid">
                <div>
                    <label>Carousel Tagline (Orange)</label>
                    <input type="text" name="settings[staff_test_tagline]" value="<?php echo htmlspecialchars($settings['staff_test_tagline'] ?? 'TESTIMONIALS'); ?>">
                </div>
                <div>
                    <label>Carousel Heading (Navy)</label>
                    <input type="text" name="settings[staff_test_heading]" value="<?php echo htmlspecialchars($settings['staff_test_heading'] ?? 'Staff Stories'); ?>">
                </div>
            </div>
            <button type="submit" name="update_staff_header" class="btn btn-save">Save Testimonial Titles</button>
        </form>
    </div>

    <h3>Manage Staff Stories (Testimonials)</h3>
    <a href="add_staff_testimonial.php" class="btn btn-add" style="background: #8e44ad;"><i class="fas fa-quote-left"></i> Add New Testimonial</a>

    <table>
        <thead>
            <tr>
                <th>Photo</th>
                <th>Name</th>
                <th>Title/Class</th>
                <th>Testimonial Snippet</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if($test_result->num_rows > 0): ?>
                <?php while($t_row = $test_result->fetch_assoc()): ?>
                <tr>
                    <td><img src="images/<?php echo $t_row['img']; ?>" class="thumb"></td>
                    <td><?php echo $t_row['name']; ?></td>
                    <td><?php echo $t_row['class_info']; ?></td>
                    <td><?php echo substr($t_row['content'], 0, 60); ?>...</td>
                    <td>
                        <a href="edit_staff_testimonial.php?id=<?php echo $t_row['id']; ?>" class="btn btn-edit">Edit</a>
                        <a href="delete_staff_testimonial.php?id=<?php echo $t_row['id']; ?>" class="btn btn-delete" onclick="return confirm('Delete this testimonial?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5" style="text-align:center;">No testimonials found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const alert = document.getElementById('success-alert');
        if (alert) {
            setTimeout(function() {
                alert.style.opacity = '0';
                setTimeout(function() { alert.style.display = 'none'; }, 500);
            }, 3000);
        }
    });
</script>

<?php include 'timeout_manager.php'; ?>

</body>
</html>