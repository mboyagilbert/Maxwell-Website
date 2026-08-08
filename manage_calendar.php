<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

// Database Connection
$conn = new mysqli("localhost", "root", "", "maxwell_db");

// --- HANDLE HEADER SETTINGS UPDATE ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_header_settings'])) {
    foreach ($_POST['settings'] as $key => $value) {
        $stmt = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
        $stmt->bind_param("sss", $key, $value, $value);
        $stmt->execute();
    }
    header("Location: manage_calendar.php?settings_success=1");
    exit();
}

// Fetch current settings
$settings = [];
$res_settings = $conn->query("SELECT * FROM site_settings");
while($s = $res_settings->fetch_assoc()) { 
    $settings[$s['setting_key']] = $s['setting_value']; 
}

// --- DYNAMIC YEAR LOGIC ---
$currentYear = date('Y');
$currentMonthNum = date('n'); 
$startYear = ($currentMonthNum <= 7) ? $currentYear - 1 : $currentYear;
$nextYear = $startYear + 1;

$monthNames = [
    "aug" => "August $startYear", "sep" => "September $startYear", "oct" => "October $startYear",
    "nov" => "November $startYear", "dec" => "December $startYear", "jan" => "January $nextYear",
    "feb" => "February $nextYear", "mar" => "March $nextYear", "apr" => "April $nextYear",
    "may" => "May $nextYear", "jun" => "June $nextYear", "jul" => "July $nextYear"
];

// Handle Form Submission for Events
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_event'])) {
    $month = $_POST['event_month'];
    $days = $_POST['event_days'];
    $title = $_POST['event_title'];
    $desc = $_POST['event_description'];

    $stmt = $conn->prepare("INSERT INTO school_calendar (event_month, event_days, event_title, event_description) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $month, $days, $title, $desc);
    $stmt->execute();
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM school_calendar WHERE id = $id");
    header("Location: manage_calendar.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reset_calendar'])) {
    $conn->query("TRUNCATE TABLE school_calendar");
    header("Location: manage_calendar.php?reset_success=1");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Calendar | Maxwell Admin</title>
    <link rel="icon" type="image/png" href="images/MAA-round-logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --navy: #002D62; --orange: #d47019; --light: #f4f7f9; --red: #c0392b; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: var(--light); margin: 0; display: flex; }
        .sidebar { width: 260px; background: #05203d; height: 100vh; color: white; padding: 20px; position: fixed; }
        .sidebar a { color: white; text-decoration: none; display: block; padding: 12px; margin-bottom: 5px; border-radius: 5px; transition: 0.3s; }
        .sidebar a:hover { background: rgba(255,255,255,0.1); }
        .main-content { margin-left: 300px; padding: 40px; width: calc(100% - 340px); }
        .card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); margin-bottom: 30px; }
        h2 { color: var(--navy); margin-top: 0; }
        h3 { color: var(--orange) !important; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 0; }
        
        /* Matching Header Grid Layout */
        .header-edit-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .header-edit-grid label { display: block; font-weight: bold; color: var(--navy); margin-bottom: 5px; font-size: 0.9rem; }
        form input, form select, form textarea { width: 100%; padding: 12px; margin: 5px 0 15px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; font-size: 1rem; }
        
        .btn { background: var(--navy); color: white; padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .btn:hover { background: #003d85; }
        .btn-save { background: var(--orange); margin-top: 10px; }
        
        .card-danger { border: 2px solid #fadbd8; background: #fdf2f2; }
        .btn-reset { background: var(--red); color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold; transition: 0.3s; }
        
        /* Table Styles */
        .month-group { margin-bottom: 10px; border: 1px solid #ddd; border-radius: 8px; overflow: hidden; }
        .month-header { background: #fff; padding: 15px 20px; cursor: pointer; display: flex; justify-content: space-between; align-items: center; border-left: 5px solid var(--navy); }
        .month-content { display: none; padding: 0 20px 15px 20px; background: white; }
        .month-group.active .month-content { display: block; }
        table { width: 100%; border-collapse: collapse; }
        table td { padding: 12px; border-bottom: 1px solid #eee; vertical-align: middle; }
        .btn-delete { color: #e74c3c; font-size: 1.1rem; }
        .btn-edit { color: #3498db; font-size: 1.1rem; margin-right: 15px; }
        .important-note { display: inline-block; background-color: #fff3e0; color: #d47019; border: 1px solid #ffe0b2; padding: 2px 8px; border-radius: 4px; font-weight: 600; font-size: 0.85rem; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h3>MAXWELL ADMIN</h3>
        <a href="admin_dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
    </div>

    <div class="main-content">
        <h1>School Calendar Management</h1>

        <?php if(isset($_GET['settings_success'])): ?>
            <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
                <i class="fas fa-check-circle"></i> Calendar page headers updated successfully!
            </div>
        <?php endif; ?>

        <div class="card">
            <h3><i class="fas fa-edit"></i> Edit Calendar Page Headers</h3>
            <form method="POST">
                <div class="header-edit-grid">
                    <div>
                        <label>Yellow Badge Text</label>
                        <input type="text" name="settings[calendar_hero_badge]" value="<?php echo htmlspecialchars($settings['calendar_hero_badge'] ?? 'MAXWELL CALENDAR'); ?>">

                        <label>Hero Title (Large)</label>
                        <input type="text" name="settings[calendar_hero_title]" value="<?php echo htmlspecialchars($settings['calendar_hero_title'] ?? 'Academic & Events'); ?>">
                        
                        <label>Hero Subtitle</label>
                        <textarea name="settings[calendar_hero_subtitle]" rows="3"><?php echo htmlspecialchars($settings['calendar_hero_subtitle'] ?? 'Stay informed and engaged with our vibrant school life.'); ?></textarea>
                    </div>
                    <div>
                        <label>Section Title (Above Table)</label>
                        <input type="text" name="settings[calendar_section_subtitle]" value="<?php echo htmlspecialchars($settings['calendar_section_subtitle'] ?? 'OUR EVENTS'); ?>">
                        
                        <label>Academic Year Text</label>
                        <input type="text" name="settings[calendar_academic_year]" value="<?php echo htmlspecialchars($settings['calendar_academic_year'] ?? 'ACADEMIC YEAR ' . "$startYear-$nextYear"); ?>">
                    </div>
                </div>
                <button type="submit" name="update_header_settings" class="btn btn-save">Save Header Changes</button>
            </form>
        </div>

        <div class="card">
            <h3>Add New Event</h3>
            <form method="POST">
                <label>Select Month & Year:</label>
                <select name="event_month" required>
                    <?php foreach($monthNames as $val => $name): ?>
                        <option value="<?php echo $val; ?>"><?php echo $name; ?></option>
                    <?php endforeach; ?>
                </select>

                <input type="text" name="event_days" placeholder="Days (e.g. 15 or 02-07)" required>
                <input type="text" name="event_title" placeholder="Event Title" required>
                <textarea name="event_description" placeholder="Description... use [brackets] for orange notes." rows="2"></textarea>
                <button type="submit" name="add_event" class="btn">Add to Calendar</button>
            </form>
        </div>

        <div class="card">
            <h3>Current Scheduled Events</h3>
            <?php
            $order = ['aug','sep','oct','nov','dec','jan','feb','mar','apr','may','jun','jul'];
            $total_events = 0;
            foreach($order as $m_slug) {
                $result = $conn->query("SELECT * FROM school_calendar WHERE event_month = '$m_slug' ORDER BY ABS(event_days) ASC");
                $count = $result->num_rows;
                $total_events += $count;
                
                if($count > 0) {
                    echo "<div class='month-group'>
                            <div class='month-header' onclick='toggleMonth(this)'>
                                <h3>{$monthNames[$m_slug]}</h3>
                                <div><span class='event-count' style='background:var(--orange); color:white; padding:2px 10px; border-radius:20px; font-size:0.8rem;'>$count Events</span> <i class='fas fa-chevron-down'></i></div>
                            </div>
                            <div class='month-content'>
                                <table>
                                    <tbody>";
                    while($row = $result->fetch_assoc()) {
                        $styled_desc = preg_replace('/\[(.*?)\]/', '<br><span class="important-note">[$1]</span>', htmlspecialchars($row['event_description']));
                        echo "<tr>
                                <td width='15%'><b style='color:var(--orange)'>{$row['event_days']}</b></td>
                                <td><strong>{$row['event_title']}</strong><br><small style='color:#666;'>$styled_desc</small></td>
                                <td width='10%'>
                                    <a href='edit_event.php?id={$row['id']}' class='btn-edit'><i class='fas fa-edit'></i></a>
                                    <a href='?delete={$row['id']}' class='btn-delete' onclick='return confirm(\"Delete event?\")'><i class='fas fa-trash'></i></a>
                                </td>
                              </tr>";
                    }
                    echo "</tbody></table></div></div>";
                }
            }
            if($total_events == 0) { echo "<p>No events found.</p>"; }
            ?>
        </div>

        <div class="card card-danger">
            <h3 style="color: var(--red);"><i class="fas fa-exclamation-triangle"></i> Danger Zone</h3>
            <form method="POST" onsubmit="return confirm('Wipe all events?');">
                <button type="submit" name="reset_calendar" class="btn-reset">Reset Calendar for New Year</button>
            </form>
        </div>
    </div>

    <script>
        function toggleMonth(header) {
            header.parentElement.classList.toggle('active');
            const icon = header.querySelector('.fa-chevron-down');
            icon.style.transform = header.parentElement.classList.contains('active') ? 'rotate(180deg)' : 'rotate(0deg)';
        }
    </script>

    <?php include 'timeout_manager.php'; ?>
</body>
</html>