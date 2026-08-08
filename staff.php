<?php 
include 'header.php'; 
include 'db_connect.php'; // Talk to the database

// --- NEW: Fetch Dynamic Header Settings ---
$settings = [];
$res_settings = $conn->query("SELECT * FROM site_settings");
if($res_settings) {
    while($s = $res_settings->fetch_assoc()) { 
        $settings[$s['setting_key']] = $s['setting_value']; 
    }
}
// --- END Settings Fetch ---

// 1. Fetch all staff members from the database
$staff_query = "SELECT * FROM staff ORDER BY sort_order ASC, name ASC";
$staff_result = $conn->query($staff_query);

// 2. Fetch testimonials from the database
$testimonial_query = "SELECT * FROM testimonials ORDER BY id ASC";
$testimonial_result = $conn->query($testimonial_query);

// Convert testimonials into the array format the JavaScript expects
$staff_testimonials = [];
if ($testimonial_result->num_rows > 0) {
    while($t_row = $testimonial_result->fetch_assoc()) {
        $staff_testimonials[] = [
            'name'   => $t_row['name'],
            'class' => $t_row['class_info'],
            'img'    => "images/" . $t_row['img'],
            'text'   => $t_row['content']
        ];
    }
}
?>

<?php 
  // Map settings for the Staff page
  $hero_bg_key = 'staff_hero_bg'; 
  $hero_badge  = $settings['staff_badge'] ?? 'OUR DEDICATED FACULTY';
  $hero_h1     = $settings['staff_hero_title'] ?? 'Staff Corner';
  $hero_p      = $settings['staff_hero_desc'] ?? 'Meet the professional educators and spiritual mentors who make Maxwell Academy a sanctuary for learning. Our staff are more than teachers; they are leaders dedicated to nurturing the head, the heart, and the hand of every student.';

  include 'hero_section.php'; 
?>

<section class="staff-directory">
    <div class="maa-container mb-50 tight-header">
        <div class="text-center mb-50">
            <span class="orange-label"><?php echo htmlspecialchars($settings['staff_section_small'] ?? 'Our Community'); ?></span>
            <h2 class="navy-title"><?php echo htmlspecialchars($settings['staff_section_main'] ?? 'Meet Our Dedicated Staff Members'); ?></h2>
            <p class="body-grey" style="max-width: 700px; margin: 0 auto;">
                <?php echo htmlspecialchars($settings['staff_section_sub'] ?? 'A team of professional Christian educators committed to excellence in academics and spiritual growth.'); ?>
            </p>
        </div>

        <div class="staff-grid">
            <?php if ($staff_result->num_rows > 0): ?>
                <?php while($member = $staff_result->fetch_assoc()): ?>
                <div class="staff-card-v2" onclick="openStaffModal('<?php echo addslashes($member['name']); ?>', '<?php echo $member['role']; ?>', '<?php echo addslashes($member['quals']); ?>', '<?php echo addslashes($member['skills']); ?>')">
                    <div class="staff-card-inner">
                        <img src="images/<?php echo $member['img']; ?>" alt="<?php echo $member['name']; ?>" class="staff-photo">
                        <div class="staff-info-overlay">
                            <div class="overlay-content">
                                <h3 class="staff-name"><?php echo $member['name']; ?></h3>
                                <p class="staff-role"><?php echo $member['role']; ?></p>
                                <div class="view-btn-container">
                                    <span class="view-btn">Full Profile <i class="fas fa-chevron-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="text-align: center; grid-column: 1/-1;">No staff members found. Please add them via the Admin Panel.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<div id="staffModal" class="modal-overlay">
    <div class="modal-content">
        <span class="close-modal" onclick="closeStaffModal()">&times;</span>
        <h2 id="modalName" class="navy-title" style="font-size: 2rem;"></h2>
        <p id="modalTitle" class="orange-label"></p>
        <hr class="modal-divider">
        <h4 class="navy-text">Professional Qualifications</h4>
        <p id="modalQuals" class="body-grey"></p>
        <h4 class="navy-text" style="margin-top: 20px;">Technical Skills</h4>
        <p id="modalSkills" class="body-grey"></p>
    </div>
</div>

<section id="testimonials" class="testimonials-section">
    <div class="testimonials-wrapper">
        <span class="section-tagline"><?php echo htmlspecialchars($settings['staff_test_tagline'] ?? 'TESTIMONIALS'); ?></span>
        <h2 class="section-heading"><?php echo htmlspecialchars($settings['staff_test_heading'] ?? 'Staff Stories'); ?></h2>
        <div class="testimonial-carousel">
            <button class="nav-btn prev-btn" id="prevBtn">❮</button>
            <button class="nav-btn next-btn" id="nextBtn">❯</button>
            <div class="testimonial-viewport">
                <div class="testimonial-track" id="testimonialTrack"></div>
            </div>
            <div class="active-testimonial-text" id="activeText"></div>
            <div class="carousel-dots" id="carouselDots">
                <?php foreach ($staff_testimonials as $index => $t): ?>
                    <span class="dot <?php echo ($index === 0) ? 'active' : ''; ?>"></span>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>

<script>
// Modal functions
function openStaffModal(name, title, quals, skills) {
    document.getElementById('modalName').innerText = name;
    document.getElementById('modalTitle').innerText = title;
    document.getElementById('modalQuals').innerText = quals;
    document.getElementById('modalSkills').innerText = skills; 
    document.getElementById('staffModal').style.display = 'flex';
    document.body.style.overflow = 'hidden'; 
}

function closeStaffModal() {
    document.getElementById('staffModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

window.onclick = function(event) {
    if (event.target == document.getElementById('staffModal')) closeStaffModal();
}

// Pass dynamic database testimonials to JS
const alumni = <?php echo json_encode($staff_testimonials); ?>;

document.addEventListener('DOMContentLoaded', function() {
    let currentIndex = 0; 
    // Adjust starting index based on available testimonials
    if(alumni.length > 0) currentIndex = 0; 

    const track = document.getElementById('testimonialTrack');
    const textArea = document.getElementById('activeText');

    function init() {
        if(alumni.length === 0) return;
        track.innerHTML = '';
        alumni.forEach((person, index) => {
            const card = document.createElement('div');
            card.className = `testimonial-card`;
            card.innerHTML = `
                <div class="alumni-photo" style="background-image: url('${person.img}')"></div>
                <h4>${person.name}</h4>
                <span>${person.class}</span>
                <div class="stars">★★★★★</div>
            `;
            card.addEventListener('click', () => jumpTo(index));
            track.appendChild(card);
        });
        update();
    }

    function update() {
        if(alumni.length === 0) return;
        const cards = document.querySelectorAll('.testimonial-card');
        const dots = document.querySelectorAll('.dot');
        const cardWidth = cards[0].offsetWidth;
        const offset = (track.parentElement.offsetWidth / 2) - (cardWidth / 2) - (currentIndex * cardWidth);
        track.style.transform = `translateX(${offset}px)`;
        cards.forEach((card, idx) => card.classList.toggle('active', idx === currentIndex));
        dots.forEach((dot, idx) => dot.classList.toggle('active', idx === currentIndex));
        textArea.style.opacity = 0;
        setTimeout(() => {
            textArea.innerText = alumni[currentIndex].text;
            textArea.style.opacity = 1;
        }, 300);
    }

    function navigate(dir) {
        if (dir === 'next') currentIndex = (currentIndex + 1) % alumni.length;
        else currentIndex = (currentIndex - 1 + alumni.length) % alumni.length;
        update();
    }

    function jumpTo(idx) { currentIndex = idx; update(); }

    document.getElementById('prevBtn').addEventListener('click', () => navigate('prev'));
    document.getElementById('nextBtn').addEventListener('click', () => navigate('next'));
    
    window.addEventListener('resize', update);
    init();
    setInterval(() => { if(alumni.length > 0) navigate('next'); }, 7000);
});
</script>