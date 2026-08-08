<?php 
include 'db_connect.php';
include 'header.php'; 

// Fetch site settings for the header text
$settings = [];
$res_settings = $conn->query("SELECT * FROM site_settings");
while($row = $res_settings->fetch_assoc()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

// Function to map categories to specific CSS classes
function getCategoryClass($category) {
    switch ($category) {
        case 'Maxwell Life': return 'tag-purple';
        case 'Mission Trips': return 'tag-blue';
        case 'School Events': return 'tag-yellow';
        case 'Camping & Trips': return 'tag-green';
        default: return 'tag-grey';
    }
}
?>

<?php 
  // Map settings for the Gallery page
  $hero_bg_key = 'gal_hero_bg'; 
  $hero_badge  = $settings['gal_badge'] ?? 'Our Memories Captured';
  $hero_h1     = $settings['gal_hero_title'] ?? 'Maxwell through the Lens';
  $hero_p      = $settings['gal_hero_desc'] ?? "Excellence isn't just taught; it’s lived. Browse our collection of memories...";

  include 'hero_section.php'; 
?>

<section class="gallery-body py-100">
    <div class="maa-container">
        <div class="text-center mb-50">
            <span class="orange-label" style="margin-bottom: 2px; display: block;"><?php echo htmlspecialchars($settings['gal_visual_label'] ?? 'Visual Legacy'); ?></span>
            <h2 class="navy-title" style="margin-top: 0; line-height: 1.2;"><?php echo htmlspecialchars($settings['gal_section_title'] ?? 'Explore Our Memories'); ?></h2>
        </div>

        <div class="filter-container">
            <button class="filter-btn active" onclick="filterGallery('all', this)">
                <i class="fas fa-th-large"></i> All Photos
            </button>
            <button class="filter-btn" onclick="filterGallery('Maxwell Life', this)">
                <i class="fas fa-heart"></i> Maxwell Life
            </button>
            <button class="filter-btn" onclick="filterGallery('Mission Trips', this)">
                <i class="fas fa-globe-africa"></i> Mission Trips
            </button>
            <button class="filter-btn" onclick="filterGallery('School Events', this)">
                <i class="fas fa-calendar-check"></i> School Events
            </button>
            <button class="filter-btn" onclick="filterGallery('Camping & Trips', this)">
                <i class="fas fa-campground"></i> Camping & Trips
            </button>
        </div>

        <div class="gallery-grid" id="galleryGrid">
            <?php
            // Pull ALL gallery photos to ensure category filters work
            $res_gallery = $conn->query("SELECT * FROM gallery ORDER BY id DESC");

            if ($res_gallery->num_rows > 0):
                while($item = $res_gallery->fetch_assoc()):
                    $catClass = getCategoryClass($item['category']);
                    // If it's not featured, we add a class 'hidden-initially' to hide it on 'All'
                    $featuredClass = ($item['is_featured'] == 1) ? 'is-featured' : 'not-featured';
                    $initialStyle = ($item['is_featured'] == 1) ? 'display: block;' : 'display: none;';
            ?>
                <div class="gallery-item <?php echo $featuredClass; ?>" 
                     data-category="<?php echo htmlspecialchars($item['category']); ?>" 
                     style="<?php echo $initialStyle; ?>">
                    <img src="<?php echo htmlspecialchars($item['image_path']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
                    <div class="category-tag <?php echo $catClass; ?>"><?php echo htmlspecialchars($item['category']); ?></div>
                    <div class="item-overlay">
                        <div class="overlay-info">
                            <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                            <p><?php echo htmlspecialchars($item['description']); ?></p>
                            <div class="rating"><i class="fas fa-star"></i> 5.0</div>
                        </div>
                    </div>
                </div>
            <?php 
                endwhile; 
            else:
                echo "<p style='text-align:center; grid-column: 1/-1;'>No photos found in the gallery.</p>";
            endif; 
            ?>
        </div>
    </div>
</section>

<section class="ready-section" style="background-color: #fff; padding: 100px 0 80px 0; text-align: center;">
    <div class="maa-container">
        <div class="tight-header mb-40">
            <span class="orange-label" style="letter-spacing: 2px;">
                <?php echo htmlspecialchars($settings['gal_ready_label'] ?? 'JOIN OUR COMMUNITY'); ?>
            </span>
            <h2 class="navy-title" style="font-size: 3rem; margin-bottom: 20px;">
                <?php echo htmlspecialchars($settings['gal_ready_title'] ?? 'Ready to Experience Maxwell Academy?'); ?>
            </h2>
            <p class="body-grey" style="max-width: 650px; margin: 0 auto; line-height: 1.6; font-size: 1.1rem;">
                <?php echo htmlspecialchars($settings['gal_ready_desc'] ?? 'Whether you are a prospective student, a parent, or an alum, there is always a place for you in our growing family.'); ?>
            </p>
        </div>
        <div class="cta-button-container" style="margin-top: 40px;">
            <a href="<?php echo htmlspecialchars($settings['gal_ready_btn_link'] ?? 'contact.php'); ?>" class="maa-btn-primary">
                <i class="fas fa-paper-plane" style="margin-right: 12px;"></i> 
                <?php echo htmlspecialchars($settings['gal_ready_btn_text'] ?? 'Plan Your Visit'); ?>
            </a>
        </div>
    </div>
</section>

<script>
function filterGallery(category, btn) {
    // Update active button
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    const items = document.querySelectorAll('.gallery-item');
    items.forEach(item => {
        if (category === 'all') {
            // In "All Photos", only show items marked as featured
            if (item.classList.contains('is-featured')) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        } else {
            // In specific categories, show EVERYTHING matching that category
            if (item.getAttribute('data-category') === category) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        }
    });
}
</script>

<?php include 'footer.php'; ?>