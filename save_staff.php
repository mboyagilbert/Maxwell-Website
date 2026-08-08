<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $role = $_POST['role'];
    $quals = $_POST['quals'];
    $skills = $_POST['skills'];
    // Capture the new sort order from the form
    $sort_order = isset($_POST['sort_order']) ? intval($_POST['sort_order']) : 0;

    // Handle Image Upload
    $img_name = $_FILES['image']['name'];
    $target = "images/" . basename($img_name);

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        // Updated SQL to include the sort_order column
        $sql = "INSERT INTO staff (name, role, quals, skills, img, sort_order) 
                VALUES ('$name', '$role', '$quals', '$skills', '$img_name', '$sort_order')";
        
        if ($conn->query($sql) === TRUE) {
            header("Location: manage_staff.php");
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } else {
        echo "Failed to upload image.";
    }
}
?>