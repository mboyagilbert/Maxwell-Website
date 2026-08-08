<?php
session_start();
include 'db_connect.php';

// Function to wrap URLs in clickable <a> tags automatically
function make_links_clickable($text) {
    return preg_replace(
        '!(((f|ht)tp(s)?://)[-a-zA-Z0-9@:%_\+.~#?&//=]+)!i',
        '<a href="$1" target="_blank" style="color: #ff9800; text-decoration: underline;">$1</a>',
        $text
    );
}

if(!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

$success = "";

// --- 1. HANDLE ACTIONS (Add, Update, Delete) ---

// DELETE Action
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM latest_news WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $success = "Article deleted successfully!";
}

// SAVE NEWS (Both Insert and Update)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_article'])) {
    $title = $_POST['title'];
    $p_date = $_POST['publish_date'];
    $content = $_POST['content'];
    $button_link = $_POST['button_link']; 
    $category = $_POST['category'];
    $is_urgent = isset($_POST['is_urgent']) ? 1 : 0;
    $id = $_POST['article_id'];

    // Handle Image Logic
    // We keep the existing image if no new one is uploaded
    $image_name = $_POST['existing_image'] ?? ''; 
    
    // Logic updated: We DO NOT empty the image name anymore.
    // This ensures news.php can still find the file.
    if (!empty($_FILES['news_image']['name'])) {
        $target_dir = "images/";
        if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
        
        $file_base_name = time() . "_" . basename($_FILES["news_image"]["name"]);
        if (move_uploaded_file($_FILES["news_image"]["tmp_name"], $target_dir . $file_base_name)) {
            $image_name = "images/" . $file_base_name;
        }
    }

    if (!empty($id)) {
        $stmt = $conn->prepare("UPDATE latest_news SET title=?, publish_date=?, content=?, button_link=?, category=?, is_urgent=?, news_image=? WHERE id=?");
        $stmt->bind_param("sssssisi", $title, $p_date, $content, $button_link, $category, $is_urgent, $image_name, $id);
        $stmt->execute();
        $success = "Article updated successfully!";
    } else {
        $stmt = $conn->prepare("INSERT INTO latest_news (title, publish_date, content, button_link, category, is_urgent, news_image) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssis", $title, $p_date, $content, $button_link, $category, $is_urgent, $image_name);
        $stmt->execute();
        $success = "New article published!";
    }
}

// UPDATE GLOBAL SETTINGS
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_settings'])) {
    if (isset($_POST['settings']) && is_array($_POST['settings'])) {
        foreach ($_POST['settings'] as $key => $value) {
            $clean_key = trim($key);
            $clean_value = trim($value);

            $stmt = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
            $stmt->bind_param("sss", $clean_key, $clean_value, $clean_value);
            $stmt->execute();
            $stmt->close();
        }
        $success = "Settings updated successfully!";
    }
}

// --- 2. FETCH DATA FOR DISPLAY ---
$settings = [];
$res = $conn->query("SELECT * FROM site_settings");
while($row = $res->fetch_assoc()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

$news_result = $conn->query("SELECT * FROM latest_news ORDER BY publish_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Maxwell Pulse</title>
    <link rel="icon" type="image/png" href="images/MAA-round-logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --navy: #05203d; --orange: #ff9800; --light-bg: #f4f7f9; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--light-bg); margin: 0; display: flex; }
        .admin-sidebar { width: 250px; background: var(--navy); color: white; min-height: 100vh; padding: 20px; position: fixed; }
        .main-content { flex: 1; padding: 40px; margin-left: 250px; max-width: 1200px; }
        .card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .section-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        label { display: block; font-weight: bold; margin-bottom: 8px; color: var(--navy); margin-top: 15px; }
        input, textarea, select { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        .btn-save { background: var(--orange); color: white; padding: 15px 30px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; margin-top: 20px; }
        .btn-cancel { background: #666; color: white; padding: 10px 20px; border: none; border-radius: 8px; font-size: 14px; cursor: pointer; }
        .news-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .news-table th { background: var(--navy); color: white; padding: 12px; text-align: left; }
        .news-table td { padding: 12px; border-bottom: 1px solid #eee; }
        .urgent-badge { background: #ff4444; color: white; padding: 2px 8px; border-radius: 4px; font-size: 11px; }
        .success-msg { background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        h2 { color: var(--navy); margin-top: 0; }
        h3 { color: var(--orange) !important; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 0; }
        .playlist-row { background: #f9f9f9; padding: 15px; border-radius: 8px; margin-bottom: 10px; border-left: 4px solid var(--navy); }
        .modal { display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); }
        .modal-content { background: white; margin: 2% auto; padding: 30px; border-radius: 12px; width: 60%; max-width: 800px; max-height: 90vh; overflow-y: auto; }
        .img-preview { width: 60px; height: 40px; object-fit: cover; border-radius: 4px; background: #eee; }
    </style>
</head>
<body>

<div class="admin-sidebar">
    <h3>MAXWELL ADMIN</h3>
    <p><a href="admin_dashboard.php" style="color:white; text-decoration:none;"><i class="fas fa-home"></i> Dashboard</a></p>
</div>

<div class="main-content">
    <h2>Manage News & Media (The Maxwell Pulse)</h2>

    <?php if(!empty($success)) echo "<div class='success-msg' id='success-alert'>$success</div>"; ?>

    <form method="POST" id="hero-settings">
        <input type="hidden" name="update_settings" value="1">
        <div class="card">
            <h3>1. Hero Section & Intro</h3>
            <div class="section-grid">
                <div>
                    <label>Hero Badge Text</label>
                    <input type="text" name="settings[news_hero_badge]" value="<?php echo htmlspecialchars($settings['news_hero_badge'] ?? 'THE MAXWELL PULSE'); ?>">
                </div>
                <div>
                    <label>Hero Main Title</label>
                    <input type="text" name="settings[news_hero_title]" value="<?php echo htmlspecialchars($settings['news_hero_title'] ?? 'Stay in the Loop'); ?>">
                </div>
            </div>
            <label>Hero Description</label>
            <textarea name="settings[news_hero_desc]" rows="2"><?php echo htmlspecialchars($settings['news_hero_desc'] ?? 'From campus breakthroughs to student spotlights...'); ?></textarea>
            
            <div class="section-grid">
                <div>
                    <label>Content Section Subtitle</label>
                    <input type="text" name="settings[news_content_sub]" value="<?php echo htmlspecialchars($settings['news_content_sub'] ?? 'LATEST UPDATES'); ?>">
                </div>
                <div>
                    <label>Content Section Title</label>
                    <input type="text" name="settings[news_content_title]" value="<?php echo htmlspecialchars($settings['news_content_title'] ?? "Discover Maxwell's Stories"); ?>">
                </div>
            </div>
            <label>Content Section Description</label>
            <textarea name="settings[news_content_desc]" rows="2"><?php echo htmlspecialchars($settings['news_content_desc'] ?? "Experience the heartbeat of our campus through in-depth articles..."); ?></textarea>
            <button type="submit" class="btn-save" style="padding: 10px 20px; font-size: 14px;">Save Hero Settings</button>
        </div>
    </form>

    <div class="card" id="manage-articles">
        <h3>2. Post New Article</h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="save_article" value="1">
            <input type="hidden" name="article_id" value="">
            
            <div class="section-grid">
                <div>
                    <label>Article Title</label>
                    <input type="text" name="title" required>
                </div>
                <div>
                    <label>Publish Date</label>
                    <input type="date" name="publish_date" value="<?php echo date('Y-m-d'); ?>">
                </div>
            </div>
            
            <div class="section-grid">
                <div>
                    <label>Category (Sub-title)</label>
                    <input type="text" name="category" placeholder="e.g., Sports Excellence">
                </div>
                <div>
                    <label>Article Featured Image</label>
                    <input type="file" name="news_image" accept="image/*">
                </div>
            </div>

            <label>Apply Button Link (Paste URL here)</label>
            <input type="text" name="button_link" placeholder="https://sis.factsmgt.com/...">

            <div style="margin-top:15px;">
                <label style="display: inline-block;">
                    <input type="checkbox" name="is_urgent" style="width: auto;"> Mark as Urgent
                </label>
            </div>

            <label>Full Content/Story</label>
            <textarea name="content" rows="4" required></textarea>
            
            <button type="submit" class="btn-save">Publish Article</button>
        </form>
    </div>

    <div class="card">
        <h3>Published News Articles</h3>
        <table class="news-table">
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Date</th>
                    <th>Title</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $news_result->fetch_assoc()): ?>
                <tr>
                    <td>
                        <?php 
                        // Show image in admin table regardless of urgency so admin can see it exists.
                        $display_img = (!empty($row['news_image']) && file_exists($row['news_image'])) ? $row['news_image'] : 'images/no-image-placeholder.jpg'; 
                        ?>
                        <img src="<?php echo $display_img; ?>" class="img-preview">
                    </td>
                    <td><?php echo $row['publish_date']; ?></td>
                    <td>
                        <?php echo htmlspecialchars($row['title']); ?>
                        <?php if($row['is_urgent']) echo '<span class="urgent-badge">URGENT</span>'; ?>
                    </td>
                    <td>
                        <button class="btn-edit" 
                                style="background:none; border:none; color:var(--navy); cursor:pointer; font-size:16px; margin-right:15px;"
                                onclick='openEditModal(<?php echo json_encode($row); ?>)'>
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <a href="manage_news.php?delete=<?php echo $row['id']; ?>" style="color:red; text-decoration:none;" onclick="return confirm('Delete this article?')"><i class="fas fa-trash"></i> Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <div id="editModal" class="modal">
        <div class="modal-content">
            <h3>Edit News Article</h3>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="save_article" value="1">
                <input type="hidden" name="article_id" id="edit_id">
                <input type="hidden" name="existing_image" id="edit_existing_image">
                
                <div class="section-grid">
                    <div>
                        <label>Article Title</label>
                        <input type="text" name="title" id="edit_title" required>
                    </div>
                    <div>
                        <label>Publish Date</label>
                        <input type="date" name="publish_date" id="edit_date">
                    </div>
                </div>
                
                <div class="section-grid">
                    <div>
                        <label>Category (Sub-title)</label>
                        <input type="text" name="category" id="edit_category">
                    </div>
                    <div>
                        <label>Change Photo</label>
                        <input type="file" name="news_image" accept="image/*">
                        <small>Current: <span id="current_img_name"></span></small>
                    </div>
                </div>

                <label>Apply Button Link</label>
                <input type="text" name="button_link" id="edit_button_link">

                <div style="margin-top:15px;">
                    <label style="display: inline-block;">
                        <input type="checkbox" name="is_urgent" id="edit_urgent" style="width: auto;"> Mark as Urgent
                    </label>
                </div>

                <label>Full Content/Story</label>
                <textarea name="content" id="edit_content" rows="6" required></textarea>
                
                <div style="margin-top: 20px;">
                    <button type="submit" class="btn-save" style="margin-top:0;">Update Article</button>
                    <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <form method="POST" id="video-settings">
        <input type="hidden" name="update_settings" value="1">
        <div class="card">
            <h3>3. Maxwell TV (Video Hub)</h3>
            <div class="section-grid">
                <div>
                    <label>Section Subtitle (Yellow)</label>
                    <input type="text" name="settings[news_vid_sub]" value="<?php echo htmlspecialchars($settings['news_vid_sub'] ?? 'MAXWELL TV'); ?>">
                </div>
                <div>
                    <label>Section Main Title</label>
                    <input type="text" name="settings[news_vid_sec_title]" value="<?php echo htmlspecialchars($settings['news_vid_sec_title'] ?? 'Watch Excellence in Action'); ?>">
                </div>
            </div>

            <label style="margin-top:25px; color:var(--orange);">Featured Big Video</label>
            <div class="section-grid">
                <div>
                    <label>Video Title</label>
                    <input type="text" name="settings[news_vid_title]" value="<?php echo htmlspecialchars($settings['news_vid_title'] ?? 'Maxwell promo Video'); ?>">
                </div>
                <div>
                    <label>YouTube Video ID</label>
                    <input type="text" name="settings[news_vid_id]" value="<?php echo htmlspecialchars($settings['news_vid_id'] ?? 'I_tDal6C7Vo'); ?>">
                </div>
            </div>
            <label>Video Description</label>
            <textarea name="settings[news_vid_desc]" rows="2"><?php echo htmlspecialchars($settings['news_vid_desc'] ?? 'Discover the daily journey of excellence, faith, and student life on our campus.'); ?></textarea>

            <label style="margin-top:25px; color:var(--orange);">Video Playlist (Small Videos on Right)</label>
            
            <div class="playlist-row">
                <div class="section-grid">
                    <input type="text" name="settings[vid_item1_title]" placeholder="Video 1 Title" value="<?php echo htmlspecialchars($settings['vid_item1_title'] ?? 'Student-Led Week of Prayer'); ?>">
                    <input type="text" name="settings[vid_item1_id]" placeholder="Video 1 YouTube ID" value="<?php echo htmlspecialchars($settings['vid_item1_id'] ?? 'uIWwhnI3eho'); ?>">
                </div>
            </div>

            <div class="playlist-row">
                <div class="section-grid">
                    <input type="text" name="settings[vid_item2_title]" placeholder="Video 2 Title" value="<?php echo htmlspecialchars($settings['vid_item2_title'] ?? 'Ilparakuo Mission Trip'); ?>">
                    <input type="text" name="settings[vid_item2_id]" placeholder="Video 2 YouTube ID" value="<?php echo htmlspecialchars($settings['vid_item2_id'] ?? '9eHjVOT4HIQ'); ?>">
                </div>
            </div>

            <div class="playlist-row">
                <div class="section-grid">
                    <input type="text" name="settings[vid_item3_title]" placeholder="Video 3 Title" value="<?php echo htmlspecialchars($settings['vid_item3_title'] ?? 'MAA Christmas Concert'); ?>">
                    <input type="text" name="settings[vid_item3_id]" placeholder="Video 3 YouTube ID" value="<?php echo htmlspecialchars($settings['vid_item3_id'] ?? 'LxwmazuUcl8'); ?>">
                </div>
            </div>

            <div class="playlist-row">
                <div class="section-grid">
                    <input type="text" name="settings[vid_item4_title]" placeholder="Video 4 Title" value="<?php echo htmlspecialchars($settings['vid_item4_title'] ?? 'NHS Induction'); ?>">
                    <input type="text" name="settings[vid_item4_id]" placeholder="Video 4 YouTube ID" value="<?php echo htmlspecialchars($settings['vid_item4_id'] ?? 'VFpdhyk5M-A'); ?>">
                </div>
            </div>

            <button type="submit" class="btn-save" style="padding: 10px 20px; font-size: 14px;">Save Video Settings</button>
        </div>
    </form>

    <form method="POST">
        <input type="hidden" name="update_settings" value="1">
        <div class="card">
            <h3>4. Footer Call to Action</h3>
            <div class="section-grid">
                <div>
                    <label>CTA Subtitle (Yellow)</label>
                    <input type="text" name="settings[news_cta_small]" value="<?php echo htmlspecialchars($settings['news_cta_small'] ?? 'JOIN OUR COMMUNITY'); ?>">
                </div>
                <div>
                    <label>CTA Main Heading</label>
                    <input type="text" name="settings[news_cta_title]" value="<?php echo htmlspecialchars($settings['news_cta_title'] ?? 'Ready to Experience Maxwell?'); ?>">
                </div>
            </div>
            <label>CTA Description</label>
            <input type="text" name="settings[news_cta_desc]" value="<?php echo htmlspecialchars($settings['news_cta_desc'] ?? 'Stay connected with us for daily updates and upcoming events.'); ?>">
            
            <div class="section-grid">
                <div>
                    <label>Button Text</label>
                    <input type="text" name="settings[news_cta_btn]" value="<?php echo htmlspecialchars($settings['news_cta_btn'] ?? 'Plan Your Visit'); ?>">
                </div>
                <div>
                    <label>Button Link (URL)</label>
                    <input type="text" name="settings[news_cta_link]" value="<?php echo htmlspecialchars($settings['news_cta_link'] ?? 'contact.php'); ?>">
                </div>
            </div>
            <button type="submit" class="btn-save" style="padding: 10px 20px; font-size: 14px;">Save CTA Settings</button>
        </div>
    </form>
</div>

<script>
    const modal = document.getElementById('editModal');

    function openEditModal(data) {
        document.getElementById('edit_id').value = data.id;
        document.getElementById('edit_title').value = data.title;
        document.getElementById('edit_date').value = data.publish_date;
        document.getElementById('edit_category').value = data.category;
        document.getElementById('edit_content').value = data.content;
        document.getElementById('edit_button_link').value = data.button_link;
        document.getElementById('edit_urgent').checked = (data.is_urgent == 1);
        
        document.getElementById('edit_existing_image').value = data.news_image;
        document.getElementById('current_img_name').innerText = data.news_image ? data.news_image : "None";
        modal.style.display = "block";
    }

    function closeModal() {
        modal.style.display = "none";
    }

    window.onclick = function(event) {
        if (event.target == modal) closeModal();
    }

    setTimeout(function() {
        var msg = document.getElementById('success-alert');
        if (msg) msg.style.display = 'none';
    }, 3000);
</script>

<?php include 'timeout_manager.php'; ?>
</body>
</html>