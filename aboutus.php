<?php 
include 'header.php'; 
include 'db_connect.php';

// Fetch all settings from the database
$res = $conn->query("SELECT * FROM site_settings");
$current = [];
if ($res) {
    while($row = $res->fetch_assoc()){ 
        $current[$row['setting_key']] = $row['setting_value']; 
    }
}

// Fallback background for hero if none is uploaded
$hero_bg = !empty($current['about_hero_bg']) ? $current['about_hero_bg'] : 'images/about-hero.jpg';
?>

<style>
    /* Dynamic Hero Background */
    .admissions-hero {
        background: url('<?= $hero_bg ?>') no-repeat center center/cover;
    }
</style>

<?php 
  // Map settings for the About page
  $hero_bg_key = 'about_hero_bg'; 
  $hero_badge  = $current['about_hero_badge'] ?? 'ABOUT MAXWELL';
  $hero_h1     = $current['about_hero_title'] ?? 'The Maxwell Story';
  $hero_p      = $current['about_hero_desc'] ?? 'Empowering students through academic excellence and spiritual growth.';

  include 'hero_section.php'; 
?>

<section class="maa-about-intro">
    <div class="maa-container">
        <div class="maa-split-row">
            <div class="maa-col-image">
                <div class="image-wrapper">
                    <img src="<?= !empty($current['about_main_img']) ? $current['about_main_img'] : 'images/admissions.jpg' ?>" alt="Maxwell Campus" class="maa-main-img">
                    <div class="maa-mini-badge">
                        <span class="badge-num"><?= htmlspecialchars($current['about_exp_years'] ?? '79+') ?></span>
                        <span class="badge-txt">Years Excellence</span>
                    </div>
                </div>
            </div>

            <div class="maa-col-text mb-50 tight-header">
                <span class="small-caps-subtitle"><?= htmlspecialchars($current['about_intro_sub'] ?? 'WHO WE ARE') ?></span>
                <h2 class="navy-title"><?= htmlspecialchars($current['about_intro_title'] ?? 'About Maxwell Adventist Academy') ?></h2>
                <p class="body-grey"><?= nl2br(htmlspecialchars($current['about_intro_p1'] ?? '')) ?></p>
                <p class="body-grey"><?= nl2br(htmlspecialchars($current['about_intro_p2'] ?? '')) ?></p>
                
                <div class="maa-feature-grid">
                    <div class="feature-item">
                        <i class="fas fa-check-circle"></i>
                        <div class="feature-content">
                            <strong class="navy-text"><?= htmlspecialchars($current['feat1_title'] ?? 'Expert Faculty') ?></strong>
                            <p class="body-grey-small"><?= htmlspecialchars($current['feat1_desc'] ?? 'Professional Christian educators') ?></p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-check-circle"></i>
                        <div class="feature-content">
                            <strong class="navy-text"><?= htmlspecialchars($current['feat2_title'] ?? 'Holistic Growth') ?></strong>
                            <p class="body-grey-small"><?= htmlspecialchars($current['feat2_desc'] ?? 'Physical, Mental & Spiritual') ?></p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-check-circle"></i>
                        <div class="feature-content">
                            <strong class="navy-text"><?= htmlspecialchars($current['feat3_title'] ?? 'Global Alumni') ?></strong>
                            <p class="body-grey-small"><?= htmlspecialchars($current['feat3_desc'] ?? 'Connected worldwide network') ?></p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-check-circle"></i>
                        <div class="feature-content">
                            <strong class="navy-text"><?= htmlspecialchars($current['feat4_title'] ?? 'Safe Environment') ?></strong>
                            <p class="body-grey-small"><?= htmlspecialchars($current['feat4_desc'] ?? 'Gated, serene 60-acre campus') ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="maa-mission-philosophy">
    <div class="maa-container fc-flex-split">
        <div class="mission-box">
            <div class="mission-icon"><i class="fas fa-bullseye"></i></div>
            <h3 class="white-text">Our Mission</h3>
            <p class="white-p"><?= nl2br(htmlspecialchars($current['about_mission'] ?? '')) ?></p>
        </div>
        <div class="philosophy-box">
            <div class="mission-icon"><i class="fas fa-lightbulb"></i></div>
            <h3 class="white-text">Our Philosophy</h3>
            <p class="white-p"><?= nl2br(htmlspecialchars($current['about_philosophy'] ?? '')) ?></p>
        </div>
    </div>
</section>

<section class="maa-values-section">
    <div class="maa-container mb-50 tight-header">
        <div class="text-center mb-50">
            <span class="orange-label">WHAT DRIVES US</span>
            <h2 class="navy-title">Our Core Values</h2>
        </div>
        <div class="values-card-grid">
            <div class="v-card">
                <div class="v-icon"><i class="fas fa-cross"></i></div>
                <h4 class="navy-text">Spirituality</h4>
                <p class="body-grey"><?= htmlspecialchars($current['val_spirit_desc'] ?? '') ?></p>
            </div>
            <div class="v-card">
                <div class="v-icon"><i class="fas fa-star"></i></div>
                <h4 class="navy-text">Excellence</h4>
                <p class="body-grey"><?= htmlspecialchars($current['val_excel_desc'] ?? '') ?></p>
            </div>
            <div class="v-card">
                <div class="v-icon"><i class="fas fa-heart"></i></div>
                <h4 class="navy-text">Integrity</h4>
                <p class="body-grey"><?= htmlspecialchars($current['val_integ_desc'] ?? '') ?></p>
            </div>
            <div class="v-card">
                <div class="v-icon"><i class="fas fa-hands-helping"></i></div>
                <h4 class="navy-text">Service</h4>
                <p class="body-grey"><?= htmlspecialchars($current['val_serv_desc'] ?? '') ?></p>
            </div>
        </div>

        <div class="maa-stats-row">
            <div class="stat-box">
                <h3><span class="counter" data-target="<?= (int)($current['stat_alumni'] ?? 1200) ?>">0</span>+</h3>
                <p class="body-grey">Alumni Worldwide</p>
            </div>
            <div class="stat-box">
                <h3><span class="counter" data-target="<?= (int)($current['stat_nations'] ?? 22) ?>">0</span>+</h3>
                <p class="body-grey">Nations Represented</p>
            </div>
            <div class="stat-box">
                <h3><span class="counter" data-target="<?= (int)($current['stat_years'] ?? 79) ?>">0</span>+</h3>
                <p class="body-grey">Years Experience</p>
            </div>
            <div class="stat-box">
                <h3><span class="counter" data-target="<?= (int)($current['stat_dedication'] ?? 100) ?>">0</span>%</h3>
                <p class="body-grey">Dedication Rate</p>
            </div>
        </div>
    </div>
</section>

<section class="maa-ceo-section">
    <div class="maa-container">
        <div class="text-center mb-50 tight-header">
            <span class="orange-label">LEADERSHIP</span>
            <h2 class="navy-title">Meet Our Principal</h2>
        </div>
        <div class="ceo-card">
            <div class="ceo-img-side">
                <img src="<?= !empty($current['principal_img']) ? $current['principal_img'] : 'images/lari2.JPG' ?>" alt="Principal">
            </div>
            <div class="ceo-text-side">
                <h3 class="navy-text"><?= htmlspecialchars($current['principal_name'] ?? 'Lari Rusenescu') ?></h3>
                <span class="orange-label"><?= htmlspecialchars($current['principal_title'] ?? 'Principal') ?></span>
                <p class="body-grey"><?= nl2br(htmlspecialchars($current['principal_desc'] ?? '')) ?></p>
                <div class="ceo-quote">
                    <p class="body-grey">"<?= htmlspecialchars($current['principal_quote'] ?? '') ?>"</p>
                    <span class="orange-label2">- <?= htmlspecialchars($current['principal_name'] ?? 'Principal') ?></span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="maa-why-section">
    <div class="maa-container mb-50 tight-header">
        <div class="text-center mb-50">
            <span class="orange-label">WHY join US</span>
            <h2 class="navy-title">Why Choose Maxwell</h2>
        </div>
        <div class="why-grid">
            <div class="why-card">
                <i class="fas fa-user-check"></i> 
                <h4 class="navy-text"><?= htmlspecialchars($current['why1_title'] ?? 'Personalized Care') ?></h4>
                <p class="body-grey"><?= htmlspecialchars($current['why1_desc'] ?? '') ?></p>
            </div>
            <div class="why-card">
                <i class="fas fa-shield-alt"></i> 
                <h4 class="navy-text"><?= htmlspecialchars($current['why2_title'] ?? 'Safe & Secure') ?></h4>
                <p class="body-grey"><?= htmlspecialchars($current['why2_desc'] ?? '') ?></p>
            </div>
            <div class="why-card">
                <i class="fas fa-globe"></i> 
                <h4 class="navy-text"><?= htmlspecialchars($current['why3_title'] ?? 'Global Network') ?></h4>
                <p class="body-grey"><?= htmlspecialchars($current['why3_desc'] ?? '') ?></p>
            </div>
        </div>
    </div>
</section>

<section>    
    <div class="maa-cta-banner">
        <div class="maa-container">
            <h2 class="white-text"><?= htmlspecialchars($current['cta_about_title'] ?? 'Ready to Start Your Journey?') ?></h2>
            <p class="white-p"><?= htmlspecialchars($current['cta_about_desc'] ?? '') ?></p>
            <div class="cta-btns">
                <a href="<?= $current['cta_link1_url'] ?? 'contact.php' ?>" class="btn-orange">
                    <i class="fas fa-paper-plane"></i> <?= htmlspecialchars($current['cta_link1_text'] ?? 'Get in Touch') ?>
                </a>
                <a href="<?= $current['cta_link2_url'] ?? 'admissions.php' ?>" class="btn-outline">
                    <?= htmlspecialchars($current['cta_link2_text'] ?? 'View Admissions') ?>
                </a>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const counters = document.querySelectorAll('.counter');
    const speed = 200; 

    const startCounting = (entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counter = entry.target;
                const updateCount = () => {
                    const target = +counter.getAttribute('data-target');
                    const count = +counter.innerText;
                    const inc = target / speed;

                    if (count < target) {
                        counter.innerText = Math.ceil(count + inc);
                        setTimeout(updateCount, 20);
                    } else {
                        counter.innerText = target;
                    }
                };
                updateCount();
                observer.unobserve(counter);
            }
        });
    };

    const options = { threshold: 1.0 };
    const observer = new IntersectionObserver(startCounting, options);
    counters.forEach(counter => observer.observe(counter));
});
</script>

<script>
// Original Mobile Navigation Script (Same as your provided code)
document.addEventListener('DOMContentLoaded', function () {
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
        if (header) {
            if (window.scrollY > 10) header.classList.add('scrolled');
            else header.classList.remove('scrolled');
        }
    };
    window.addEventListener('scroll', handleScroll);
    handleScroll();
});
</script>

<?php include 'footer.php'; ?>