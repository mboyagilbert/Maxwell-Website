<?php
// Define your secret master key here
$master_security_key = "7@Mourning"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $entered_key = $_POST['security_key'];
    $new_pass = $_POST['new_password'];

    if ($entered_key === $master_security_key) {
        
        // 1. Strong Password Validation (Matching your settings.php requirements)
        $uppercase = preg_match('@[A-Z]@', $new_pass);
        $lowercase = preg_match('@[a-z]@', $new_pass);
        $number    = preg_match('@[0-9]@', $new_pass);
        $special   = preg_match('@[^\w]@', $new_pass);

        if (!$uppercase || !$lowercase || !$number || !$special || strlen($new_pass) < 8) {
            echo "<script>alert('Password must be at least 8 characters long and include at least one uppercase letter, one number, and one special character.'); window.history.back();</script>";
            exit();
        }

        // 2. Rewrite login_process.php with the fixed session logic
        $login_file = 'login_process.php';
        $content = "<?php\nif (session_status() === PHP_SESSION_NONE) {\n    session_start();\n}\n\n\$admin_user = \"admin\";\n\$admin_pass = \"$new_pass\"; \n\nif (\$_SERVER[\"REQUEST_METHOD\"] == \"POST\") {\n    \$user = \$_POST['username'];\n    \$pass = \$_POST['password'];\n\n    if (\$user === \$admin_user && \$pass === \$admin_pass) {\n        \$_SESSION['admin_logged_in'] = true;\n        header(\"Location: admin_dashboard.php\");\n        exit();\n    } else {\n        header(\"Location: admin_login.php?error=invalid\");\n        exit();\n    }\n}\n?>";
        
        if (file_put_contents($login_file, $content)) {
            echo "<script>alert('Password updated successfully!'); window.location='admin_login.php';</script>";
        } else {
            echo "<script>alert('System error: Could not update login file.'); window.history.back();</script>";
        }
        
    } else {
        echo "<script>alert('Invalid Security Key!'); window.history.back();</script>";
    }
}
?>