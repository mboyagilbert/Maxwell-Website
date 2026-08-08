<?php
session_start();

// Clear all session variables
session_unset();

// Destroy the session
session_destroy();

// Check if they were timed out or logged out manually
if (isset($_GET['reason']) && $_GET['reason'] == 'timeout') {
    header("Location: admin_login.php?status=timeout");
} else {
    header("Location: admin_login.php");
}
exit();
?>