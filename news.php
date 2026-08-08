<?php 
include 'header.php'; 
include 'db_connect.php';

// 1. Fetch Global Site Settings
$settings = [];
$res = $conn->query("SELECT * FROM site_settings");
if ($res) {
    while($row = $res->fetch_assoc()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
}

// 2. Fetch Latest News Articles (limiting to 10 as per your requirements)
$news_result = $conn->query("SELECT * FROM latest_news ORDER BY publish_date DESC LIMIT 10");
?>

<?php 
  // Map settings for the News page
  $hero_bg_key = 'news_hero_bg'; 
  $hero_badge  = $settings['news_hero_badge'] ?? 'THE MAXWELL PULSE';
  $hero_h1     = $settings['news_hero_title'] ?? 'Stay in the Loop';
  $hero_p      = $settings['news_hero_desc'] ?? 'From campus breakthroughs to student spotlights...';

  include 'hero_section.php'; 
?>

<style>
/* ... (Existing styles kept exactly as they are) ... */
:root { --navy: #05203d; --orange: #ff9800; --light-gray: #f8f9fa; }
.section-header { text-align: center; padding: 60px 20px 40px; }
.section-header .sub-title { color: var(--orange); font-weight: 700; letter-spacing: 2px; text-transform: uppercase; font-size: 14px; display: block; margin-bottom: 10px; }
.section-header h2 { color: var(--navy); font-size: 36px; font-weight: 800; margin-bottom: 15px; }
.section-header p { max-width: 700px; margin: 0 auto; color: #666; line-height: 1.6; }
.news-wrapper { max-width: 1200px; margin: 0 auto; padding: 0 20px 80px; display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 30px; }
.news-card { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); transition: transform 0.3s ease; border: 1px solid #eee; }
.news-card:hover { transform: translateY(-10px); }
.news-thumb { width: 100%; height: 220px; object-fit: cover; }
.news-content { padding: 25px; }
.news-date { color: var(--orange); font-size: 13px; font-weight: 600; margin-bottom: 10px; display: block; }
.news-content h3 { color: var(--navy); margin-bottom: 12px; font-size: 20px; line-height: 1.4; }
.news-content p { color: #777; font-size: 15px; line-height: 1.5; margin-bottom: 20px; }
.read-more { color: var(--navy); font-weight: 700; text-decoration: none; display: flex; align-items: center; gap: 8px; font-size: 14px; cursor: pointer; }
.read-more:hover { color: var(--orange); }
.video-hub { background: rgb(8, 4, 45); padding: 80px 20px; color: white; position: relative; }
.video-hub h2 { color: white !important; }
.video-container { max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: 2fr 1fr; gap: 30px; }
.main-video iframe { width: 100%; aspect-ratio: 16/9; border-radius: 15px; border: 4px solid rgba(255,152,0,0.3); }
.video-playlist { display: flex; flex-direction: column; gap: 15px; max-height: 450px; overflow-y: auto; padding-right: 10px; }
.playlist-item { display: flex; gap: 15px; background: rgba(255,255,255,0.05); padding: 10px; border-radius: 10px; cursor: pointer; transition: 0.3s; }
.playlist-item:hover { background: rgba(255,255,255,0.1); }
.playlist-thumb { width: 100px; height: 60px; border-radius: 5px; object-fit: cover; }
.playlist-info h4 { font-size: 14px; margin-bottom: 5px; }
.playlist-info span { font-size: 12px; color: #aaa; }
.modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.8); z-index: 9999; justify-content: center; align-items: center; backdrop-filter: blur(5px); }
.modal-content { background: white; padding: 40px; border-radius: 15px; max-width: 600px; width: 90%; position: relative; box-shadow: 0 20px 40px rgba(0,0,0,0.2); }
.close-modal { position: absolute; right: 20px; top: 10px; font-size: 30px; cursor: pointer; color: var(--navy); }
.modal-divider { margin: 20px 0; border: 0; border-top: 1px solid #eee; }
.urgent-tag { background: #ff4444; color: white; padding: 2px 8px; border-radius: 4px; font-size: 11px; margin-left: 10px; vertical-align: middle; }
@media (max-width: 992px) { .video-container { grid-template-columns: 1fr; } }

/* New Apply Button Style */
.btn-apply-modal { display: block; width: 100%; text-align: center; padding: 15px; background: var(--orange); color: white; text-decoration: none; border-radius: 8px; font-weight: bold; margin-top: 25px; transition: 0.3s; border: none; font-size: 16px; }
.btn-apply-modal:hover { background: var(--navy); }
</style>

<main style="background: #fdfdfd;">
    <div class="section-title-area centered">
        <span class="small-caps-subtitle"><?php echo htmlspecialchars($settings['news_content_sub'] ?? 'LATEST UPDATES'); ?></span>
        <h2><?php echo htmlspecialchars($settings['news_content_title'] ?? "Discover Maxwell's Stories"); ?></h2>
        <div class="title-accent-line centered"></div>
        <p class="curriculum-intro"><?php echo htmlspecialchars($settings['news_content_desc'] ?? "Experience the heartbeat of our campus..."); ?></p>
    </div>

    <div class="news-wrapper">
        <?php if ($news_result && $news_result->num_rows > 0): ?>
            <?php while($article = $news_result->fetch_assoc()): ?>
                <article class="news-card">
                    <?php 
                        $img = (!empty($article['news_image']) && file_exists($article['news_image'])) ? $article['news_image'] : 'images/default.jpg';
                    ?>
                    <img src="<?php echo $img; ?>" alt="<?php echo htmlspecialchars($article['title']); ?>" class="news-thumb">
                    <div class="news-content">
                        <span class="news-date">
                            <i class="fa-regular fa-calendar"></i> 
                            <?php echo date('F j, Y', strtotime($article['publish_date'])); ?>
                        </span>
                        <h3>
                            <?php echo htmlspecialchars($article['title']); ?>
                            <?php if($article['is_urgent']) echo '<span class="urgent-tag">URGENT</span>'; ?>
                        </h3>
                        <p><?php echo htmlspecialchars(substr($article['content'], 0, 120)) . '...'; ?></p>
                        
                        <a href="javascript:void(0)" class="read-more" 
                           onclick="openStaffModal(
                               <?php echo htmlspecialchars(json_encode($article['title'], JSON_HEX_APOS)); ?>, 
                               <?php echo htmlspecialchars(json_encode($article['category'], JSON_HEX_APOS)); ?>, 
                               <?php echo htmlspecialchars(json_encode($article['content'], JSON_HEX_APOS)); ?>, 
                               '', 
                               'Full Story',
                               <?php echo htmlspecialchars(json_encode($article['button_link'], JSON_HEX_APOS)); ?>
                            )">
                            READ FULL STORY <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </article>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align: center; grid-column: 1/-1;">No news articles found.</p>
        <?php endif; ?>
    </div>

    <section class="video-hub">
        <div class="section-header">
            <span class="small-caps-subtitle" style="color: var(--orange);"><?php echo htmlspecialchars($settings['news_vid_sub'] ?? 'MAXWELL TV'); ?></span>
            <h2 style="color: white;"><?php echo htmlspecialchars($settings['news_vid_sec_title'] ?? 'Watch Excellence in Action'); ?></h2>
        </div>
        <div class="video-container">
            <div class="main-video">
                <iframe id="videoPlayer" src="https://www.youtube.com/embed/<?php echo htmlspecialchars($settings['news_vid_id'] ?? 'I_tDal6C7Vo'); ?>" frameborder="0" allowfullscreen></iframe>
                <div class="main-video-title" style="margin-top: 15px; color: white;">
                    <h3 style="font-size: 24px; font-weight: 700; margin: 0;"><?php echo htmlspecialchars($settings['news_vid_title'] ?? 'Maxwell promo Video'); ?></h3>
                    <p style="color: #aaa; font-size: 14px; margin-top: 5px;"><?php echo htmlspecialchars($settings['news_vid_desc'] ?? 'Discover the daily journey...'); ?></p>
                </div>
            </div>
            
            <div class="video-playlist">
                <?php for($i=1; $i<=4; $i++): 
                    $v_id = $settings["vid_item{$i}_id"] ?? '';
                    $v_title = $settings["vid_item{$i}_title"] ?? '';
                    if(!empty($v_id)):
                ?>
                <a href="https://www.youtube.com/watch?v=<?php echo $v_id; ?>" target="_blank" style="text-decoration: none; color: inherit;">
                    <div class="playlist-item">
                        <img src="https://img.youtube.com/vi/<?php echo $v_id; ?>/hqdefault.jpg" class="playlist-thumb" alt="Video Thumb">
                        <div class="playlist-info">
                            <h4><?php echo htmlspecialchars($v_title); ?></h4>
                            <span><i class="fa-solid fa-play"></i> Watch Now</span>
                        </div>
                    </div>
                </a>
                <?php endif; endfor; ?>
            </div>
        </div>
    </section>
</main>

<div id="staffModal" class="modal-overlay">
    <div class="modal-content">
        <span class="close-modal" onclick="closeStaffModal()">&times;</span>
        <h2 id="modalName" style="color: var(--navy); margin-bottom: 5px;"></h2>
        <p id="modalTitle" style="color: var(--orange); font-weight: bold; text-transform: uppercase; font-size: 14px;"></p>
        <hr class="modal-divider">
        <h4 id="modalHeading" style="color: var(--navy); margin-bottom: 10px;"></h4>
        <p id="modalQuals" style="color: #666; line-height: 1.6; white-space: pre-wrap;"></p>
        <div id="skillsSection">
            <h4 id="skillsHeading" style="color: var(--navy); margin-top: 20px;">Technical Skills</h4>
            <p id="modalSkills" style="color: #666;"></p>
        </div>
        <a id="modalApplyBtn" href="#" target="_blank" class="btn-apply-modal" style="display: none;">CLICK HERE TO APPLY</a>
    </div>
</div>

<section style="padding: 100px 20px; text-align: center;">
    <div class="section-title-area centered">
        <span class="small-caps-subtitle"><?php echo htmlspecialchars($settings['news_cta_small'] ?? 'JOIN OUR COMMUNITY'); ?></span>
        <h2><?php echo htmlspecialchars($settings['news_cta_title'] ?? 'Ready to Experience Maxwell?'); ?></h2>
        <div class="title-accent-line centered"></div>
        <p class="curriculum-intro"><?php echo htmlspecialchars($settings['news_cta_desc'] ?? 'Stay connected with us for daily updates...'); ?></p>
        <a href="<?php echo htmlspecialchars($settings['news_cta_link'] ?? 'contact.php'); ?>" class="btn-add" style="display: inline-block; padding: 15px 40px; font-size: 16px; margin-top: 30px; background: var(--orange); color: white; text-decoration: none; border-radius: 50px; font-weight: bold;">
            <i class="fa-solid fa-paper-plane"></i> <?php echo htmlspecialchars($settings['news_cta_btn'] ?? 'Plan Your Visit'); ?>
        </a>
    </div>
</section>

<script>
function openStaffModal(name, title, story, skills, heading, applyLink) {
    document.getElementById('modalName').innerText = name;
    document.getElementById('modalTitle').innerText = title;
    document.getElementById('modalQuals').innerText = story;
    document.getElementById('modalHeading').innerText = heading || "News Story";

    const skillsHeading = document.getElementById('skillsHeading');
    const skillsText = document.getElementById('modalSkills');
    const skillsSection = document.getElementById('skillsSection');
    const applyBtn = document.getElementById('modalApplyBtn');
    
    if (skills && skills.trim() !== "") {
        skillsSection.style.display = 'block';
        skillsText.innerText = skills;
    } else {
        skillsSection.style.display = 'none';
    }

    // Logic for Application Button
    if (applyLink && applyLink.trim() !== "") {
        applyBtn.href = applyLink;
        applyBtn.style.display = 'block';
    } else {
        applyBtn.style.display = 'none';
    }
    
    const modal = document.getElementById('staffModal');
    if (modal) {
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
}

function closeStaffModal() {
    const modal = document.getElementById('staffModal');
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
}

window.onclick = function(event) {
    const modal = document.getElementById('staffModal');
    if (event.target == modal) {
        closeStaffModal();
    }
}
</script>

<?php include 'footer.php'; ?>