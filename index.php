<?php 
include 'header.php'; 
include 'db_connect.php';

// 1. Fetch Urgent News
$urgent_query = "SELECT * FROM latest_news WHERE is_urgent = 1 LIMIT 1";
$urgent_result = $conn->query($urgent_query);
$urgent_news = $urgent_result->fetch_assoc();

// 2. Fetch all site settings into an associative array (Hero text, stats, highlights, etc.)
$settings = [];
$settings_res = $conn->query("SELECT * FROM site_settings");
if($settings_res) {
    while($row = $settings_res->fetch_assoc()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
}

// 3. Fetch Alumni Testimonials for the carousel
$alumni_list = [];
$test_res = $conn->query("SELECT * FROM alumni_testimonials ORDER BY id DESC");
if($test_res) {
    while($row = $test_res->fetch_assoc()) {
        // Mapping database fields to match your JavaScript expectations
        $alumni_list[] = [
            'name' => $row['name'],
            'class_year' => $row['class_info'],
            'testimonial_text' => $row['content'],
            'photo' => $row['img']
        ];
    }
}

// 4. Prepare Campus Highlights from Settings (Replacing the missing table query)
$highlights_list = [];
for($i = 1; $i <= 3; $i++) {
    if(!empty($settings["highlight{$i}_title"])) {
        $highlights_list[] = [
            'image' => $settings["highlight{$i}_img"] ?? '',
            'tagline' => $settings["highlight{$i}_cat"] ?? 'EXPERIENCE MORE',
            'title' => $settings["highlight{$i}_title"],
            'description' => $settings["highlight{$i}_desc"] ?? ''
        ];
    }
}
?>

<style>
    /* Urgent News Banner Styles */
    .urgent-banner {
        background: #d47019 !important; 
        color: white !important;
        padding: 8px 0 !important;
        cursor: pointer !important;
        text-align: center !important;
        width: 100%;
        position: fixed; 
        top: 0;
        left: 0;
        z-index: 10001;
        display: block !important;
        font-size: 0.85rem !important;
    }
    
    .has-banner .site-header { margin-top: 36px !important; }
    .has-banner .hero-section { margin-top: 0 !important; }

    .pulse-icon {
        height: 8px; width: 8px;
        background-color: white;
        border-radius: 50%;
        display: inline-block;
        margin-right: 8px;
        box-shadow: 0 0 0 rgba(255,255,255, 0.4);
        animation: pulse-alert 2s infinite;
    }
    @keyframes pulse-alert {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(255,255,255, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(255,255,255, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(255,255,255, 0); }
    }
    
    .modal-overlay {
        display: none; 
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0,0,0,0.85);
        z-index: 100000;
        justify-content: center;
        align-items: flex-start; 
        overflow-y: auto; 
        padding: 80px 20px 20px 20px;
    }

    .modal-content-box {
        background: white; 
        padding: 30px; 
        max-width: 600px; 
        width: 100%; 
        border-radius: 12px; 
        position: relative; 
        color: #333; 
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        margin-bottom: 40px;
    }

    .close-modal {
        position: fixed; 
        top: 20px; right: 20px; 
        font-size: 45px; 
        cursor: pointer; 
        color: white !important; 
        z-index: 100001; 
    }

    #hero .hero-subtitle span.delay {
        color: rgb(255, 145, 0) !important;
        display: inline !important;
        visibility: visible !important;
    }

    .modal-apply-btn {
        display: inline-block;
        background: #002D62;
        color: white !important;
        padding: 15px 35px;
        text-decoration: none !important;
        border-radius: 30px;
        font-weight: bold;
        margin-top: 25px;
        transition: 0.3s;
    }
    .modal-apply-btn:hover { background: #d47019; }

    /* SERVICES GRID STYLES */
    .services-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 25px;
        margin-top: 40px;
    }

    .service-card {
        background: #fff;
        border-radius: 15px;
        padding: 40px 30px;
        text-align: left;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        transition: transform 0.3s ease;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        border: 1px solid #f0f0f0;
    }

    .service-card:hover {
        transform: translateY(-10px);
    }

    .service-icon {
        background: #fff4e6;
        color: #ff9100;
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 20px;
    }

    .service-card h3 {
        color: #001a3d;
        font-size: 1.5rem;
        margin-bottom: 15px;
        font-weight: 800;
    }

    .service-card p {
        color: #666;
        line-height: 1.6;
        margin-bottom: 25px;
        font-size: 0.95rem;
    }

    .learn-more {
        color: #ff9100;
        text-decoration: none;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: gap 0.3s;
    }

    .learn-more:hover { gap: 12px; }

    /* CAMPUS HIGHLIGHTS STYLES */
    .highlights-section {
        padding: 80px 0;
        background: #fff;
    }
    .highlights-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        margin-top: 40px;
    }
    .highlight-card {
        position: relative;
        height: 450px;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    .highlight-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    .highlight-card:hover .highlight-image {
        transform: scale(1.1);
    }
    .highlight-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 40px 25px 25px;
        background: linear-gradient(transparent, rgba(0,0,0,0.9));
        color: white;
    }
    .highlight-tag {
        color: #ff9100;
        font-size: 0.75rem;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        margin-bottom: 10px;
        display: block;
    }
    .highlight-card h3 {
        font-size: 1.8rem;
        font-weight: 800;
        margin-bottom: 10px;
    }
    .highlight-card p {
        font-size: 0.9rem;
        opacity: 0.9;
        line-height: 1.5;
    }
</style>

<?php if ($urgent_news): ?>
    <style>
        /* Ensuring the close button is always visible and clickable */
        .close-news-modal {
            position: absolute;
            right: 20px;
            top: 15px;
            font-size: 35px;
            font-weight: bold;
            color: #333;
            cursor: pointer;
            z-index: 10002;
            line-height: 1;
        }
        .close-news-modal:hover { color: #d47019; }
    </style>

    <script>
        document.body.classList.add('has-banner');
        
        function openNewsModal() {
            document.getElementById('newsModal').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
        
        function closeNewsModal() {
            document.getElementById('newsModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    </script>

    <div class="urgent-banner" onclick="openNewsModal()" style="cursor:pointer; background:#d47019; color:white; padding:10px 0;">
        <div class="maa-container">
            <span class="pulse-icon"></span>
            <strong>LATEST:</strong> <?php echo htmlspecialchars($urgent_news['title']); ?> 
            <span style="text-decoration:underline; margin-left:10px;">Read More →</span>
        </div>
    </div>

    <div id="newsModal" class="modal-overlay" style="display:none; position:fixed; z-index:999999; left:0; top:0; width:100%; height:100%; background:rgba(0,0,0,0.85); justify-content:center; align-items:center;">
        <div class="modal-content-box" style="background:white; padding:40px; border-radius:15px; max-width:650px; width:90%; position:relative; max-height:85vh; overflow-y:auto; box-shadow:0 10px 30px rgba(0,0,0,0.5); text-align: center;">
            
            <span class="close-news-modal" onclick="closeNewsModal()">&times;</span>
            
            <h2 style="color:#002D62; margin:0 0 10px 0; font-size:1.85rem; font-family: sans-serif;">
                <?php echo htmlspecialchars($urgent_news['title']); ?>
            </h2>
            <p style="color:#d47019; font-weight:bold; margin-bottom:15px;">
                <?php echo date("F j, Y", strtotime($urgent_news['publish_date'])); ?>
            </p>
            
            <hr style="border:0; border-top:1px solid #eee; margin-bottom:20px;">
            
            <div style="color:#333; line-height:1.7; font-size:1.1rem; margin-bottom:30px; text-align:center; max-width: 500px; margin-left: auto; margin-right: auto;">
                <?php echo htmlspecialchars($urgent_news['content']); ?>
            </div>
            
            <?php if (!empty($urgent_news['button_link'])): ?>
                <div style="text-align:center; padding-top:20px; border-top:1px solid #eee;">
                    <a href="<?php echo htmlspecialchars($urgent_news['button_link']); ?>" target="_blank" 
                       style="background:#002D62; color:white; padding:15px 35px; border-radius:30px; text-decoration:none; font-weight:bold; display:inline-block;">
                       CLICK HERE TO APPLY
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>


<?php 
    $hero_bg = !empty($settings['hero_bg']) ? $settings['hero_bg'] : 'assets/img/hero-default.jpg'; 
?>

<style>
    /* This targets the "wallpaper" layer specifically */
    #hero::before {
        background: url('<?php echo $hero_bg; ?>') center/cover no-repeat !important;
        /* This ensures the animation only scales the image, not the whole section */
        animation: zoomInOut 15s infinite alternate ease-in-out !important;
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        z-index: 1;
    }
</style>

<section id="hero" class="admissions-hero">
    <div class="floating-icons-container">
        <i class="fas fa-graduation-cap floating-icon pos-1"></i>
    </div>

    <div class="badge-container">
        <div class="moving-icon">
            <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="50" cy="50" r="45" stroke="currentColor" stroke-width="2" stroke-dasharray="4 4" />
                <path d="M50 20V30M50 70V80M20 50H30M70 50H80M28.8 28.8L35.9 35.9M64.1 64.1L71.2 71.2M28.8 71.2L35.9 64.1M64.1 28.8L71.2 35.9" 
                    stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
            </svg>
        </div>
        <span class="badge-text"><?php echo htmlspecialchars($settings['hero_badge'] ?? 'EDUCATING FOR ETERNITY'); ?></span>
    </div>

    <div class="hero-content">
        <h1 class="hero-title"><?php echo htmlspecialchars($settings['school_name'] ?? 'Maxwell Adventist Academy'); ?></h1>
        <p class="hero-subtitle typewriter">
            <?php echo $settings['hero_subtitle'] ?? 'A <span class="delay">Seventh-Day Adventist</span> International School'; ?>
        </p>
        
        <div class="stats">
            <div class="stat-item">
                <span class="icon-circle"><i class="<?php echo htmlspecialchars($settings['icon_founded'] ?? 'fas fa-calendar-alt'); ?>"></i></span>
                <div class="stat-info">
                    <span class="highlight"><?php echo htmlspecialchars($settings['stat_founded'] ?? '1947'); ?></span>
                    <span class="label"><?php echo htmlspecialchars($settings['label_founded'] ?? 'Founded'); ?></span>
                </div>
            </div>

            <div class="stat-item">
                <span class="icon-circle"><i class="<?php echo htmlspecialchars($settings['icon_teachers'] ?? 'fas fa-chalkboard-teacher'); ?>"></i></span>
                <div class="stat-info">
                    <span class="highlight"><?php echo htmlspecialchars($settings['stat_teachers'] ?? '20+'); ?></span>
                    <span class="label"><?php echo htmlspecialchars($settings['label_teachers'] ?? 'Certified Teachers'); ?></span>
                </div>
            </div>

            <div class="stat-item">
                <span class="icon-circle"><i class="<?php echo htmlspecialchars($settings['icon_alumni'] ?? 'fas fa-graduation-cap'); ?>"></i></span>
                <div class="stat-info">
                    <span class="highlight"><?php echo htmlspecialchars($settings['stat_alumni'] ?? '1200+'); ?></span>
                    <span class="label"><?php echo htmlspecialchars($settings['label_alumni'] ?? 'Graduated Students'); ?></span>
                </div>
            </div>

            <div class="stat-item">
                <span class="icon-circle"><i class="<?php echo htmlspecialchars($settings['icon_countries'] ?? 'fas fa-globe'); ?>"></i></span>
                <div class="stat-info">
                    <span class="highlight"><?php echo htmlspecialchars($settings['stat_countries'] ?? '22+'); ?></span>
                    <span class="label"><?php echo htmlspecialchars($settings['label_countries'] ?? 'Represented Countries'); ?></span>
                </div>
            </div>
        </div>
        
        <div class="scroll-indicator">
            <div class="down-arrow">
                <i class="fas fa-chevron-down"></i>
                <div class="pulse-ring"></div>
            </div>
            <a href="#services" class="cta"><?php echo htmlspecialchars($settings['hero_cta_text'] ?? 'Click to Explore'); ?></a>
        </div>
    </div>
</section>

<section id="services" class="services-section" style="padding: 100px 0; background: #fafafa;">
    <div class="maa-container" style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
        <div style="text-align: center; margin-bottom: 50px;">
            <span class="section-tagline" style="color: #ff9100; font-weight: 800; letter-spacing: 2px; font-size: 0.85rem;">
                <?php echo htmlspecialchars($settings['offer_tagline'] ?? 'WHAT WE OFFER'); ?>
            </span>
            <h2 class="section-heading" style="color: #001a3d; font-size: 3rem; font-weight: 900; margin-top: 10px;">
                <?php echo htmlspecialchars($settings['offer_heading'] ?? 'The Maxwell Experience'); ?>
            </h2>
            <p style="max-width: 700px; margin: 20px auto; color: #666;">
                <?php echo htmlspecialchars($settings['offer_description'] ?? 'Comprehensive faith-based education designed to nurture holistic growth, academic excellence, and character development.'); ?>
            </p>
        </div>
        
        <div class="services-grid">
            <?php 
            for($i = 1; $i <= 6; $i++): 
                $title_key = "service{$i}_title";
                $desc_key = "service{$i}_desc";
                $link_key = "service{$i}_link";
                $icon_key = "service{$i}_icon"; // New key
                
                $default_icons = ['fa-door-open', 'fa-book', 'fa-home', 'fa-running', 'fa-pray', 'fa-hands-helping'];
                $default_titles = ['', 'Admissions', 'Academics', 'Boarding Life', 'Extracurriculars', 'Spiritual Life', 'Service & Outreach'];
                
                $display_title = $settings[$title_key] ?? $default_titles[$i];
                $display_icon = $settings[$icon_key] ?? $default_icons[$i-1];
                
                if(!empty($display_title)):
            ?>
            <div class="service-card">
                <div class="card-content">
                    <div class="service-icon"><i class="fas <?php echo htmlspecialchars($display_icon); ?>"></i></div>
                    <h3><?php echo htmlspecialchars($display_title); ?></h3>
                    <p><?php echo htmlspecialchars($settings[$desc_key] ?? 'Description not set in database.'); ?></p>
                </div>
                <a href="<?php echo htmlspecialchars($settings[$link_key] ?? 'contact.php'); ?>" class="learn-more">Learn More <i class="fas fa-arrow-right"></i></a>
            </div>
            <?php endif; endfor; ?>
        </div>
    </div>
</section>

<div style="clear: both;"></div>

<section id="highlights" class="highlights-section" style="padding: 100px 0; background: #ffffff; width: 100%; display: block !important;">
    <div class="highlights-container-unique" style="max-width: 1200px; margin: 0 auto; padding: 0 20px; display: block !important;">
        
        <div style="text-align: center; margin-bottom: 50px; display: block;">
            <span style="color: #ff9100; font-weight: 800; letter-spacing: 2px; font-size: 13px; text-transform: uppercase; display: block;">
                <?php echo htmlspecialchars($settings['highlights_tagline'] ?? 'EXPERIENCE MORE'); ?>
            </span>
            <h2 style="color: #001a3d; font-size: 3rem; font-weight: 900; margin-top: 10px; font-family: 'Montserrat', sans-serif; display: block;">
                <?php echo htmlspecialchars($settings['highlights_heading'] ?? 'Campus Highlights'); ?>
            </h2>
        </div>

        <div class="highlights-grid" style="
            display: grid !important; 
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)) !important; 
            gap: 30px; 
            width: 100%; 
            margin-top: 50px;">
            
            <?php foreach($highlights_list as $highlight): ?>
            <div class="highlight-card" style="height: 500px; border-radius: 20px; overflow: hidden; position: relative; box-shadow: 0 15px 35px rgba(0,0,0,0.1); display: block;">
                
                <div class="highlight-image" style="
                    width: 100%; 
                    height: 100%; 
                    background-image: url('<?php echo htmlspecialchars($highlight['image']); ?>'); 
                    background-size: cover; 
                    background-position: center; 
                    display: flex; 
                    align-items: flex-end;">
                    
                    <div class="highlight-overlay" style="
                        background: linear-gradient(to top, rgba(4, 0, 34, 0.98) 0%, rgba(4, 0, 34, 0.75) 45%, transparent 100%); 
                        padding: 45px 30px; 
                        width: 100%; 
                        color: #ffffff;">
                        
                        <span style="color: #ff9100; font-weight: 800; font-size: 13px; text-transform: uppercase; letter-spacing: 2px; display: block; margin-bottom: 8px; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.9);">
                            <?php echo htmlspecialchars($highlight['tagline']); ?>
                        </span>
                        
                        <h3 style="font-family: 'Montserrat', sans-serif; font-size: 30px; font-weight: 900; margin: 5px 0; color: #ffffff; text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.5);">
                            <?php echo htmlspecialchars($highlight['title']); ?>
                        </h3>
                        
                        <p style="font-size: 16px; line-height: 1.5; opacity: 0.9; color: #f0f0f0; margin: 0;">
                            <?php echo htmlspecialchars($highlight['description']); ?>
                        </p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<div style="clear: both;"></div>


<section id="why-join" class="why-join-section">
    <div class="container why-join-wrapper">
        <span class="section-tagline light">
            <?php echo htmlspecialchars($settings['why_join_tagline'] ?? 'CHOOSE EXCELLENCE'); ?>
        </span>
        <h2 class="section-heading light">
            <?php echo htmlspecialchars($settings['why_join_heading'] ?? 'Why Join Maxwell?'); ?>
        </h2>
        
        <div class="why-join-grid">
    <?php for($i=1; $i<=3; $i++): 
        // We define the keys clearly to match manage_home.php
        $title_key = "why_join_p" . $i . "_title";
        $desc_key  = "why_join_p" . $i . "_desc";
        $icon_key  = "why_join_p" . $i . "_icon";
        
        // Fetch values, fallback to generic text if empty
        $title = $settings[$title_key] ?? "Pillar $i";
        $desc  = $settings[$desc_key]  ?? "Description not set.";
        $icon  = $settings[$icon_key]  ?? "fas fa-star";
    ?>
        <div class="why-item">
            <div class="why-icon">
                <i class="<?php echo htmlspecialchars($icon); ?>"></i>
            </div>
            <h3><?php echo htmlspecialchars($title); ?></h3>
            <p><?php echo htmlspecialchars($desc); ?></p>
        </div>
    <?php endfor; ?>
</div>
    </div>
</section>


<section id="famous-events" class="events-section">
    <div class="container events-wrapper">
        <span class="section-tagline"><?php echo htmlspecialchars($settings['events_tagline'] ?? 'UNFORGETTABLE MOMENTS'); ?></span>
        <h2 class="section-heading"><?php echo htmlspecialchars($settings['events_heading'] ?? 'Maxwell Famous Events'); ?></h2>
        <p class="section-subheading"><?php echo htmlspecialchars($settings['events_subheading'] ?? 'Experience the traditions that make our community unique'); ?></p>
        
        <div class="events-grid">
            <?php 
            $events_count = intval($settings['events_count'] ?? 3);
            for($i=1; $i<=$events_count; $i++): 
                $img = !empty($settings['event'.$i.'_img']) ? $settings['event'.$i.'_img'] : 'assets/img/default-event.jpg';
                $label = $settings['event'.$i.'_label'] ?? 'Category';
                $title = $settings['event'.$i.'_title'] ?? 'Event Title';
                $desc = $settings['event'.$i.'_desc'] ?? 'Event description goes here.';
            ?>
            <div class="event-card">
                <div class="event-image-bg" style="background-image: url('<?php echo $img; ?>');">
                    <div class="event-overlay-content">
                        <span class="event-label"><?php echo htmlspecialchars($label); ?></span>
                        <h3><?php echo htmlspecialchars($title); ?></h3>
                        <p><?php echo htmlspecialchars($desc); ?></p>
                    </div>
                </div>
            </div>
            <?php endfor; ?>
        </div>
    </div>
</section>

<section id="achievement-stats" class="stats-counter-section">
    <div class="stats-counter-wrapper">
        <?php for($i=1; $i<=4; $i++): 
            // Fetch values from settings using the keys from manage_home.php
            $stat_val = $settings['achieve_v'.$i] ?? '0';
            $stat_label = $settings['achieve_l'.$i] ?? 'Label';
            $stat_icon = $settings['achieve_i'.$i] ?? 'fas fa-star';
        ?>
        <div class="counter-item">
            <div class="counter-icon">
                <i class="<?php echo htmlspecialchars($stat_icon); ?>"></i>
            </div>
            
            <h2 class="counter" data-target="<?php echo (int)filter_var($stat_val, FILTER_SANITIZE_NUMBER_INT); ?>">
                1
            </h2>
            
            <p><?php echo htmlspecialchars($stat_label); ?></p>
        </div>
        <?php endfor; ?>
    </div>
</section>

<section id="testimonials" class="testimonials-section">
    <div class="testimonials-wrapper">
        <span class="section-tagline"><?php echo htmlspecialchars($settings['alumni_test_tagline'] ?? 'TESTIMONIALS'); ?></span>
        <h2 class="section-heading"><?php echo htmlspecialchars($settings['alumni_test_heading'] ?? 'Alumni Stories'); ?></h2>

        <div class="testimonial-carousel">
            <button class="nav-btn prev-btn" id="prevBtn">❮</button>
            <button class="nav-btn next-btn" id="nextBtn">❯</button>

            <div class="testimonial-viewport">
                <div class="testimonial-track" id="testimonialTrack">
                    </div>
            </div>
            <div class="active-testimonial-text" id="activeText"></div>
            <div class="carousel-dots" id="carouselDots"></div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    
    // --- 1. DYNAMIC ACHIEVEMENT COUNTERS ---
    const counters = document.querySelectorAll('.counter');
    const runCounter = () => {
        counters.forEach(counter => {
            const updateCount = () => {
                const target = +counter.getAttribute('data-target');
                const count = +counter.innerText.replace('+', '');
                const speed = 200; 
                const inc = target / speed;

                if (count < target) {
                    counter.innerText = Math.ceil(count + inc);
                    setTimeout(updateCount, 15);
                } else {
                    const val = target;
                    counter.innerText = (val === 1947) ? val : val + "+";
                }
            };
            updateCount();
        });
    };

    const observer = new IntersectionObserver((entries) => {
        if(entries[0].isIntersecting) { runCounter(); observer.disconnect(); }
    }, { threshold: 0.5 });

    const statsSection = document.querySelector('#achievement-stats');
    if(statsSection) observer.observe(statsSection);

    // --- 2. NEW TAG-AWARE TYPEWRITER FOR HERO SUBTITLE ---
    const subtitleEl = document.querySelector('.hero-subtitle.typewriter');
    if (subtitleEl) {
        const fullHTML = subtitleEl.innerHTML.trim();
        subtitleEl.innerHTML = ""; 
        subtitleEl.style.display = "block";

        let i = 0;
        const typeHTML = () => {
            if (i < fullHTML.length) {
                if (fullHTML[i] === '<') {
                    i = fullHTML.indexOf('>', i) + 1;
                } else {
                    i++;
                }
                subtitleEl.innerHTML = fullHTML.substring(0, i);
                setTimeout(typeHTML, 50);
            }
        };
        typeHTML();
    }

    // --- 3. ALUMNI TESTIMONIALS ---
    const alumni = <?php echo json_encode($alumni_list); ?>;
    let currentIndex = 0; 
    const track = document.getElementById('testimonialTrack');
    const textArea = document.getElementById('activeText');
    const dotsContainer = document.getElementById('carouselDots');

    function initAlumni() {
        if(!track || !alumni || alumni.length === 0) return;
        track.innerHTML = '';
        dotsContainer.innerHTML = '';

        alumni.forEach((person, index) => {
            const card = document.createElement('div');
            card.className = `testimonial-card`;
            const photoUrl = person.photo ? person.photo : 'images/default-user.png';
            card.innerHTML = `
                <div class="alumni-photo" style="background-image: url('${photoUrl}')"></div>
                <h4>${person.name}</h4>
                <span>${person.class_year}</span>
                <div class="stars">★★★★★</div>
            `;
            card.addEventListener('click', () => jumpTo(index));
            track.appendChild(card);

            const dot = document.createElement('span');
            dot.className = 'dot';
            dot.addEventListener('click', () => jumpTo(index));
            dotsContainer.appendChild(dot);
        });
        updateAlumni();
    }

    function updateAlumni() {
        const cards = document.querySelectorAll('.testimonial-card');
        const dots = document.querySelectorAll('.dot');
        if(!cards.length) return;
        
        const cardWidth = cards[0].offsetWidth;
        const offset = (track.parentElement.offsetWidth / 2) - (cardWidth / 2) - (currentIndex * cardWidth);
        track.style.transform = `translateX(${offset}px)`;

        cards.forEach((card, idx) => card.classList.toggle('active', idx === currentIndex));
        dots.forEach((dot, idx) => dot.classList.toggle('active', idx === currentIndex));

        textArea.style.opacity = 0;
        setTimeout(() => {
            if(alumni[currentIndex]) {
                textArea.innerText = `“${alumni[currentIndex].testimonial_text}”`;
                textArea.style.opacity = 1;
            }
        }, 300);
    }

    function jumpTo(idx) { currentIndex = idx; updateAlumni(); resetTimer(); }
    function navigate(dir) {
        if (dir === 'next') currentIndex = (currentIndex + 1) % alumni.length;
        else currentIndex = (currentIndex - 1 + alumni.length) % alumni.length;
        updateAlumni();
        resetTimer();
    }

    let auto = setInterval(() => { if(alumni.length > 0) navigate('next'); }, 7000);
    function resetTimer() { clearInterval(auto); auto = setInterval(() => navigate('next'), 7000); }

    document.getElementById('prevBtn')?.addEventListener('click', () => navigate('prev'));
    document.getElementById('nextBtn')?.addEventListener('click', () => navigate('next'));

    window.addEventListener('resize', updateAlumni);
    initAlumni();
});
</script>