<div id="timeoutModal" style="display:none; position: fixed; z-index: 10000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.8); justify-content: center; align-items: center; font-family: sans-serif;">
    <div style="background: white; padding: 40px; border-radius: 15px; max-width: 400px; width: 90%; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.5);">
        <div style="color: #d47019; font-size: 40px; margin-bottom: 20px;">
            <i class="fas fa-clock"></i>
        </div>
        <h2 style="color: #002D62; margin: 0 0 10px 0;">Are you still there?</h2>
        <p style="color: #555; line-height: 1.5;">You've been inactive. To protect your security, you will be logged out in:</p>
        
        <div id="countdownTimer" style="font-size: 60px; font-weight: bold; color: #cc0000; margin: 20px 0;">10</div>
        
        <button id="stayLoggedInBtn" style="background: #002D62; color: white; padding: 15px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; width: 100%; font-size: 16px; transition: 0.3s;">
            I'M STILL HERE
        </button>
    </div>
</div>

<script>
(function() {
    // CONFIG: 15 Minutes Inactivity + 10 Second Warning
    const WAIT_TIME = 8 * 60 * 1000; 
    const WARNING_TIME = 10;
    
    let idleTimer;
    let countdownInterval;
    let secondsLeft = WARNING_TIME;

    const modal = document.getElementById('timeoutModal');
    const display = document.getElementById('countdownTimer');
    const btn = document.getElementById('stayLoggedInBtn');

    function resetTimer() {
        clearTimeout(idleTimer);
        if (modal.style.display === 'none') {
            idleTimer = setTimeout(startWarning, WAIT_TIME);
        }
    }

    function startWarning() {
        modal.style.display = 'flex';
        secondsLeft = WARNING_TIME;
        display.textContent = secondsLeft;

        countdownInterval = setInterval(() => {
            secondsLeft--;
            display.textContent = secondsLeft;
            if (secondsLeft <= 0) {
                location.href = 'logout.php?reason=timeout';
            }
        }, 1000);
    }

    btn.onclick = function() {
        modal.style.display = 'none';
        clearInterval(countdownInterval);
        resetTimer();
        // Optional: Ping the server to refresh the PHP session
        fetch(window.location.href);
    };

    // Listen for any activity
    ['mousedown', 'mousemove', 'keydown', 'scroll', 'touchstart'].forEach(event => {
        document.addEventListener(event, resetTimer, true);
    });

    resetTimer();
})();
</script>