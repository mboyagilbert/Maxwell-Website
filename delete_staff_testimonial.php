<?php
session_start();
include 'db_connect.php';

if(!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $conn->query("DELETE FROM testimonials WHERE id = $id");
}

header("Location: manage_staff.php?success=1");
exit();