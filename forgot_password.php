<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Admin Password</title>
    <link rel="icon" type="image/png" href="images/MAA-round-logo.png">
    <style>
        body { background: #f4f7f9; display: flex; justify-content: center; align-items: center; min-height: 100vh; font-family: sans-serif; }
        .reset-box { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 100%; max-width: 350px; text-align: center; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #d47019; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
        button:disabled { background: #ccc; cursor: not-allowed; }
        .requirements { text-align: left; font-size: 0.8rem; color: #666; margin: 10px 0; padding-left: 15px; }
        .requirements li { margin-bottom: 4px; }
        .valid { color: green; }
        .invalid { color: #cc0000; }
    </style>
</head>
<body>
    <div class="reset-box">
        <h2 style="color:#002D62;">Reset Password</h2>
        <p style="font-size: 0.9rem; color: #666;">Enter your Secret Security Key to set a new password.</p>
        
        <form action="reset_process.php" method="POST" id="resetForm">
            <input type="password" name="security_key" placeholder="Secret Security Key" required>
            <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
            
            <input type="password" id="new_password" name="new_password" placeholder="New Password" required>
            
            <ul class="requirements">
                <li id="length" class="invalid">At least 8 characters</li>
                <li id="upper" class="invalid">One uppercase letter</li>
                <li id="special" class="invalid">One number & special character</li>
            </ul>

            <button type="submit" id="submitBtn" disabled>Update Password</button>
        </form>
        <br>
        <a href="admin_login.php" style="color:#002D62; font-size: 0.8rem;">Return to Login</a>
    </div>

    <script>
        const passwordInput = document.getElementById('new_password');
        const submitBtn = document.getElementById('submitBtn');
        
        const requirements = {
            length: document.getElementById('length'),
            upper: document.getElementById('upper'),
            special: document.getElementById('special')
        };

        passwordInput.addEventListener('input', () => {
            const val = passwordInput.value;
            
            // Validate individual rules
            const isLengthValid = val.length >= 8;
            const isUpperValid = /[A-Z]/.test(val);
            const isSpecialValid = /[0-9]/.test(val) && /[^\w]/.test(val);

            // Update UI colors
            requirements.length.className = isLengthValid ? 'valid' : 'invalid';
            requirements.upper.className = isUpperValid ? 'valid' : 'invalid';
            requirements.special.className = isSpecialValid ? 'valid' : 'invalid';

            // Enable button only if all rules are met
            submitBtn.disabled = !(isLengthValid && isUpperValid && isSpecialValid);
        });
    </script>
</body>
</html>