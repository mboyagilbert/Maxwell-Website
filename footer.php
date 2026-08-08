<?php 
// 1. Fetch General Settings
$settings_res = $conn->query("SELECT * FROM site_settings");
$set = [];
while($row = $settings_res->fetch_assoc()){ 
    $set[$row['setting_key']] = $row['setting_value']; 
}

// 2. Fetch Dynamic Lists
$quick_links = $conn->query("SELECT * FROM footer_links WHERE section = 'quick_links' ORDER BY id ASC");
$services = $conn->query("SELECT * FROM footer_links WHERE section = 'services' ORDER BY id ASC");

// 3. Logic for Footer Logo (Use footer-specific if it exists, otherwise header logo, otherwise default)
$footer_logo = !empty($set['footer_logo']) ? $set['footer_logo'] : (!empty($set['header_logo']) ? $set['header_logo'] : 'images/MAA-round-logo.png');
?>

<footer class="main-footer">
    <div class="footer-container">
        <div class="footer-col brand-col">
            <img src="<?= htmlspecialchars($footer_logo) ?>" alt="Maxwell Adventist Academy" class="footer-logo">
            <div class="brand-description">
                <p><?= htmlspecialchars($set['footer_description'] ?? 'Empowering students through academic excellence and spiritual growth since 1947.') ?></p>
            </div>
            <div class="social-links">
                <?php 
                $social_count = intval($set['social_count'] ?? 4);
                for($i=1; $i<=$social_count; $i++): 
                    $url  = $set["social{$i}_url"] ?? '';
                    $icon = $set["social{$i}_icon"] ?? '';
                    $name = $set["social{$i}_name"] ?? '';
                    
                    if(!empty($url)): 
                ?>
                    <a href="<?= htmlspecialchars($url) ?>" target="_blank" title="<?= htmlspecialchars($name) ?>">
                        <i class="fab <?= htmlspecialchars($icon) ?>"></i>
                    </a>
                <?php 
                    endif; 
                endfor; 
                ?>
            </div>
        </div>

        <div class="footer-col">
            <h3>Quick Links</h3>
            <ul class="footer-links">
                <?php while($link = $quick_links->fetch_assoc()): ?>
                    <li><i class="fas fa-chevron-right"></i><a href="<?= $link['link'] ?>"><?= htmlspecialchars($link['label']) ?></a></li>
                <?php endwhile; ?>
            </ul>
        </div>

        <div class="footer-col">
            <h3>Our Services</h3>
            <ul class="footer-links">
                <?php while($service = $services->fetch_assoc()): ?>
                    <li><i class="fas fa-check"></i><span><?= htmlspecialchars($service['label']) ?></span></li>
                <?php endwhile; ?>
            </ul>
        </div>

        <div class="footer-col">
            <h3>Contact Us</h3>
            <div class="contact-item">
                <i class="fas fa-map-marker-alt"></i>
                <span><?= nl2br(htmlspecialchars($set['footer_address'] ?? 'Magadi Road, Ongata Rongai Nairobi, Kenya')) ?></span>
            </div>
            <div class="contact-item">
                <i class="fas fa-phone"></i>
                <span><?= htmlspecialchars($set['footer_phone'] ?? '+254 (0) 123 456 789') ?></span>
            </div>
            <div class="contact-item">
                <i class="fas fa-envelope"></i>
                <span><?= htmlspecialchars($set['footer_email'] ?? 'info@maxwellacademy.ac.ke') ?></span>
            </div>
        </div>
    </div>
    
    </div> 
        <div class="footer-bottom" style="border-top: none; padding-top: 20px;">
            <div class="punchline" style="text-align: center; margin-bottom: 15px; font-weight: bold; color: #f39c12; letter-spacing: 1px; font-size: 0.9rem;">
                <?php 
                    $punchline = $set['footer_punchline'] ?? 'Engaging Minds • Building Character • Preparing for Eternity';
                    echo htmlspecialchars($punchline);
                ?>
            </div>
            <hr style="border: 0; border-top: 1px solid rgba(255,255,255,0.1); margin-bottom: 15px;">
            <p><?= htmlspecialchars($set['footer_copyright'] ?? '© ' . date("Y") . ' Maxwell Adventist Academy. All Rights Reserved.') ?></p>
        </div>
</footer>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // ... (Keep all your existing JavaScript here exactly as it was) ...
        const menuBtn = document.getElementById('mobile-menu-btn');
        const nav = document.getElementById('main-navigation');
        const dropdowns = document.querySelectorAll('.dropdown');

        if (menuBtn && nav) {
            menuBtn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                nav.classList.toggle('active');
                menuBtn.classList.toggle('open'); 
            });
        }

        dropdowns.forEach(dropdown => {
            const link = dropdown.querySelector('a');
            link.addEventListener('click', function(e) {
                if (window.innerWidth <= 992) {
                    e.preventDefault();
                    e.stopPropagation();
                    const isOpen = dropdown.classList.contains('open');
                    dropdowns.forEach(d => d.classList.remove('open'));
                    if (!isOpen) dropdown.classList.add('open');
                }
            });
        });

        document.addEventListener('click', function(e) {
            if (nav && !e.target.closest('.main-nav') && !e.target.closest('.menu-toggle')) {
                nav.classList.remove('active');
                dropdowns.forEach(d => d.classList.remove('open'));
                if(menuBtn) menuBtn.classList.remove('open');
            }
        });

        const header = document.querySelector('.site-header');
        const handleScroll = () => {
            if (window.scrollY > 10) header.classList.add('scrolled');
            else header.classList.remove('scrolled');
        };
        window.addEventListener('scroll', handleScroll);
        handleScroll();

        const contactForm = document.querySelector('.main-contact-form');
        if (contactForm) {
            contactForm.addEventListener('submit', function() {
                const btn = document.getElementById('submit-btn');
                const btnText = document.getElementById('btn-text');
                const btnLoader = document.getElementById('btn-loader');
                if(btn && btnText && btnLoader) {
                    btn.style.pointerEvents = "none";
                    btnText.style.display = 'none';
                    btnLoader.style.display = 'inline-block';
                }
            });
        }
    });

    window.onload = function() {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('status') === 'success') {
            const successMsg = document.getElementById('success-message');
            const backdrop = document.getElementById('backdrop');
            if (successMsg && backdrop) {
                successMsg.style.display = 'block';
                backdrop.style.display = 'block';
            }
            window.history.replaceState({}, document.title, window.location.pathname);
        }
    };

    function closeSuccess() {
        document.getElementById('success-message').style.display = 'none';
        document.getElementById('backdrop').style.display = 'none';
    }

    function openNewsModal() {
        document.getElementById('newsModal').style.display = 'flex';
    }
    function closeNewsModal() {
        document.getElementById('newsModal').style.display = 'none';
    }
</script>