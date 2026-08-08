<?php 
include 'db_connect.php'; 
include 'header.php'; 

// Fetch settings from the database
$res = $conn->query("SELECT * FROM girls_dorm_settings");
$d = [];
if ($res) {
    while($row = $res->fetch_assoc()) { 
        $d[$row['meta_key']] = $row['meta_value']; 
    }
}
?>

            <?php 
            // Map settings for the Girls Dorm page
            $hero_bg_key = 'girls_dorm_hero_bg'; 
            $hero_badge  = $d['hero_badge'] ?? 'MCKEE HALL';
            $hero_h1     = $d['hero_title'] ?? 'Growing in Grace';
            $hero_p      = $d['hero_desc'] ?? '';

            include 'hero_section.php'; 
            ?>

            <section class="dorm-intro py-100">
                <div class="maa-container">
                    <div class="tight-header text-center" style="margin-bottom: 80px;">
                        <span class="orange-label"><?= htmlspecialchars($d['intro_label'] ?? 'A Sanctuary of Growth') ?></span>
                        <h2 class="navy-title"><?= htmlspecialchars($d['intro_title'] ?? 'Life Inside McKee Hall') ?></h2>
                        <p class="body-grey" style="max-width: 750px; margin: 20px auto 0;">
                            <?= htmlspecialchars($d['intro_desc'] ?? '') ?>
                        </p>
                    </div>
                </div>
            </section>

            <section class="dorm-features" style="padding-bottom: 80px;">
                <div class="maa-container">
                    
                    <div class="feature-row">
                        <div class="feature-image">
                            <img src="<?= htmlspecialchars($d['f1_img'] ?? 'images/girlsdorm7.jpg') ?>" alt="McKee Rooms">
                        </div>
                        <div class="feature-text">
                            <span class="step-number">01</span>
                            <h3><?= htmlspecialchars($d['f1_title'] ?? 'Elegant Spaces') ?></h3>
                            <p class="body-grey"><?= htmlspecialchars($d['f1_desc'] ?? '') ?></p>
                        </div>
                    </div>

                    <div class="feature-row row-reverse">
                        <div class="feature-image">
                            <img src="<?= htmlspecialchars($d['f2_img'] ?? 'images/girlsdorm9.jpg') ?>" alt="McKee Lounge">
                        </div>
                        <div class="feature-text">
                            <span class="step-number">02</span>
                            <h3><?= htmlspecialchars($d['f2_title'] ?? 'The Hospitality Lounge') ?></h3>
                            <p class="body-grey"><?= htmlspecialchars($d['f2_desc'] ?? '') ?></p>
                        </div>
                    </div>

                    <div class="feature-row">
                        <div class="feature-image">
                            <img src="<?= htmlspecialchars($d['f3_img'] ?? 'images/girlsdorm8.jpg') ?>" alt="Study Environment">
                        </div>
                        <div class="feature-text">
                            <span class="step-number">03</span>
                            <h3><?= htmlspecialchars($d['f3_title'] ?? 'Academic Excellence') ?></h3>
                            <p class="body-grey"><?= htmlspecialchars($d['f3_desc'] ?? '') ?></p>
                        </div>
                    </div>

                    <div class="feature-row row-reverse">
                        <div class="feature-image">
                            <img src="<?= htmlspecialchars($d['f4_img'] ?? 'images/girlsdorm4.JPG') ?>" alt="Prayer Circle">
                        </div>
                        <div class="feature-text">
                            <span class="step-number">04</span>
                            <h3><?= htmlspecialchars($d['f4_title'] ?? 'Spiritual Nurture') ?></h3>
                            <p class="body-grey"><?= htmlspecialchars($d['f4_desc'] ?? '') ?></p>
                        </div>
                    </div>

                    <div class="feature-row">
                        <div class="feature-image">
                            <img src="<?= htmlspecialchars($d['f5_img'] ?? 'images/girlsdorm1.JPG') ?>" alt="McKee Gardens">
                        </div>
                        <div class="feature-text">
                            <span class="step-number">05</span>
                            <h3><?= htmlspecialchars($d['f5_title'] ?? 'Serene Surroundings') ?></h3>
                            <p class="body-grey"><?= htmlspecialchars($d['f5_desc'] ?? '') ?></p>
                        </div>
                    </div>

                </div>
            </section>

            <section class="dorm-leadership py-100" style="background-color: #fcf8f8;">
                <div class="maa-container">
                    <div class="tight-header text-center" style="margin-bottom: 80px;">
                        <span class="orange-label"><?= htmlspecialchars($d['lead_label'] ?? 'Mentorship & Grace') ?></span>
                        <h2 class="navy-title"><?= htmlspecialchars($d['lead_title'] ?? 'The McKee Leadership Team') ?></h2>
                    </div>
                    
                    <div class="deans-grid">
                        <div class="dean-card">
                            <div class="dean-image">
                                <img src="<?= htmlspecialchars($d['dean1_img'] ?? 'images/marian2.jpg') ?>" alt="Head Dean of McKee Hall">
                            </div>
                            <div class="dean-content">
                                <span class="orange-label">Head Dean</span>
                                <h3 class="navy-title"><?= htmlspecialchars($d['dean1_name'] ?? 'Marian Yaqub') ?></h3>
                                <p class="dean-quote">"<?= htmlspecialchars($d['dean1_quote'] ?? '') ?>"</p>
                                <div class="dean-social">
                                    <i class="fas fa-envelope"></i> 
                                    <?php 
                                        $e1 = $d['dean1_email'] ?? '';
                                        if($e1):
                                            $parts1 = explode('@', $e1);
                                            $u1 = $parts1[0]; $d1 = $parts1[1] ?? '';
                                    ?>
                                        <a href="javascript:void(0);" onclick="contactDean('<?= htmlspecialchars($u1) ?>', '<?= htmlspecialchars($d1) ?>')" style="color: inherit; text-decoration: none;">
                                            <?= str_replace(['@', '.'], ['&#64;', '&#46;'], htmlspecialchars($e1)) ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="dean-card">
                            <div class="dean-image">
                                <img src="<?= htmlspecialchars($d['dean2_img'] ?? 'images/chep2.jpg') ?>" alt="Assistant Dean of McKee Hall">
                            </div>
                            <div class="dean-content">
                                <span class="orange-label">Assistant Dean</span>
                                <h3 class="navy-title"><?= htmlspecialchars($d['dean2_name'] ?? 'Fridah Chepkesis') ?></h3>
                                <p class="dean-quote">"<?= htmlspecialchars($d['dean2_quote'] ?? '') ?>"</p>
                                <div class="dean-social">
                                    <i class="fas fa-envelope"></i> 
                                    <?php 
                                        $e2 = $d['dean2_email'] ?? '';
                                        if($e2):
                                            $parts2 = explode('@', $e2);
                                            $u2 = $parts2[0]; $d2 = $parts2[1] ?? '';
                                    ?>
                                        <a href="javascript:void(0);" onclick="contactDean('<?= htmlspecialchars($u2) ?>', '<?= htmlspecialchars($d2) ?>')" style="color: inherit; text-decoration: none;">
                                            <?= str_replace(['@', '.'], ['&#64;', '&#46;'], htmlspecialchars($e2)) ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <script>
                if (typeof contactDean !== 'function') {
                    function contactDean(u, d) {
                        var e = u + '@' + d;
                        window.location.href = 'mailto:' + e;
                    }
                }
            </script>

<?php include 'footer.php'; ?>