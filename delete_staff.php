<?php
session_start();
include 'db_connect.php';

if(!isset($_SESSION['admin_logged_in'])) { exit(); }

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Optional: Code to delete the actual image file from the folder could go here
    
    $sql = "DELETE FROM staff WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        header("Location: manage_staff.php");
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}
?>