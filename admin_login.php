<?php
session_start();
// If already logged in, go straight to dashboard
if(isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Maxwell Academy</title>
    <link rel="icon" type="image/png" href="images/MAA-round-logo.png">
    <link rel="stylesheet" href="css/style.css"> 
    <style>
        /* Modern Centering Logic */
        body {
            background: #f4f7f9;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-container {
            width: 100%;
            max-width: 400px;
            padding: 40px;
            background: #fff;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            border-radius: 12px;
            text-align: center;
        }

        /* Error Message Style */
        .error-msg {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 0.85rem;
            border: 1px solid #f5c6cb;
        }

        .login-input {
            width: 100%;
            padding: 12px;
            margin: 12px 0;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
        }

        .login-btn {
            width: 100%;
            padding: 14px;
            background: #002D62;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
            margin-top: 10px;
        }

        .login-btn:hover { background: #d47019; }

        .forgot-link {
            display: block;
            margin-top: 20px;
            color: #666;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .forgot-link:hover { color: #002D62; text-decoration: underline; }

        /* Animation for fading */
        .fade-out {
            transition: opacity 1s ease-out;
            opacity: 0;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <img src="images/MAA-logo.png" alt="Logo" style="width: 100px; margin-bottom: 20px;">
        <h2 style="color: #002D62; margin-bottom: 10px;">Admin Access</h2>

        <?php if(isset($_GET['status'])): ?>
            <?php if($_GET['status'] == 'success'): ?>
                <div id="success-alert" style="background: #d4edda; color: #155724; padding: 12px; border-radius: 6px; margin-bottom: 20px; border: 1px solid #c3e6cb; text-align: center; transition: opacity 1s ease;">
                    <strong>Success!</strong> Password updated. Please log in with your new credentials.
                </div>
            <?php elseif($_GET['status'] == 'timeout'): ?>
                <div style="background: #fff3cd; color: #856404; padding: 12px; border-radius: 6px; margin-bottom: 20px; border: 1px solid #ffeeba; text-align: center;">
                    <strong>Session Expired:</strong> You were logged out due to inactivity for 8 minutes.
                </div>
            <?php endif; ?>
        <?php endif; ?>
        
        <?php if(isset($_GET['error']) && $_GET['error'] == 'invalid'): ?>
            <div class="error-msg">
                Invalid username or password. Please try again.
            </div>
        <?php endif; ?>

        <p style="color: #777; margin-bottom: 25px;">Please enter your credentials to manage the website.</p>
        
        <form action="login_process.php" method="POST">
            <input type="text" name="username" class="login-input" placeholder="Username" required>
            <input type="password" name="password" class="login-input" placeholder="Password" required>
            <button type="submit" class="login-btn">Login to Dashboard</button>
        </form>

        <a href="forgot_password.php" class="forgot-link">Forgot Password?</a>
    </div>

    <script>
        window.onload = function() {
            const successAlert = document.getElementById('success-alert');
            if (successAlert) {
                // Wait 4 seconds, then start fading
                setTimeout(function() {
                    successAlert.style.opacity = '0';
                    // Wait 1 more second (for the fade transition) then remove it from layout
                    setTimeout(function() {
                        successAlert.style.display = 'none';
                    }, 1000);
                }, 4000);
            }
        };
    </script>

</body>
</html>