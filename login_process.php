<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$admin_user = "admin";
$admin_pass = "Joined@2022"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    if ($user === $admin_user && $pass === $admin_pass) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin_dashboard.php");
        exit();
    } else {
        header("Location: admin_login.php?error=invalid");
        exit();
    }
}
?>