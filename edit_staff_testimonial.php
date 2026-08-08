<?php
session_start();
include 'db_connect.php';

if(!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

$id = $_GET['id'];
$res = $conn->query("SELECT * FROM testimonials WHERE id = $id");
$data = $res->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $class_info = $_POST['class_info'];
    $content = $_POST['content'];
    $img = $data['img']; // Default to old image

    if (!empty($_FILES['img']['name'])) {
        $img = $_FILES['img']['name'];
        move_uploaded_file($_FILES['img']['tmp_name'], "images/".$img);
    }

    $stmt = $conn->prepare("UPDATE testimonials SET name=?, class_info=?, content=?, img=? WHERE id=?");
    $stmt->bind_param("ssssi", $name, $class_info, $content, $img, $id);
    $stmt->execute();
    header("Location: manage_staff.php?success=1");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Staff Testimonial</title>
    <link rel="icon" type="image/png" href="images/MAA-round-logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --navy: #002D62; --orange: #d47019; }
        body { font-family: sans-serif; background: #f4f7f9; padding: 40px; }
        .form-card { background: white; max-width: 600px; margin: 0 auto; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        label { display: block; font-weight: bold; margin-bottom: 5px; color: var(--navy); }
        input, textarea { width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn-save { background: var(--orange); color: white; padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; width: 100%; }
        .current-img { width: 60px; height: 60px; border-radius: 50%; margin-bottom: 10px; object-fit: cover; border: 2px solid var(--orange); }
        /* Added styles for the back link */
        .back-link { display: inline-block; margin-bottom: 20px; text-decoration: none; color: var(--navy); font-weight: bold; }
        .back-link:hover { color: var(--orange); }
    </style>
</head>
<body>

<div class="form-card">
    <a href="manage_staff.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to List</a>
    <h2>Edit Staff Story</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Staff Name</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($data['name']); ?>" required>

        <label>Staff Title / Position</label>
        <input type="text" name="class_info" value="<?php echo htmlspecialchars($data['class_info']); ?>" required>

        <label>The Story / Testimonial</label>
        <textarea name="content" rows="6" required><?php echo htmlspecialchars($data['content']); ?></textarea>

        <label>Current Photo</label><br>
        <img src="images/<?php echo $data['img']; ?>" class="current-img"><br>
        
        <label>Change Photo (Leave blank to keep current)</label>
        <input type="file" name="img" accept="image/*">

        <button type="submit" class="btn-save">Update Testimonial</button>
    </form>
</div>

<?php include 'timeout_manager.php'; ?>

</body>
</html>