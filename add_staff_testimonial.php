<?php
session_start();
include 'db_connect.php';

if(!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $class_info = $_POST['class_info'];
    $content = $_POST['content'];
    
    // Image Upload Logic
    $img = $_FILES['img']['name'];
    $target = "images/" . basename($img);

    if (move_uploaded_file($_FILES['img']['tmp_name'], $target)) {
        $stmt = $conn->prepare("INSERT INTO testimonials (name, class_info, content, img) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $class_info, $content, $img);
        $stmt->execute();
        header("Location: manage_staff.php?success=1");
    } else {
        $error = "Failed to upload image.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Staff Testimonial</title>
    <link rel="icon" type="image/png" href="images/MAA-round-logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --navy: #002D62; --orange: #d47019; }
        body { font-family: sans-serif; background: #f4f7f9; padding: 40px; }
        .form-card { background: white; max-width: 600px; margin: 0 auto; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        label { display: block; font-weight: bold; margin-bottom: 5px; color: var(--navy); }
        input, textarea { width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn-save { background: var(--orange); color: white; padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; width: 100%; }
        .back-link { display: inline-block; margin-bottom: 20px; text-decoration: none; color: var(--navy); font-weight: bold; }
    </style>
</head>
<body>

<div class="form-card">
    <a href="manage_staff.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Management</a>
    <h2>Add Staff Story</h2>
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    
    <form method="POST" enctype="multipart/form-data">
        <label>Staff Name</label>
        <input type="text" name="name" placeholder="e.g. Anita Okwach" required>

        <label>Staff Title / Position</label>
        <input type="text" name="class_info" placeholder="e.g. Receptionist" required>

        <label>The Story / Testimonial</label>
        <textarea name="content" rows="6" required></textarea>

        <label>Staff Photo</label>
        <input type="file" name="img" accept="image/*" required>

        <button type="submit" class="btn-save">Publish Testimonial</button>
    </form>
</div>

<?php include 'timeout_manager.php'; ?>

</body>
</html>