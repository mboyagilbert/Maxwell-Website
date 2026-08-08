<?php
session_start();
include 'db_connect.php';

if(!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $year = $_POST['graduation_year'];
    $profession = $_POST['current_profession'];
    $testimonial = $_POST['testimonial'];
    
    // Handle Image Upload
    $img = "";
    if (!empty($_FILES['img']['name'])) {
        $img = time() . "_" . $_FILES['img']['name'];
        move_uploaded_file($_FILES['img']['tmp_name'], "images/" . $img);
    }

    $stmt = $conn->prepare("INSERT INTO alumni (name, graduation_year, current_profession, img, testimonial) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sisss", $name, $year, $profession, $img, $testimonial);
    
    if($stmt->execute()) {
        header("Location: manage_alumni.php?success=1");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Alum</title>
    <link rel="icon" type="image/png" href="images/MAA-round-logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --navy: #002D62; --orange: #d47019; }
        body { font-family: sans-serif; background: #f4f7f9; padding: 40px; }
        .card { background: white; padding: 30px; border-radius: 10px; max-width: 600px; margin: auto; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        label { display: block; font-weight: bold; margin: 15px 0 5px; color: var(--navy); }
        input, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn-orange { background: var(--orange); color: white; padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; width: 100%; margin-top: 20px; }
        .back-link { display: block; margin-top: 20px; text-align: center; color: var(--navy); text-decoration: none; }
    </style>
</head>
<body>

<div class="card">
    <h2>Add New Alumni Profile</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Full Name</label>
        <input type="text" name="name" required placeholder="e.g. Dr. Amara Chen">

        <label>Graduation Year</label>
        <input type="text" name="graduation_year" required placeholder="e.g. Class of 2005">

        <label>Current Profession</label>
        <input type="text" name="current_profession" required placeholder="e.g. Surgical Lead, UN">

        <label>Alumni Story / Testimonial</label>
        <textarea name="testimonial" rows="5" required></textarea>

        <label>Profile Image</label>
        <input type="file" name="img" accept="image/*" required>

        <button type="submit" class="btn-orange">Add Profile</button>
    </form>
    <a href="manage_alumni.php" class="back-link">← Back to Manager</a>
</div>

<?php include 'timeout_manager.php'; ?>

</body>
</html>