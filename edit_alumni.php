<?php
session_start();
include 'db_connect.php';

if(!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

$id = $_GET['id'];
$res = $conn->query("SELECT * FROM alumni WHERE id = $id");
$alum = $res->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $year = $_POST['graduation_year'];
    $profession = $_POST['current_profession'];
    $testimonial = $_POST['testimonial'];
    $img = $alum['img']; // Default to old image

    if (!empty($_FILES['img']['name'])) {
        $img = time() . "_" . $_FILES['img']['name'];
        move_uploaded_file($_FILES['img']['tmp_name'], "images/" . $img);
    }

    $stmt = $conn->prepare("UPDATE alumni SET name=?, graduation_year=?, current_profession=?, img=?, testimonial=? WHERE id=?");
    $stmt->bind_param("sisssi", $name, $year, $profession, $img, $testimonial, $id);
    
    if($stmt->execute()) {
        header("Location: manage_alumni.php?updated=1");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Alumni</title>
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
        .current-img { width: 100px; height: 100px; object-fit: cover; margin: 10px 0; border-radius: 5px; }
    </style>
</head>
<body>

<div class="card">
    <h2>Edit Alumni Profile</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Full Name</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($alum['name']); ?>" required>

        <label>Graduation Year</label>
        <input type="text" name="graduation_year" value="<?php echo htmlspecialchars($alum['graduation_year']); ?>" required>

        <label>Current Profession</label>
        <input type="text" name="current_profession" value="<?php echo htmlspecialchars($alum['current_profession']); ?>" required>

        <label>Alumni Story / Testimonial</label>
        <textarea name="testimonial" rows="5" required><?php echo htmlspecialchars($alum['testimonial']); ?></textarea>

        <label>Profile Image (Leave blank to keep current)</label>
        <img src="images/<?php echo $alum['img']; ?>" class="current-img"><br>
        <input type="file" name="img" accept="image/*">

        <button type="submit" class="btn-orange">Update Profile</button>
    </form>
    <a href="manage_alumni.php" class="back-link">← Back to Manager</a>
</div>

<?php include 'timeout_manager.php'; ?>

</body>
</html>