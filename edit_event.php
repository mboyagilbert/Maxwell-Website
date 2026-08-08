<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "maxwell_db");

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM school_calendar WHERE id = $id");
$event = $result->fetch_assoc();

// Dynamic Year Logic to match manage_calendar.php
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

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_event'])) {
    $month = $_POST['event_month'];
    $days = $_POST['event_days'];
    $title = $_POST['event_title'];
    $desc = $_POST['event_description'];

    $stmt = $conn->prepare("UPDATE school_calendar SET event_month=?, event_days=?, event_title=?, event_description=? WHERE id=?");
    $stmt->bind_param("ssssi", $month, $days, $title, $desc, $id);
    
    if($stmt->execute()) {
        header("Location: manage_calendar.php?msg=updated");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Event | Maxwell Admin</title>
    <link rel="icon" type="image/png" href="images/MAA-round-logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --navy: #002D62; --orange: #d47019; --light: #f4f7f9; }
        body { font-family: sans-serif; background: var(--light); margin: 0; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 100%; max-width: 500px; }
        form input, form select, form textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn { background: var(--navy); color: white; padding: 12px; border: none; border-radius: 5px; cursor: pointer; width: 100%; font-weight: bold; }
        .btn-cancel { display: block; text-align: center; margin-top: 15px; color: #666; text-decoration: none; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Edit Calendar Event</h2>
        <form method="POST">
            <label>Month:</label>
            <select name="event_month" required>
                <?php
                foreach($monthNames as $val => $display_name) {
                    $selected = ($event['event_month'] == $val) ? 'selected' : '';
                    echo "<option value='$val' $selected>$display_name</option>";
                }
                ?>
            </select>
            <label>Day(s):</label>
            <input type="text" name="event_days" value="<?php echo htmlspecialchars($event['event_days']); ?>" required>
            <label>Event Title:</label>
            <input type="text" name="event_title" value="<?php echo htmlspecialchars($event['event_title']); ?>" required>
            <label>Description:</label>
            <textarea name="event_description" rows="4"><?php echo htmlspecialchars($event['event_description']); ?></textarea>
            <button type="submit" name="update_event" class="btn">Update Event</button>
            <a href="manage_calendar.php" class="btn-cancel">Cancel and Go Back</a>
        </form>
    </div>

    <?php include 'timeout_manager.php'; ?>

    
</body>
</html>