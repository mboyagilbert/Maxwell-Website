<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Staff Member</title>
    <style>
        .form-container { max-width: 600px; margin: 50px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .save-btn { background: #002D62; color: white; border: none; padding: 15px; width: 100%; cursor: pointer; font-size: 1rem; }
    </style>
</head>
<body style="background: #f4f7f9;">

<div class="form-container">
    <h2>Add New Staff Member</h2>
    <form action="save_staff.php" method="POST" enctype="multipart/form-data">
        <label>Full Name</label>
        <input type="text" name="name" required>
        
        <label>Role / Position</label>
        <input type="text" name="role" required>
        
        <label>Professional Qualifications</label>
        <textarea name="quals" rows="3" required></textarea>
        
        <label>Technical Skills</label>
        <textarea name="skills" rows="3" required></textarea>
        
        <label>Staff Photo</label>
        <input type="file" name="image" accept="image/*" required>

        <label>Display Priority (1 = Top, 99 = Bottom)</label>
        <input type="number" name="sort_order" value="10" required>
        
        <button type="submit" class="save-btn">Save to Database</button>
    </form>
</div>

<?php include 'timeout_manager.php'; ?>

</body>
</html>