<?php
session_start();
include 'db_connect.php';

if(!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

$success = "";

// 1. Handle Global Settings (Titles, Stats, Journey Section, and Chapters)
if (isset($_POST['update_settings'])) {
    foreach ($_POST['settings'] as $key => $value) {
        $stmt = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
        $stmt->bind_param("sss", $key, $value, $value);
        $stmt->execute();
    }
    
    // Handle "Our Journey" Image Upload
    if (!empty($_FILES['journey_img']['name'])) {
        $imgName = time() . "_" . $_FILES['journey_img']['name'];
        if(move_uploaded_file($_FILES['journey_img']['tmp_name'], "images/".$imgName)) {
            $key = 'alumni_journey_img';
            $stmt = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
            $stmt->bind_param("sss", $key, $imgName, $imgName);
            $stmt->execute();
        }
    }
    $success = "General sections updated!";
}

// 2. Handle Deleting an Alumni
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM alumni WHERE id = $id");
    header("Location: manage_alumni.php?deleted=1");
    exit();
}

// Fetch Settings
$settings = [];
$res = $conn->query("SELECT * FROM site_settings");
while($row = $res->fetch_assoc()) { $settings[$row['setting_key']] = $row['setting_value']; }

// Fetch Alumni List - UPDATED COLUMN NAMES TO MATCH YOUR DATABASE
$alumni_res = $conn->query("SELECT * FROM alumni ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Alumni Legacy</title>
    <link rel="icon" type="image/png" href="images/MAA-round-logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --navy: #002D62; --orange: #d47019; --light-bg: #f4f7f9; }
        body { font-family: sans-serif; background: var(--light-bg); margin: 0; display: flex; }
        .admin-sidebar { width: 250px; background: #05203d; color: white; min-height: 100vh; padding: 20px; }
        .main-content { flex: 1; padding: 40px; }
        .card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .success-msg { background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        .section-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        label { display: block; font-weight: bold; margin: 15px 0 5px; color: var(--navy); }
        input, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn-orange { background: var(--orange); color: white; padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
        h2 { color: var(--navy); margin-top: 0; }
        h3 { color: var(--orange) !important; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 0; }
        
        .spotlight-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; margin-top: 20px; }
        .alum-manage-card { border: 1px solid #eee; border-radius: 8px; overflow: hidden; background: #fff; transition: 0.3s; position: relative; }
        .alum-manage-card:hover { transform: translateY(-5px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .alum-img { width: 100%; height: 200px; object-fit: cover; background: #eee; }
        .alum-details { padding: 15px; }
        .alum-details h4 { margin: 0 0 5px; color: var(--navy); }
        .alum-details p { margin: 0; font-size: 0.9em; color: #666; }
        .alum-actions { padding: 10px 15px; background: #f9f9f9; border-top: 1px solid #eee; display: flex; justify-content: space-between; }
        
        hr { border: 0; border-top: 1px solid #eee; margin: 25px 0; }
    </style>
</head>
<body>

<div class="admin-sidebar">
    <h3>MAXWELL ADMIN</h3>
    <p><a href="admin_dashboard.php" style="color:white; text-decoration:none;"><i class="fas fa-home"></i> Dashboard</a></p>
</div>

<div class="main-content">
    <h2>Alumni Page Content Manager</h2>
    
    <?php if($success || isset($_GET['deleted'])): ?>
        <div class="success-msg" id="success-alert">Action completed successfully!</div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="card">
            <h3>1. Hero & Header Content</h3>
            <label>Hero Badge Text (Yellow Box)</label>
            <input type="text" name="settings[alumni_hero_badge]" value="<?php echo $settings['alumni_hero_badge'] ?? 'THE MAXWELL LEGACY'; ?>">
            
            <label>Hero Main Title</label>
            <input type="text" name="settings[alumni_hero_h1]" value="<?php echo $settings['alumni_hero_h1'] ?? 'Always Part of Maxwell'; ?>">
            
            <label>Hero Paragraph</label>
            <textarea name="settings[alumni_hero_p]"><?php echo $settings['alumni_hero_p'] ?? ''; ?></textarea>

            <hr>

            <h3>2. Statistics Bar & Legacy Intro</h3>

            <label style="margin-top: 25px;">Legacy Section - Orange Label</label>
            <input type="text" name="settings[alumni_legacy_label]" value="<?php echo $settings['alumni_legacy_label'] ?? 'Maxwell Community'; ?>">

            <label>Legacy Section - Main Title</label>
            <input type="text" name="settings[alumni_legacy_h2]" value="<?php echo $settings['alumni_legacy_h2'] ?? 'A Legacy of Excellence'; ?>">

            <label>Legacy Section - Description</label>
            <textarea name="settings[alumni_legacy_p]"><?php echo $settings['alumni_legacy_p'] ?? 'Our alumni are the heartbeat of Maxwell Academy. Discover the impact our graduates are making around the globe.'; ?></textarea>

            <div class="section-grid">
                <div>
                    <label>Years of Excellence</label>
                    <input type="text" name="settings[alumni_stat_years]" value="<?php echo $settings['alumni_stat_years'] ?? '75+'; ?>">
                </div>
                <div>
                    <label>Countries</label>
                    <input type="text" name="settings[alumni_stat_countries]" value="<?php echo $settings['alumni_stat_countries'] ?? '40+'; ?>">
                </div>
                <div>
                    <label>Total Alumni</label>
                    <input type="text" name="settings[alumni_stat_total]" value="<?php echo $settings['alumni_stat_total'] ?? '2,500+'; ?>">
                </div>
            </div>
            
            <br><br>
            <button type="submit" name="update_settings" class="btn-orange">Save Hero & Stats</button>
        </div>

        <div class="card">
            <h3>3. "Our Journey Together" Section</h3>
            <label>Main Heading</label>
            <input type="text" name="settings[alumni_journey_h2]" value="<?php echo $settings['alumni_journey_h2'] ?? 'A Legacy Written in Lives'; ?>">
            <label>Content Paragraph</label>
            <textarea name="settings[alumni_journey_p]" rows="4"><?php echo $settings['alumni_journey_p'] ?? ''; ?></textarea>
            <label>Feature Image</label>
            <input type="file" name="journey_img" accept="image/*">
            <small>Current: <?php echo $settings['alumni_journey_img'] ?? 'Default'; ?></small>
            <br><br>
            <button type="submit" name="update_settings" class="btn-orange">Update General Content</button>
        </div>

        <div class="card">
            <h3>4. Spotlight Section Headers</h3>
            <label>Spotlight Orange Label</label>
            <input type="text" name="settings[alumni_spotlight_label]" value="<?php echo $settings['alumni_spotlight_label'] ?? 'Alumni Spotlight'; ?>">
            
            <label>Spotlight Navy Title</label>
            <input type="text" name="settings[alumni_spotlight_h2]" value="<?php echo $settings['alumni_spotlight_h2'] ?? 'Global Leaders in Action'; ?>">
            
            <br><br>
            <button type="submit" name="update_settings" class="btn-orange">Update Spotlight Headers</button>
        </div>
    </form>

    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <h3>5. Alumni Spotlight Profiles</h3>
            <a href="add_alumni.php" class="btn-orange" style="text-decoration:none;">+ Add New Alum</a>
        </div>
        
        <div class="spotlight-grid">
            <?php while($row = $alumni_res->fetch_assoc()): ?>
            <div class="alum-manage-card">
                <img src="images/<?php echo $row['img']; ?>" class="alum-img" alt="Profile">
                <div class="alum-details">
                    <h4><?php echo $row['name']; ?></h4>
                    <p><strong><?php echo $row['graduation_year']; ?></strong></p>
                    <p><?php echo $row['current_profession']; ?></p>
                </div>
                <div class="alum-actions">
                    <a href="edit_alumni.php?id=<?php echo $row['id']; ?>" style="color:var(--navy); text-decoration:none;"><i class="fas fa-edit"></i> Edit</a>
                    <a href="manage_alumni.php?delete=<?php echo $row['id']; ?>" style="color:red; text-decoration:none;" onclick="return confirm('Delete this profile?')"><i class="fas fa-trash"></i> Delete</a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <form method="POST">
        <div class="card">
            <h3>6. Global Reach (Chapters Section)</h3>
            <label>Chapters Orange Label</label>
            <input type="text" name="settings[alumni_reach_label]" value="<?php echo $settings['alumni_reach_label'] ?? 'Global Reach'; ?>">
            
            <label>Chapters Navy Title</label>
            <input type="text" name="settings[alumni_reach_h2]" value="<?php echo $settings['alumni_reach_h2'] ?? 'Find a Chapter Near You'; ?>">
            
            <hr>
            
            <div class="section-grid">
                <div>
                    <label>North America Description</label>
                    <textarea name="settings[chapter_na_p]"><?php echo $settings['chapter_na_p'] ?? 'Connecting Maxwellites across the US and Canada.'; ?></textarea>
                </div>
                <div>
                    <label>Europe Description</label>
                    <textarea name="settings[chapter_eu_p]"><?php echo $settings['chapter_eu_p'] ?? 'A growing community in the UK and European Union.'; ?></textarea>
                </div>
                <div>
                    <label>Africa Description</label>
                    <textarea name="settings[chapter_af_p]"><?php echo $settings['chapter_af_p'] ?? 'Our largest home-based network in Nairobi & beyond.'; ?></textarea>
                </div>
                <div>
                    <label>Asia-Pacific Description</label>
                    <textarea name="settings[chapter_ap_p]"><?php echo $settings['chapter_ap_p'] ?? 'Spreading the Maxwell spirit across the East.'; ?></textarea>
                </div>
            </div>

            <br><br>
            <button type="submit" name="update_settings" class="btn-orange">Update Chapter Content</button>
        </div>

        <div class="card" style="margin-top: 30px; border-top: 4px solid var(--orange);">
            <h3>7. Alumni Registration Call-to-Action</h3>
            <p style="color: #666; font-size: 0.9rem; margin-bottom: 20px;">
                This section controls the dark navy box at the bottom of the alumni page where users are invited to register.
            </p>

            <label>Section Heading</label>
            <input type="text" name="settings[alumni_notice_h4]" value="<?php echo $settings['alumni_notice_h4'] ?? 'Join the Alumni Network'; ?>" placeholder="e.g., Join the Alumni Network">

            <label>Notice Description Text</label>
            <textarea name="settings[alumni_notice_text]" rows="4" placeholder="Enter the invitation message here..."><?php echo $settings['alumni_notice_text'] ?? 'Are you a Maxwell Academy graduate? We want to stay connected! Please register in our official alumni database to receive updates on events and networking opportunities.'; ?></textarea>

            <label>Registration Link (Google Form URL)</label>
            <div class="input-group" style="position: relative;">
                <span style="position: absolute; left: 12px; top: 12px; color: #888;"><i class="fas fa-link"></i></span>
                <input type="url" name="settings[alumni_reg_link]" 
                       value="<?php echo $settings['alumni_reg_link'] ?? ''; ?>" 
                       placeholder="https://forms.gle/your-form-link" 
                       style="padding-left: 35px;">
            </div>

            <br>
            <button type="submit" name="update_settings" class="btn-orange">Update Alumni Registration Content</button>
        </div>
    </form>
</div>

<script>
    setTimeout(() => {
        const alert = document.getElementById('success-alert');
        if(alert) alert.style.display = 'none';
    }, 3000);
</script>

<?php include 'timeout_manager.php'; ?>
</body>
</html>