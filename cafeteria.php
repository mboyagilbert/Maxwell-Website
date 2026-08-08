<?php 
include 'db_connect.php';
include 'header.php'; 

// Fetch current data
$res = $conn->query("SELECT * FROM cafeteria_settings");
$d = [];
if ($res) {
    while($row = $res->fetch_assoc()) { 
        $d[$row['meta_key']] = $row['meta_value']; 
    }
}
?>

<?php 
  // Map settings for the Cafeteria page
  $hero_bg_key = 'cafeteria_hero_bg'; 
  $hero_badge  = $d['hero_badge'] ?? 'THE CAFETERIA';
  $hero_h1     = $d['hero_title'] ?? 'Nourishing Body & Soul';
  $hero_p      = $d['hero_desc'] ?? 'The table is where our community comes together. From the morning sunrise breakfast to evening fellowship, we create a warm environment where students and staff share meals, laughter, and the spirit of the Maxwell family.';

  include 'hero_section.php'; 
?>

<section class="dining-intro" style="padding-top: 100px; padding-bottom: 20px;">
    <div class="maa-container">
        <div class="tight-header text-center" style="margin-bottom: 120px;">
            <span class="orange-label"><?= htmlspecialchars($d['intro_label'] ?? 'A Wholistic Plate') ?></span>
            <h2 class="navy-title"><?= htmlspecialchars($d['intro_title'] ?? 'Taste of Maxwell') ?></h2>
            <p class="body-grey" style="max-width: 750px; margin: 20px auto 0;">
                <?= htmlspecialchars($d['intro_desc'] ?? 'Dining at Maxwell is an experience of color, health, and community. We believe that what we eat transforms how we think and feel, which is why our kitchen is the heart of campus vitality.') ?>
            </p>
        </div>
    </div>
</section>

<section class="dining-experience" style="padding-bottom: 100px;">
    <div class="maa-container">
        
        <div class="main-feature-box" style="margin-bottom: 100px; position: relative;">
            <div class="feature-image" style="height: 500px; border-radius: 30px; overflow: hidden; box-shadow: 0 30px 60px rgba(0,0,0,0.15);">
                <img src="<?= $d['f1_img'] ?? 'images/Caf2.JPG' ?>" alt="Maxwell Dining Hall" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
            <div class="floating-caption" style="position: absolute; bottom: -40px; right: 40px; background: white; padding: 40px; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.1); max-width: 400px;">
                <h3 class="navy-title" style="font-size: 1.8rem;"><?= htmlspecialchars($d['f1_title'] ?? 'The Gathering Place') ?></h3>
                <p class="body-grey"><?= htmlspecialchars($d['f1_desc'] ?? 'Our spacious, sun-drenched dining hall is where friendships are forged over every meal.') ?></p>
            </div>
        </div>

        <div class="feature-row" style="margin-top: 150px;">
            <div class="feature-image">
                <img src="<?= $d['f2_img'] ?? 'images/caf9.jpg' ?>" alt="Nutritious Meals">
            </div>
            <div class="feature-text">
                <span class="step-number">02</span>
                <h3><?= htmlspecialchars($d['f2_title'] ?? 'Farm to Table') ?></h3>
                <p><?= htmlspecialchars($d['f2_desc'] ?? 'We prioritize fresh, local ingredients to create plant-based menus that are as delicious as they are nutritious.') ?></p>
            </div>
        </div>

        <div class="feature-row row-reverse">
            <div class="feature-image">
                <img src="<?= $d['f3_img'] ?? 'images/Caf6.jpg' ?>" alt="Salad Bar">
            </div>
            <div class="feature-text">
                <span class="step-number">03</span>
                <h3><?= htmlspecialchars($d['f3_title'] ?? 'The Salad Bar') ?></h3>
                <p><?= htmlspecialchars($d['f3_desc'] ?? 'Daily variety is key. Our students enjoy a vibrant selection of greens, fruits, and wholesome grains at every lunch.') ?></p>
            </div>
        </div>

        <div class="feature-row">
            <div class="feature-image">
                <img src="<?= $d['f4_img'] ?? 'images/caf7.JPG' ?>" alt="Students Eating">
            </div>
            <div class="feature-text">
                <span class="step-number">04</span>
                <h3><?= htmlspecialchars($d['f4_title'] ?? 'Family Style Fellowship') ?></h3>
                <p><?= htmlspecialchars($d['f4_desc'] ?? 'Meals are a social highlight. Faculty and students sit together, creating a true family atmosphere at every table.') ?></p>
            </div>
        </div>

        <div class="kitchen-team-section" style="margin-top: 100px; text-align: center; background: #002d5b; padding: 80px 40px; border-radius: 30px; color: white;">
            <div style="max-width: 600px; margin: 0 auto 50px;">
                <span style="color: #ff9100; font-weight: 700; text-transform: uppercase; letter-spacing: 2px;"><?= htmlspecialchars($d['team_label'] ?? 'Behind the Scenes') ?></span>
                <h2 style="color: white; font-size: 2.5rem; margin: 10px 0;"><?= htmlspecialchars($d['team_title'] ?? 'Meet Our Catering Team') ?></h2>
                <p style="color: #cbd5e0;"><?= htmlspecialchars($d['team_desc'] ?? 'Excellence starts in the kitchen. Our professional staff is dedicated to food safety, nutrition, and great taste.') ?></p>
            </div>
            <div class="feature-image" style="max-width: 900px; margin: 0 auto; border: 5px solid rgba(255,255,255,0.1);">
                <img src="<?= $d['team_img'] ?? 'images/caf10.JPG' ?>" alt="Catering Staff" style="width: 100%; border-radius: 15px;">
            </div>
        </div>

    </div>
</section>

<?php include 'footer.php'; ?>