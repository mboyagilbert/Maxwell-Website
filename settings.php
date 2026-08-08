<?php
session_start();

// 1. Security: If not logged in, kick to login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

$login_file = __DIR__ . '/login_process.php';
$message = "";
$error = "";

// Get the current password from the file to use in PHP and pass to JS
$file_content = file_get_contents($login_file);
preg_match('/\$admin_pass\s*=\s*"([^"]+)"/', $file_content, $matches);
$current_stored_pass = $matches[1] ?? '';

// 2. Handle Password Update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_password'])) {
    $current_input = $_POST['current_password'];
    $new_pass = trim($_POST['new_password']);
    $confirm_pass = trim($_POST['confirm_password']);

    if ($current_input !== $current_stored_pass) {
        $error = "The current password you entered is incorrect.";
    } elseif ($new_pass !== $confirm_pass) {
        $error = "New password and confirmation do not match.";
    } else {
        $content = "<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
\$admin_user = \"admin\";
\$admin_pass = \"$new_pass\"; 
if (\$_SERVER[\"REQUEST_METHOD\"] == \"POST\") {
    \$user = \$_POST['username'] ?? '';
    \$pass = \$_POST['password'] ?? '';
    if (\$user === \$admin_user && \$pass === \$admin_pass) {
        \$_SESSION['admin_logged_in'] = true;
        header(\"Location: admin_dashboard.php\");
        exit();
    } else {
        header(\"Location: admin_login.php?error=invalid\");
        exit();
    }
}
?>";

        if (file_put_contents($login_file, $content) !== false) {
            if (function_exists('opcache_reset')) { opcache_reset(); }
            session_destroy();
            header("Location: admin_login.php?status=success");
            exit();
        } else {
            $error = "Critical Error: Could not save to file.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>General Settings - Maxwell Admin</title>
    <link rel="icon" type="image/png" href="images/MAA-round-logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
    :root { --navy: #002D62; --orange: #d47019; --light-bg: #f4f7f9; }
    body { font-family: sans-serif; background: var(--light-bg); margin: 0; display: flex; min-height: 100vh; }
    
    .admin-sidebar { width: 250px; background: #05203d; color: white; padding: 20px; flex-shrink: 0; }
    
    /* Main Content: Flex container to center the card */
    .main-content { 
        flex: 1; 
        padding: 40px; 
        display: flex; 
        flex-direction: column; 
        align-items: center; /* Centers card horizontally */
    }

    /* Content Wrapper: Keeps the header and card aligned together */
    .settings-container {
        width: 100%;
        max-width: 800px; /* Increased width for a better look on large screens */
    }

    h2 { color: var(--navy); margin-top: 0; width: 100%; text-align: left; }
    h3 { color: var(--orange) !important; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 0; }
    
    .card { 
        background: white; 
        padding: 40px; 
        border-radius: 12px; 
        box-shadow: 0 10px 25px rgba(0,0,0,0.05); 
        width: 100%; /* Spans the width of the container */
        box-sizing: border-box;
    }

    .msg { padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; }
    .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    
    .input-group { position: relative; margin-bottom: 20px; }
    label { display: block; font-weight: bold; margin-bottom: 10px; color: var(--navy); }
    input { width: 100%; padding: 14px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; padding-right: 45px; font-size: 1rem; }
    
    .status-icon { position: absolute; right: 15px; top: 44px; font-size: 1.2rem; display: none; }
    .match-text { font-size: 0.85rem; margin-top: -15px; margin-bottom: 15px; display: block; font-weight: bold; }

    .btn-save { background: var(--orange); color: white; padding: 15px 25px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; width: 100%; margin-top: 15px; font-size: 1rem; transition: 0.3s; }
    .btn-save:hover:not(:disabled) { background: #b85e15; }
    .btn-save:disabled { background: #ccc; cursor: not-allowed; }
    
    .requirement-list { font-size: 0.9rem; color: #666; margin-bottom: 25px; padding-left: 20px; line-height: 1.6; }
    .valid { color: green; font-weight: bold; }
    .invalid { color: #cc0000; }
</style>
</head>
<body>

<div class="admin-sidebar">
    <h3>MAXWELL ADMIN</h3>
    <p><a href="admin_dashboard.php" style="color:white; text-decoration:none;"><i class="fas fa-home"></i> Dashboard</a></p>
</div>

<div class="main-content">
    <div class="settings-container">
        <h2 style="color: var(--navy); border-bottom: 2px solid var(--orange); padding-bottom: 15px; margin-bottom: 30px;">
            <i class="fas fa-cog"></i> General Settings
        </h2>

        <div class="card">
            <h3><i class="fas fa-lock"></i> Change Admin Password</h3>
            
            <?php if ($message): ?> <div class="msg success"><?= $message ?></div> <?php endif; ?>
            <?php if ($error): ?> <div class="msg error"><?= $error ?></div> <?php endif; ?>

            <form action="settings.php" method="POST" id="settingsForm">
                <input type="hidden" id="stored_pass" value="<?= htmlspecialchars($current_stored_pass) ?>">

                <div class="input-group">
                    <label>Current Password</label>
                    <input type="password" id="current_password" name="current_password" required placeholder="Enter current password">
                    <i id="current-icon" class="fas status-icon"></i>
                </div>

                <div class="input-group">
                    <label>New Password</label>
                    <input type="password" id="new_password" name="new_password" required placeholder="Min. 8 characters">
                </div>
                
                <ul class="requirement-list">
                    <li id="length" class="invalid">Minimum 8 characters</li>
                    <li id="special" class="invalid">At least one number & special character</li>
                    <li id="upper" class="invalid">At least one uppercase & lowercase letter</li>
                </ul>

                <div class="input-group">
                    <label>Confirm New Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required placeholder="Repeat new password">
                    <i id="confirm-icon" class="fas status-icon"></i>
                </div>
                <span id="match-msg" class="match-text invalid" style="display:none;">Passwords do not match</span>

                <button type="submit" name="update_password" id="submitBtn" class="btn-save" disabled>Update Credentials</button>
            </form>
        </div>
    </div>
</div>

<script>
    const currentInput = document.getElementById('current_password');
    const storedPass = document.getElementById('stored_pass').value;
    const currentIcon = document.getElementById('current-icon');

    const passwordInput = document.getElementById('new_password');
    const confirmInput = document.getElementById('confirm_password');
    const confirmIcon = document.getElementById('confirm-icon');
    const matchMsg = document.getElementById('match-msg');
    
    const submitBtn = document.getElementById('submitBtn');
    
    const requirements = {
        length: document.getElementById('length'),
        special: document.getElementById('special'),
        upper: document.getElementById('upper')
    };

    function validateForm() {
        const val = passwordInput.value;
        const conf = confirmInput.value;
        
        // 1. Check Requirements
        const isLengthValid = val.length >= 8;
        const isSpecialValid = /[0-9]/.test(val) && /[^\w]/.test(val);
        const isUpperLowerValid = /[A-Z]/.test(val) && /[a-z]/.test(val);

        requirements.length.className = isLengthValid ? 'valid' : 'invalid';
        requirements.special.className = isSpecialValid ? 'valid' : 'invalid';
        requirements.upper.className = isUpperLowerValid ? 'valid' : 'invalid';

        // 2. Check Real-time Current Password
        if (currentInput.value === "") {
            currentIcon.style.display = 'none';
        } else if (currentInput.value === storedPass) {
            currentIcon.style.display = 'block';
            currentIcon.className = 'fas fa-check-circle status-icon valid';
        } else {
            currentIcon.style.display = 'block';
            currentIcon.className = 'fas fa-times-circle status-icon invalid';
        }

        // 3. Check Confirm Password Match
        if (conf === "") {
            confirmIcon.style.display = 'none';
            matchMsg.style.display = 'none';
        } else if (conf === val && val !== "") {
            confirmIcon.style.display = 'block';
            confirmIcon.className = 'fas fa-check-circle status-icon valid';
            matchMsg.innerText = "Passwords match";
            matchMsg.className = "match-text valid";
            matchMsg.style.display = "block";
        } else {
            confirmIcon.style.display = 'block';
            confirmIcon.className = 'fas fa-times-circle status-icon invalid';
            matchMsg.innerText = "New Password and Confirmation Password need to match";
            matchMsg.className = "match-text invalid";
            matchMsg.style.display = "block";
        }

        // Enable button only if ALL are correct
        const allRequirementsMet = isLengthValid && isSpecialValid && isUpperLowerValid;
        const currentIsCorrect = currentInput.value === storedPass;
        const passwordsMatch = val === conf && val !== "";

        submitBtn.disabled = !(allRequirementsMet && currentIsCorrect && passwordsMatch);
    }

    [currentInput, passwordInput, confirmInput].forEach(input => {
        input.addEventListener('input', validateForm);
    });
</script>

</body>
</html>