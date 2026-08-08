<?php 
include 'db_connect.php'; 
include 'header.php'; 

// Fetch all settings from the database
$res = $conn->query("SELECT * FROM boys_dorm_settings");
$d = [];
if ($res) {
    while($row = $res->fetch_assoc()) { 
        $d[$row['meta_key']] = $row['meta_value']; 
    }
}
?>

<?php 
  // Map settings for the Boys Dorm page
  $hero_bg_key = 'boys_dorm_hero_bg'; 
  $hero_badge  = $d['hero_badge'] ?? 'TEGLER HALL';
  $hero_h1     = $d['hero_title'] ?? 'Boys to Men';
  $hero_p      = $d['hero_desc'] ?? '';

  include 'hero_section.php'; 
?>

<section class="dorm-intro py-100">
    <div class="maa-container">
        <div class="tight-header text-center" style="margin-bottom: 120px;">
            <span class="orange-label"><?= htmlspecialchars($d['intro_label'] ?? 'Home Away From Home') ?></span>
            <h2 class="navy-title"><?= htmlspecialchars($d['intro_title'] ?? 'Life Inside Tegler Hall') ?></h2>
            <p class="body-grey" style="max-width: 750px; margin: 20px auto 0;">
                <?= htmlspecialchars($d['intro_desc'] ?? '') ?>
            </p>
        </div>
    </div>
</section>

<section class="dorm-features" style="padding-bottom: 100px;">
    <div class="maa-container">
        
        <?php for($i=1; $i<=5; $i++): 
            $reverseClass = ($i % 2 == 0) ? 'row-reverse' : '';
        ?>
        <div class="feature-row <?= $reverseClass ?>">
            <div class="feature-image">
                <img src="<?= htmlspecialchars($d["f{$i}_img"] ?? "images/boysdorm{$i}.JPG") ?>" alt="<?= htmlspecialchars($d["f{$i}_title"] ?? 'Dorm Feature') ?>">
            </div>
            <div class="feature-text">
                <span class="step-number">0<?= $i ?></span>
                <h3 class="navy-title"><?= htmlspecialchars($d["f{$i}_title"] ?? '') ?></h3>
                <p class="body-grey"><?= htmlspecialchars($d["f{$i}_desc"] ?? '') ?></p>
            </div>
        </div>
        <?php endfor; ?>

    </div>
</section>

<section class="dorm-leadership py-100" style="background-color: #f8faff;">
    <div class="maa-container">
        <div class="tight-header text-center" style="margin-bottom: 80px;">
            <span class="orange-label">Guidance & Mentorship</span>
            <h2 class="navy-title"><?= htmlspecialchars($d['lead_title'] ?? 'The Tegler Leadership Team') ?></h2>
            <p class="body-grey" style="max-width: 600px; margin: 20px auto 0;">
                <?= htmlspecialchars($d['lead_desc'] ?? '') ?>
            </p>
        </div>
        
        <div class="deans-grid">
            
            <?php for($j=1; $j<=2; $j++): ?>
            <div class="dean-card">
                <div class="dean-image">
                    <img src="<?= htmlspecialchars($d["dean{$j}_img"] ?? "images/default_dean.jpg") ?>" alt="<?= htmlspecialchars($d["dean{$j}_name"] ?? 'Dean') ?>">
                </div>
                <div class="dean-content">
                    <span class="orange-label"><?= ($j == 1) ? 'Head Dean' : 'Assistant Dean' ?></span>
                    <h3 class="navy-title"><?= htmlspecialchars($d["dean{$j}_name"] ?? '') ?></h3>
                    <p class="dean-quote">"<?= htmlspecialchars($d["dean{$j}_quote"] ?? '') ?>"</p>
                    <div class="dean-social">
                        <i class="fas fa-envelope"></i> 
                        <?php 
                            $raw_email = $d["dean{$j}_email"] ?? '';
                            if (!empty($raw_email)) {
                                // Split the email at the '@' symbol
                                $parts = explode('@', $raw_email);
                                $user = $parts[0];
                                $domain = $parts[1] ?? '';
                                
                                // Generate a unique ID for each dean's email link
                                $email_id = "dean_email_" . $j;
                        ?>
                            <a href="javascript:void(0);" 
                            id="<?= $email_id ?>" 
                            onclick="contactDean('<?= htmlspecialchars($user) ?>', '<?= htmlspecialchars($domain) ?>')"
                            style="color: inherit; text-decoration: none;">
                            <?= str_replace(['@', '.'], ['&#64;', '&#46;'], htmlspecialchars($raw_email)) ?>
                            </a>
                        <?php } ?>
                    </div>

                    <script>
                        function contactDean(u, d) {
                            // Assembles the email only when a human clicks the link
                            var e = u + '@' + d;
                            window.location.href = 'mailto:' + e;
                        }
                    </script>
                </div>
            </div>
            <?php endfor; ?>

        </div>
    </div>
</section>

<?php include 'footer.php'; ?>