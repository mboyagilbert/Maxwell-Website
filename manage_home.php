<?php
session_start();
include 'db_connect.php';

if(!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

// --- UPDATED DYNAMIC EVENTS LOGIC ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $res = $conn->query("SELECT setting_value FROM site_settings WHERE setting_key = 'events_count'");
    $row = $res->fetch_assoc();
    $current_events = $row ? intval($row['setting_value']) : 3;

    // ADD NEW EVENT SLOT
    if ($_POST['action'] == 'add_event') {
        $new_count = $current_events + 1;
        $stmt = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES ('events_count', ?) ON DUPLICATE KEY UPDATE setting_value = ?");
        $stmt->bind_param("ss", $new_count, $new_count);
        $stmt->execute();
        header("Location: manage_home.php?success=New event slot added!");
        exit();
    }
    
    // DELETE SPECIFIC EVENT SLOT
    if ($_POST['action'] == 'delete_specific_event' && isset($_POST['event_index'])) {
        $index_to_delete = intval($_POST['event_index']);
        
        // 1. Delete data for the target index
        $keys_to_delete = ["event{$index_to_delete}_img", "event{$index_to_delete}_label", "event{$index_to_delete}_title", "event{$index_to_delete}_desc"];
        foreach($keys_to_delete as $key) {
            $conn->query("DELETE FROM site_settings WHERE setting_key = '$key'");
        }

        // 2. Shift subsequent cards up (renaming event3 to event2, etc.)
        for ($i = $index_to_delete + 1; $i <= $current_events; $i++) {
            $old_idx = $i;
            $new_idx = $i - 1;
            $fields = ['_img', '_label', '_title', '_desc'];
            foreach($fields as $f) {
                $conn->query("UPDATE site_settings SET setting_key = 'event{$new_idx}{$f}' WHERE setting_key = 'event{$old_idx}{$f}'");
            }
        }

        // 3. Update total count
        $new_count = $current_events - 1;
        $conn->query("UPDATE site_settings SET setting_value = '$new_count' WHERE setting_key = 'events_count'");
        
        header("Location: manage_home.php?success=Event card deleted and list reorganized.");
        exit();
    }
}
// --- END UPDATED DYNAMIC EVENTS LOGIC ---

$success = isset($_GET['success']) ? htmlspecialchars($_GET['success']) : "";

// --- NEW TESTIMONIAL LOGIC ---
// Handle Delete
if (isset($_GET['delete_testimonial'])) {
    $id = intval($_GET['delete_testimonial']);
    $stmt = $conn->prepare("DELETE FROM alumni_testimonials WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $success = "Testimonial deleted successfully!";
}

// Handle Add/Edit Testimonial
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_testimonial'])) {
    $name = $_POST['test_name'];
    $class_info = $_POST['test_class'];
    $content = $_POST['test_content'];
    $id = $_POST['testimonial_id']; // Hidden field, empty if new
    $img_path = $_POST['current_img'] ?? '';

    if (!empty($_FILES['test_img']['name'])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $file_name = "alum_" . time() . "_" . basename($_FILES["test_img"]["name"]);
        $target_file = $target_dir . $file_name;
        if (move_uploaded_file($_FILES["test_img"]["tmp_name"], $target_file)) {
            $img_path = $target_file;
        }
    }

    if (!empty($id)) {
        // Update
        $stmt = $conn->prepare("UPDATE alumni_testimonials SET name=?, class_info=?, content=?, img=? WHERE id=?");
        $stmt->bind_param("ssssi", $name, $class_info, $content, $img_path, $id);
    } else {
        // Insert
        $stmt = $conn->prepare("INSERT INTO alumni_testimonials (name, class_info, content, img) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $class_info, $content, $img_path);
    }
    $stmt->execute();
    $success = "Testimonial saved successfully!";
}
// --- END NEW LOGIC ---

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_hero'])) {
    // 1. Handle File Uploads
    $res_count = $conn->query("SELECT setting_value FROM site_settings WHERE setting_key = 'events_count'");
    $row_count = $res_count->fetch_assoc();
    $current_events_count = $row_count ? intval($row_count['setting_value']) : 3;

    $files_to_process = [
        'school_logo', 
        'hero_bg',
        'highlight1_img', 'highlight2_img', 'highlight3_img'
    ];
    
    // Add dynamic event images to the upload list
    for($j=1; $j<=$current_events_count; $j++) {
        $files_to_process[] = 'event'.$j.'_img';
    }
    
    foreach ($files_to_process as $file_key) {
        if (!empty($_FILES[$file_key]['name'])) {
            $target_dir = "uploads/";
            if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
            
            $file_name = $file_key . "_" . time() . "_" . basename($_FILES[$file_key]["name"]);
            $target_file = $target_dir . $file_name;

            if (move_uploaded_file($_FILES[$file_key]["tmp_name"], $target_file)) {
                $stmt = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
                $stmt->bind_param("sss", $file_key, $target_file, $target_file);
                $stmt->execute();
            }
        }
    }

    // 2. Handle Text Settings
    if (isset($_POST['settings'])) {
        foreach ($_POST['settings'] as $key => $value) {
            $stmt = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
            $stmt->bind_param("sss", $key, $value, $value);
            $stmt->execute();
        }
    }
    $success = "Homepage sections updated successfully!";
}

// Fetch current settings
$settings = [];
$res = $conn->query("SELECT * FROM site_settings");
while($row = $res->fetch_assoc()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

// Fetch Alumni Testimonials
$alumni_res = $conn->query("SELECT * FROM alumni_testimonials ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Homepage - Sections</title>
    <link rel="icon" type="image/png" href="images/MAA-round-logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --navy: #05203d; --orange: #ff9800; --light-bg: #f4f7f9; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--light-bg); margin: 0; display: flex; min-height: 100vh; }
        
        .admin-sidebar { width: 250px; background: var(--navy); color: white; min-height: 100vh; padding: 20px; position: fixed; left: 0; top: 0; }
        .main-content { flex: 1; padding: 40px; margin-left: 250px; width: calc(100% - 250px); box-sizing: border-box; }
        .card { background: white; padding: 35px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); width: 100%; box-sizing: border-box; margin-bottom: 30px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
        h2 { color: var(--navy); margin-top: 0; font-size: 1.8rem; }
        h3 { color: var(--orange); border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 0; }
        label { display: block; font-weight: bold; margin-bottom: 8px; color: var(--navy); margin-top: 20px; }
        input, textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; font-size: 14px; }
        .btn-save { background: var(--orange); color: white; padding: 15px 40px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; margin-top: 30px; font-size: 16px; transition: background 0.3s; }
        .btn-save:hover { background: #e68a00; }
        .success-msg { background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 5px solid #28a745; transition: opacity 1s ease-out; }
        .stat-group, .service-edit-group, .highlight-edit-group { background: #f9f9f9; padding: 20px; border-radius: 10px; border-left: 4px solid var(--navy); transition: transform 0.2s; }
        .logo-section, .image-preview-section { display: flex; align-items: center; gap: 20px; background: #f1f4f7; padding: 15px; border-radius: 8px; margin-top: 10px; }
        .logo-preview-container, .thumb-preview-container { background: var(--navy); padding: 5px; border-radius: 6px; display: flex; align-items: center; justify-content: center; min-width: 80px; }
        .logo-preview, .thumb-preview { max-height: 60px; max-width: 150px; object-fit: contain; }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: var(--navy); color: white; }
        .btn-table { padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 12px; color: white; cursor: pointer; border: none; }
        .btn-edit { background: #2980b9; }
        .btn-delete { background: #c0392b; }
        .thumb-round { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; }

        /* MODAL STYLES */
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); overflow-y: auto; }
        .modal-content { background: white; margin: 5% auto; padding: 30px; border-radius: 12px; width: 60%; box-shadow: 0 5px 30px rgba(0,0,0,0.3); }
        .modal-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee; padding-bottom: 15px; }
        .close-modal { font-size: 24px; cursor: pointer; color: #888; }
    </style>
</head>
<body>

<div class="admin-sidebar">
    <h3>MAXWELL ADMIN</h3>
    <p><a href="admin_dashboard.php" style="color:white; text-decoration:none;"><i class="fas fa-home"></i> Dashboard</a></p>
</div>

<div class="main-content">
    <h2>Edit Homepage Content</h2>

    <?php if($success) echo "<div class='success-msg' id='success-msg'>$success</div>"; ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="update_hero" value="1">
        
        <div class="card">
    <h3>1. Hero & Branding</h3>
    
    <label>Current Hero Background</label>
    <div class="hero-preview-wrapper" style="margin-bottom: 20px; border: 1px solid #ddd; padding: 10px; border-radius: 8px; background: #f9f9f9;">
        <?php if(!empty($settings['hero_bg'])): ?>
            <div class="current-image-preview" style="margin-bottom: 10px;">
                <img src="<?php echo $settings['hero_bg']; ?>" alt="Current Hero" style="width: 100%; max-height: 250px; object-fit: cover; border-radius: 4px; display: block;">
                <p style="font-size: 0.85rem; color: #666; margin-top: 5px;">File Path: <?php echo htmlspecialchars($settings['hero_bg']); ?></p>
            </div>
        <?php else: ?>
            <div style="padding: 20px; text-align: center; color: #999; border: 2px dashed #ccc;">
                No background image uploaded. Using system default.
            </div>
        <?php endif; ?>
        
        <label style="margin-top: 10px; display: block; font-weight: bold;">Upload New Image</label>
        <input type="file" name="hero_bg" accept="image/*">
    </div>

    <label>School Name</label>
    <input type="text" name="settings[school_name]" value="<?php echo htmlspecialchars($settings['school_name'] ?? 'Maxwell Adventist Academy'); ?>">
    
    <label>Motto</label>
    <input type="text" name="settings[hero_badge]" value="<?php echo htmlspecialchars($settings['hero_badge'] ?? 'EDUCATING FOR ETERNITY'); ?>">
    
    <label>Hero Subtitle</label>
    <textarea name="settings[hero_subtitle]" rows="2"><?php echo htmlspecialchars($settings['hero_subtitle'] ?? ''); ?></textarea>
    
    <label>Explore Button Text</label>
    <input type="text" name="settings[hero_cta_text]" value="<?php echo htmlspecialchars($settings['hero_cta_text'] ?? 'Click to Explore'); ?>">
    
    <hr style="margin: 30px 0; border: 0; border-top: 1px solid #eee;">
    <h3>Quick Stats</h3>
    <div class="grid">
        <?php for($i=1; $i<=4; $i++): 
            $keys = ['founded', 'teachers', 'alumni', 'countries'];
            $default_icons = ['fas fa-calendar-alt', 'fas fa-chalkboard-teacher', 'fas fa-graduation-cap', 'fas fa-globe'];
            $k = $keys[$i-1]; ?>
            <div class="stat-group">
                <label>Stat <?php echo $i; ?> Icon (FontAwesome Class)</label>
                <input type="text" name="settings[icon_<?php echo $k; ?>]" value="<?php echo htmlspecialchars($settings['icon_'.$k] ?? $default_icons[$i-1]); ?>" placeholder="e.g. fas fa-star">
                
                <label>Stat <?php echo $i; ?> Value</label>
                <input type="text" name="settings[stat_<?php echo $k; ?>]" value="<?php echo htmlspecialchars($settings['stat_'.$k] ?? ''); ?>">
                
                <label>Label</label>
                <input type="text" name="settings[label_<?php echo $k; ?>]" value="<?php echo htmlspecialchars($settings['label_'.$k] ?? ''); ?>">
            </div>
        <?php endfor; ?>
    </div>
</div>

        <div class="card">
            <h3>2. "What We Offer" Section</h3>
            <label>Tagline</label>
            <input type="text" name="settings[offer_tagline]" value="<?php echo htmlspecialchars($settings['offer_tagline'] ?? 'WHAT WE OFFER'); ?>">
            <label>Heading</label>
            <input type="text" name="settings[offer_heading]" value="<?php echo htmlspecialchars($settings['offer_heading'] ?? 'The Maxwell Experience'); ?>">
            <label>Description</label>
            <textarea name="settings[offer_description]" rows="3"><?php echo htmlspecialchars($settings['offer_description'] ?? ''); ?></textarea>
            <hr style="margin: 30px 0; border: 0; border-top: 1px solid #eee;">
            <div class="grid">
                <?php for($i=1; $i<=6; $i++): 
                    $default_icons = ['fa-door-open', 'fa-book', 'fa-home', 'fa-running', 'fa-pray', 'fa-hands-helping'];
                ?>
                <div class="service-edit-group">
                    <label>Card <?php echo $i; ?> Icon Class (e.g. fa-book)</label>
                    <input type="text" name="settings[service<?php echo $i; ?>_icon]" value="<?php echo htmlspecialchars($settings['service'.$i.'_icon'] ?? $default_icons[$i-1]); ?>">

                    <label>Card <?php echo $i; ?> Title</label>
                    <input type="text" name="settings[service<?php echo $i; ?>_title]" value="<?php echo htmlspecialchars($settings['service'.$i.'_title'] ?? ''); ?>">
                    
                    <label>Description</label>
                    <textarea name="settings[service<?php echo $i; ?>_desc]" rows="2"><?php echo htmlspecialchars($settings['service'.$i.'_desc'] ?? ''); ?></textarea>
                    
                    <label>Link URL</label>
                    <input type="text" name="settings[service<?php echo $i; ?>_link]" value="<?php echo htmlspecialchars($settings['service'.$i.'_link'] ?? 'contact.php'); ?>">
                </div>
                <?php endfor; ?>
            </div>
        </div>

        <div class="card">
            <h3>3. Campus Highlights Section</h3>
            <label>Tagline</label>
            <input type="text" name="settings[highlights_tagline]" value="<?php echo htmlspecialchars($settings['highlights_tagline'] ?? 'EXPERIENCE MORE'); ?>">
            <label>Heading</label>
            <input type="text" name="settings[highlights_heading]" value="<?php echo htmlspecialchars($settings['highlights_heading'] ?? 'Campus Highlights'); ?>">
            <div class="grid">
                <?php for($i=1; $i<=3; $i++): ?>
                <div class="highlight-edit-group">
                    <label>Highlight <?php echo $i; ?> Image</label>
                    <div class="image-preview-section">
                        <?php if(!empty($settings['highlight'.$i.'_img'])): ?>
                            <div class="thumb-preview-container"><img src="<?php echo $settings['highlight'.$i.'_img']; ?>" class="thumb-preview"></div>
                        <?php endif; ?>
                        <input type="file" name="highlight<?php echo $i; ?>_img" accept="image/*">
                    </div>
                    <label>Category</label>
                    <input type="text" name="settings[highlight<?php echo $i; ?>_cat]" value="<?php echo htmlspecialchars($settings['highlight'.$i.'_cat'] ?? ''); ?>">
                    <label>Title</label>
                    <input type="text" name="settings[highlight<?php echo $i; ?>_title]" value="<?php echo htmlspecialchars($settings['highlight'.$i.'_title'] ?? ''); ?>">
                    <label>Description</label>
                    <textarea name="settings[highlight<?php echo $i; ?>_desc]" rows="3"><?php echo htmlspecialchars($settings['highlight'.$i.'_desc'] ?? ''); ?></textarea>
                </div>
                <?php endfor; ?>
            </div>
        </div>

        <div class="card">
            <h3>4. "Why Join Maxwell?" Section</h3>
            <label>Tagline</label>
            <input type="text" name="settings[why_join_tagline]" value="<?php echo htmlspecialchars($settings['why_join_tagline'] ?? 'CHOOSE EXCELLENCE'); ?>">
            <label>Heading</label>
            <input type="text" name="settings[why_join_heading]" value="<?php echo htmlspecialchars($settings['why_join_heading'] ?? 'Why Join Maxwell?'); ?>">
            <div class="grid">
                <?php for($i=1; $i<=3; $i++): ?>
                <div class="stat-group">
                    <label>Pillar <?php echo $i; ?> Title</label>
                    <input type="text" name="settings[why_join_p<?php echo $i; ?>_title]" value="<?php echo htmlspecialchars($settings['why_join_p'.$i.'_title'] ?? ''); ?>">
                    <label>Description</label>
                    <textarea name="settings[why_join_p<?php echo $i; ?>_desc]" rows="4"><?php echo htmlspecialchars($settings['why_join_p'.$i.'_desc'] ?? ''); ?></textarea>
                    <label>Icon</label>
                    <input type="text" name="settings[why_join_p<?php echo $i; ?>_icon]" value="<?php echo htmlspecialchars($settings['why_join_p'.$i.'_icon'] ?? ''); ?>">
                </div>
                <?php endfor; ?>
            </div>
        </div>

        <div class="card">
            <h3>5. Maxwell Famous Events</h3>
            <div class="grid">
                <div>
                    <label>Tagline</label>
                    <input type="text" name="settings[events_tagline]" value="<?php echo htmlspecialchars($settings['events_tagline'] ?? 'UNFORGETTABLE MOMENTS'); ?>">
                </div>
                <div>
                    <label>Heading</label>
                    <input type="text" name="settings[events_heading]" value="<?php echo htmlspecialchars($settings['events_heading'] ?? 'Maxwell Famous Events'); ?>">
                </div>
            </div>
            
            <label>Section Subheading</label>
            <input type="text" name="settings[events_subheading]" value="<?php echo htmlspecialchars($settings['events_subheading'] ?? 'Experience the traditions that make our community unique'); ?>" style="width: 100%; margin-bottom: 20px;">

            <?php $events_count = intval($settings['events_count'] ?? 3); ?>
            <div class="grid">
                <?php for($i=1; $i<=$events_count; $i++): ?>
                <div class="highlight-edit-group" style="border: 1px solid #eee; padding: 15px; border-radius: 8px; margin-bottom: 10px; position: relative;">
                    <button type="submit" name="action" value="delete_specific_event" 
                            onclick="return confirm('Are you sure you want to delete Event <?php echo $i; ?>? This will shift other events up.')"
                            style="position: absolute; top: 10px; right: 10px; background: #dc3545; color: white; border: none; border-radius: 4px; padding: 5px 10px; cursor: pointer; font-size: 0.75rem;">
                        Delete Card
                    </button>
                    <input type="hidden" name="event_index" value="<?php echo $i; ?>" id="idx_<?php echo $i; ?>">

                    <label>Event <?php echo $i; ?> Photo</label>
                    <div class="image-preview-section">
                        <?php if(!empty($settings['event'.$i.'_img'])): ?>
                            <div class="thumb-preview-container">
                                <img src="<?php echo $settings['event'.$i.'_img']; ?>" class="thumb-preview" style="max-width: 100px; border-radius: 4px;">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="event<?php echo $i; ?>_img" accept="image/*">
                    </div>
                    
                    <label>Category (Label)</label>
                    <input type="text" name="settings[event<?php echo $i; ?>_label]" value="<?php echo htmlspecialchars($settings['event'.$i.'_label'] ?? ''); ?>" placeholder="e.g. Culture">
                    
                    <label>Title</label>
                    <input type="text" name="settings[event<?php echo $i; ?>_title]" value="<?php echo htmlspecialchars($settings['event'.$i.'_title'] ?? ''); ?>" placeholder="e.g. International Night">
                    
                    <label>Description</label>
                    <textarea name="settings[event<?php echo $i; ?>_desc]" rows="3" placeholder="Enter event details..."><?php echo htmlspecialchars($settings['event'.$i.'_desc'] ?? ''); ?></textarea>
                </div>
                <?php endfor; ?>
            </div>

            <div style="margin-top: 20px;">
                <button type="submit" name="action" value="add_event" class="btn-primary" style="background: #ff9100; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">+ Add Event Slot</button>
            </div>
        </div>

        <div class="card">
            <h3>6. Achievement Stats & Icons</h3>
            <div class="grid">
                <?php for($i=1; $i<=4; $i++): ?>
                <div class="stat-group">
                    <label>Stat <?php echo $i; ?> Number</label>
                    <input type="text" name="settings[achieve_v<?php echo $i; ?>]" value="<?php echo htmlspecialchars($settings['achieve_v'.$i] ?? ''); ?>">
                    <label>Label</label>
                    <input type="text" name="settings[achieve_l<?php echo $i; ?>]" value="<?php echo htmlspecialchars($settings['achieve_l'.$i] ?? ''); ?>">
                    <label>Icon</label>
                    <input type="text" name="settings[achieve_i<?php echo $i; ?>]" value="<?php echo htmlspecialchars($settings['achieve_i'.$i] ?? ''); ?>">
                </div>
                <?php endfor; ?>
            </div>
        </div>

        <button type="submit" class="btn-save" style="padding: 10px 25px; width: auto; margin-bottom: 50px;">Save Sections 1 - 6</button>
    </form>

    <div class="card" id="section7">
        <h3>7. Alumni Testimonials</h3>
        
        <form method="POST">
            <div class="grid">
                <div>
                    <label>Carousel Tagline (Orange)</label>
                    <input type="text" name="settings[alumni_test_tagline]" value="<?php echo htmlspecialchars($settings['alumni_test_tagline'] ?? 'TESTIMONIALS'); ?>">
                </div>
                <div>
                    <label>Carousel Heading (Navy)</label>
                    <input type="text" name="settings[alumni_test_heading]" value="<?php echo htmlspecialchars($settings['alumni_test_heading'] ?? 'Alumni Stories'); ?>">
                </div>
            </div>
            <button type="submit" name="update_hero" class="btn-save" style="padding: 10px 20px; font-size:14px;">Save Testimonial Titles</button>
        </form>

        <hr style="margin:40px 0; border:0; border-top: 1px solid #eee;">

        <h4>Add New Testimonial</h4>
        <form method="POST" enctype="multipart/form-data" style="background:#f9f9f9; padding:20px; border-radius:8px;">
            <input type="hidden" name="testimonial_id" value="">
            <div class="grid">
                <div>
                    <label>Full Name</label>
                    <input type="text" name="test_name" required>
                </div>
                <div>
                    <label>Title / Class (e.g. Class of 2018)</label>
                    <input type="text" name="test_class" required>
                </div>
            </div>
            <label>Testimonial Content</label>
            <textarea name="test_content" rows="4" required></textarea>
            <label>Photo</label>
            <input type="file" name="test_img" accept="image/*">
            <button type="submit" name="save_testimonial" class="btn-save" style="background:#27ae60; padding:10px 30px;">Add Testimonial</button>
        </form>

        <table style="margin-top:30px;">
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Class</th>
                    <th>Snippet</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $alumni_res->fetch_assoc()): ?>
                <tr id="row-<?php echo $row['id']; ?>">
                    <td><img src="<?php echo $row['img'] ?: 'images/default-user.png'; ?>" class="thumb-round" id="img-<?php echo $row['id']; ?>"></td>
                    <td id="name-<?php echo $row['id']; ?>"><?php echo $row['name']; ?></td>
                    <td id="class-<?php echo $row['id']; ?>"><?php echo $row['class_info']; ?></td>
                    <td id="content-<?php echo $row['id']; ?>"><?php echo $row['content']; ?></td>
                    <td>
                        <button type="button" class="btn-table btn-edit" onclick="openEditModal(<?php echo $row['id']; ?>)">Edit</button>
                        <a href="manage_home.php?delete_testimonial=<?php echo $row['id']; ?>#section7" class="btn-table btn-delete" onclick="return confirm('Delete this?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="editModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Testimonial</h3>
            <span class="close-modal" onclick="closeModal()">&times;</span>
        </div>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="testimonial_id" id="edit_id">
            <input type="hidden" name="current_img" id="edit_current_img">
            
            <div class="grid">
                <div>
                    <label>Full Name</label>
                    <input type="text" name="test_name" id="edit_name" required>
                </div>
                <div>
                    <label>Title / Class</label>
                    <input type="text" name="test_class" id="edit_class" required>
                </div>
            </div>
            <label>Testimonial Content</label>
            <textarea name="test_content" id="edit_content" rows="6" required></textarea>
            
            <label>Photo (Leave empty to keep current)</label>
            <input type="file" name="test_img" accept="image/*">
            <div id="edit_img_preview" style="margin-top:10px;"></div>

            <div style="margin-top:30px; display:flex; gap:10px;">
                <button type="submit" name="save_testimonial" class="btn-save" style="background:#27ae60; margin:0; padding:12px 30px;">Update Changes</button>
                <button type="button" class="btn-table" onclick="closeModal()" style="background:#7f8c8d; padding:12px 20px;">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditModal(id) {
        // Get data from table cells
        const name = document.getElementById('name-' + id).innerText;
        const classInfo = document.getElementById('class-' + id).innerText;
        const content = document.getElementById('content-' + id).innerText;
        const imgSource = document.getElementById('img-' + id).src;

        // Populate modal fields
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_class').value = classInfo;
        document.getElementById('edit_content').value = content;
        
        // Handle image path logic for hidden input
        document.getElementById('edit_current_img').value = imgSource.includes('default-user.png') ? '' : imgSource;
        document.getElementById('edit_img_preview').innerHTML = `<img src="${imgSource}" class="thumb-round" style="width:60px; height:60px;">`;

        document.getElementById('editModal').style.display = 'block';
    }

    function closeModal() {
        document.getElementById('editModal').style.display = 'none';
    }

    // Close if clicked outside
    window.onclick = function(event) {
        if (event.target == document.getElementById('editModal')) closeModal();
    }

    // Success message auto-hide
    const msg = document.getElementById('success-msg');
    if (msg) {
        setTimeout(() => {
            msg.style.opacity = '0';
            setTimeout(() => { msg.style.display = 'none'; }, 1000);
        }, 3000);
    }
</script>

<?php include 'timeout_manager.php'; ?>

</body>
</html>