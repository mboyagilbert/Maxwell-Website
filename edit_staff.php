<?php
session_start();
include 'db_connect.php';

if(!isset($_SESSION['admin_logged_in'])) { header("Location: admin_login.php"); exit(); }

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM staff WHERE id = $id");
$member = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Staff | <?php echo $member['name']; ?></title>
    <style>
        .form-container { max-width: 600px; margin: 50px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); font-family: sans-serif; }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        label { font-weight: bold; display: block; margin-top: 10px; color: #333; }
        .update-btn { background: #d47019; color: white; border: none; padding: 15px; width: 100%; cursor: pointer; font-size: 1rem; font-weight: bold; margin-top: 20px; }
        .back-link { display: block; margin-top: 15px; text-align: center; color: #002D62; text-decoration: none; }
    </style>
</head>
<body style="background: #f4f7f9;">

<div class="form-container">
    <h2>Edit Staff Member</h2>
    <form action="update_staff.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $member['id']; ?>">
        
        <label>Full Name</label>
        <input type="text" name="name" value="<?php echo $member['name']; ?>" required>
        
        <label>Role</label>
        <input type="text" name="role" value="<?php echo $member['role']; ?>" required>

        <label>Display Priority (Lower numbers appear first)</label>
        <input type="number" name="sort_order" value="<?php echo $member['sort_order']; ?>" required>
        
        <label>Qualifications</label>
        <textarea name="quals" rows="3"><?php echo $member['quals']; ?></textarea>

        <label>Technical Skills</label>
        <textarea name="skills" rows="3" placeholder="e.g. PHP, JavaScript, Management..."><?php echo $member['skills']; ?></textarea>
        
        <label>Current Photo: <?php echo $member['img']; ?></label>
        <input type="file" name="image" accept="image/*">
        <p style="font-size: 0.8rem; color: #666;">Leave blank to keep the current photo.</p>
        
        <button type="submit" class="update-btn">Update Staff Member</button>
    </form>
    <a href="manage_staff.php" class="back-link">← Back to List</a>
</div>

<?php include 'timeout_manager.php'; ?>

</body>
</html>