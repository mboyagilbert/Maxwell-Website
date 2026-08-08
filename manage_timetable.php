<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "maxwell_db");

// --- Handle Page Header Settings Update ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_settings'])) {
    foreach ($_POST['settings'] as $key => $value) {
        $stmt = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
        $stmt->bind_param("sss", $key, $value, $value);
        $stmt->execute();
    }
    header("Location: manage_timetable.php?status=updated");
    exit();
}

// Handle Add/Edit Row
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_row'])) {
    $grade = $_POST['grade_level'];
    $time = $_POST['time_slot'];
    $min = $_POST['duration'];
    $mon = $_POST['monday'];
    $tue = $_POST['tuesday'];
    $wed = $_POST['wednesday'];
    $thu = $_POST['thursday'];
    $fri = $_POST['friday'];
    $type = $_POST['row_type'];
    $sort = intval($_POST['sort_order']);
    $id = isset($_POST['row_id']) ? intval($_POST['row_id']) : 0;

    if ($id > 0) {
        $stmt = $conn->prepare("UPDATE school_timetable SET grade_level=?, time_slot=?, duration=?, monday=?, tuesday=?, wednesday=?, thursday=?, friday=?, row_type=?, sort_order=? WHERE id=?");
        $stmt->bind_param("sssssssssii", $grade, $time, $min, $mon, $tue, $wed, $thu, $fri, $type, $sort, $id);
    } else {
        $stmt = $conn->prepare("INSERT INTO school_timetable (grade_level, time_slot, duration, monday, tuesday, wednesday, thursday, friday, row_type, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssssi", $grade, $time, $min, $mon, $tue, $wed, $thu, $fri, $type, $sort);
    }
    $stmt->execute();
    header("Location: manage_timetable.php");
    exit();
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM school_timetable WHERE id = $id");
    header("Location: manage_timetable.php");
    exit();
}

// Fetch All Settings
$settings = [];
$res = $conn->query("SELECT * FROM site_settings");
while($s = $res->fetch_assoc()) { 
    $settings[$s['setting_key']] = $s['setting_value']; 
}

$editData = null;
if (isset($_GET['edit'])) {
    $editId = intval($_GET['edit']);
    $res = $conn->query("SELECT * FROM school_timetable WHERE id = $editId");
    $editData = $res->fetch_assoc();
}

$grades = ["9" => "Grade 9", "10" => "Grade 10", "11" => "Grade 11", "12" => "Grade 12"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Timetable | Admin</title>
    <link rel="icon" type="image/png" href="images/MAA-round-logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --navy: #002D62; --orange: #d47019; --light: #f4f7f9; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--light); margin: 0; display: flex; }
        .sidebar { width: 260px; background: #05203d; height: 100vh; color: white; padding: 20px; position: fixed; }
        .sidebar a { color: white; text-decoration: none; display: block; padding: 12px; border-radius: 5px; margin-bottom: 5px; }
        .main-content { margin-left: 300px; padding: 40px; width: calc(100% - 340px); }
        .card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 12px; border: 1px solid #eee; text-align: left; font-size: 0.9rem; }
        th { background: #f8f9fa; }
        h2 { color: var(--navy); margin-top: 0; }
        h3 { color: var(--orange) !important; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 0; }
        .form-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; }
        input, select, textarea { padding: 8px; border: 1px solid #ddd; border-radius: 4px; width: 100%; box-sizing: border-box; }
        .btn { background: var(--navy); color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
        .btn-update { background: var(--orange); margin-top: 10px; }
        .btn.cancel { background: #888; text-decoration: none; font-size: 0.8rem; padding: 5px 10px; }
        .shared-row { background-color: #f0f4f8; font-weight: bold; }
        .setting-group { margin-bottom: 15px; border-bottom: 1px solid #eee; padding-bottom: 10px; }
        .setting-group label { display: block; font-weight: bold; margin-bottom: 5px; color: var(--navy); }
    </style>
</head>
<body>

<div class="sidebar">
    <h3>MAXWELL ADMIN</h3>
    <p><a href="admin_dashboard.php" style="color:white; text-decoration:none;"><i class="fas fa-home"></i> Dashboard</a></p>
</div>

<div class="main-content">
    <h1>Manage School Timetable</h1>

    <div class="card">
        <h3><i class="fas fa-edit"></i> Edit Timetable Page Headers</h3>
        <form method="POST">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="column">
                    <div class="setting-group">
                        <label>Yellow Badge Text</label>
                        <input type="text" name="settings[timetable_hero_badge]" value="<?php echo htmlspecialchars($settings['timetable_hero_badge'] ?? 'THE DAILY PATHWAY'); ?>">
                    </div>
                    <div class="setting-group">
                        <label>Hero Title (Large)</label>
                        <input type="text" name="settings[timetable_hero_title]" value="<?php echo htmlspecialchars($settings['timetable_hero_title'] ?? ''); ?>">
                    </div>
                    <div class="setting-group">
                        <label>Hero Subtitle</label>
                        <textarea name="settings[timetable_hero_subtitle]"><?php echo htmlspecialchars($settings['timetable_hero_subtitle'] ?? ''); ?></textarea>
                    </div>
                </div>
                <div class="column">
                    <div class="setting-group">
                        <label>Section Title (Above Table)</label>
                        <input type="text" name="settings[timetable_section_title]" value="<?php echo htmlspecialchars($settings['timetable_section_title'] ?? ''); ?>">
                    </div>
                    <div class="setting-group">
                        <label>Academic Year Text</label>
                        <input type="text" name="settings[timetable_academic_year]" value="<?php echo htmlspecialchars($settings['timetable_academic_year'] ?? ''); ?>">
                    </div>
                </div>
            </div>
            <button type="submit" name="update_settings" class="btn btn-update">Save Header Changes</button>
        </form>
    </div>

    <div class="card">
        <h3><?php echo $editData ? 'Edit Time Slot' : 'Add New Time Slot'; ?></h3>
        <form method="POST">
            <input type="hidden" name="row_id" value="<?php echo $editData ? $editData['id'] : '0'; ?>">
            <div class="form-grid">
                <select name="grade_level" required>
                    <?php foreach($grades as $v => $l): ?>
                        <option value="<?php echo $v; ?>" <?php if($editData && $editData['grade_level'] == $v) echo 'selected'; ?>><?php echo $l; ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="text" name="time_slot" placeholder="Time (e.g. 7:30 AM - 8:20 AM)" required value="<?php echo $editData ? $editData['time_slot'] : ''; ?>">
                <input type="text" name="duration" placeholder="Min (e.g. 50)" required value="<?php echo $editData ? $editData['duration'] : ''; ?>">
                <select name="row_type">
                    <option value="regular" <?php if($editData && $editData['row_type'] == 'regular') echo 'selected'; ?>>Regular Class</option>
                    <option value="shared" <?php if($editData && $editData['row_type'] == 'shared') echo 'selected'; ?>>Shared (Worship/Meal)</option>
                </select>
                <input type="text" name="monday" placeholder="Monday Content" value="<?php echo $editData ? $editData['monday'] : ''; ?>">
                <input type="text" name="tuesday" placeholder="Tuesday Content" value="<?php echo $editData ? $editData['tuesday'] : ''; ?>">
                <input type="text" name="wednesday" placeholder="Wednesday Content" value="<?php echo $editData ? $editData['wednesday'] : ''; ?>">
                <input type="text" name="thursday" placeholder="Thursday Content" value="<?php echo $editData ? $editData['thursday'] : ''; ?>">
                <input type="text" name="friday" placeholder="Friday Content" value="<?php echo $editData ? $editData['friday'] : ''; ?>">
                <input type="number" name="sort_order" placeholder="Sort Order" value="<?php echo $editData ? $editData['sort_order'] : '0'; ?>">
            </div>
            <br>
            <button type="submit" name="save_row" class="btn"><?php echo $editData ? 'Update Row' : 'Add Row'; ?></button>
            <?php if($editData): ?>
                <a href="manage_timetable.php" class="btn cancel">Cancel Edit</a>
            <?php endif; ?>
        </form>
    </div>

    <?php foreach($grades as $val => $label): ?>
    <div class="card">
        <h3><?php echo $label; ?> Schedule</h3>
        <table>
            <thead>
                <tr>
                    <th>Sort</th>
                    <th>Time</th>
                    <th>Mon</th>
                    <th>Tue</th>
                    <th>Wed</th>
                    <th>Thu</th>
                    <th>Fri</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $res = $conn->query("SELECT * FROM school_timetable WHERE grade_level = '$val' ORDER BY sort_order ASC, time_slot ASC");
                while($row = $res->fetch_assoc()):
                ?>
                <tr class="<?php echo ($row['row_type'] == 'shared') ? 'shared-row' : ''; ?>">
                    <td><?php echo $row['sort_order']; ?></td>
                    <td><b><?php echo $row['time_slot']; ?></b><br><small><?php echo $row['duration']; ?>m</small></td>
                    <td><?php echo $row['monday']; ?></td>
                    <td><?php echo $row['tuesday']; ?></td>
                    <td><?php echo $row['wednesday']; ?></td>
                    <td><?php echo $row['thursday']; ?></td>
                    <td><?php echo $row['friday']; ?></td>
                    <td>
                        <a href="?edit=<?php echo $row['id']; ?>" style="color:blue; margin-right:10px;"><i class="fas fa-edit"></i></a>
                        <a href="?delete=<?php echo $row['id']; ?>" style="color:red" onclick="return confirm('Delete row?')"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php endforeach; ?>
</div>

<?php include 'timeout_manager.php'; ?>

</body>
</html>