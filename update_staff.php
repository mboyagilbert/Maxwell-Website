<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $role = $_POST['role'];
    $quals = $conn->real_escape_string($_POST['quals']);
    $skills = $conn->real_escape_string($_POST['skills']); // New skills field escaped
    $sort_order = intval($_POST['sort_order']);

    // Check if a new image was uploaded
    if (!empty($_FILES['image']['name'])) {
        $img_name = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "images/" . $img_name);
        $img_query = ", img='$img_name'";
    } else {
        $img_query = ""; // No new image, keep the old one
    }

    $sql = "UPDATE staff SET 
            name='$name', 
            role='$role', 
            quals='$quals', 
            skills='$skills', 
            sort_order='$sort_order' 
            $img_query 
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: manage_staff.php");
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>