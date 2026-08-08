<?php 
include 'db_connect.php';
include 'header.php'; 

$settings = [];
$res = $conn->query("SELECT * FROM site_settings");
while($row = $res->fetch_assoc()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
?>

<?php 
  // Map settings for the Contact page
  $hero_bg_key = 'cont_hero_bg'; 
  $hero_badge  = $settings['cont_hero_badge'] ?? 'CONTACT US';
  $hero_h1     = $settings['cont_hero_h1'] ?? 'Get in Touch';
  $hero_p      = $settings['cont_hero_p'] ?? 'Continuing the Maxwell Story through connection. We are here to support our global community.';

  include 'hero_section.php'; 
?>

<section class="contact-section">
    <div class="staff-container">
        <div class="contact-wrapper">
            
            <div class="contact-form-card">
                <h2><?php echo htmlspecialchars($settings['cont_form_h2'] ?? 'Send Us a Message'); ?></h2>
                <p><?php echo htmlspecialchars($settings['cont_form_p'] ?? "Fill out the form below and we'll get back to you as soon as possible."); ?></p>
                
                <form action="contact_handler.php" method="POST" class="main-contact-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label><i class="fas fa-user"></i> Full Name *</label>
                            <input type="text" name="name" placeholder="John Doe" required>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-envelope"></i> Email Address *</label>
                            <input type="email" name="email" placeholder="john@example.com" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label><i class="fas fa-phone"></i> Phone Number</label>
                            <input type="text" name="phone" placeholder="+254 700 000 000">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-bookmark"></i> Subject *</label>
                            <select name="subject" required>
                                <option value="">Select a subject</option>
                                <option value="Admissions">Admissions</option>
                                <option value="General Inquiry">General Inquiry</option>
                                <option value="Alumni">Alumni</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-comment"></i> Your Message *</label>
                        <textarea name="message" rows="5" placeholder="Tell us how we can help you..." required></textarea>
                    </div>
                    
                    <button type="submit" id="submit-btn" class="asb-btn-cta" style="width: 100%; border: none; cursor: pointer;">
                        <span id="btn-text"><i class="fas fa-paper-plane"></i> Send Message</span>
                        <span id="btn-loader" style="display: none;"><i class="fas fa-spinner fa-spin"></i> Sending...</span>
                    </button>
                </form>
            </div>

            <div id="backdrop" class="overlay-backdrop"></div>
            <div id="success-message" class="success-overlay">
                <i class="fas fa-check-circle"></i>
                <h3>Message Sent!</h3>
                <p>Thank you for reaching out. The Maxwell team will get back to you shortly.</p>
                <button onclick="closeSuccess()" class="asb-btn-cta" style="margin-top: 20px; width: auto; padding: 10px 30px;">Close</button>
            </div>

            <div class="contact-info-column">
                <div class="info-card-large dark-panel">
                    <div class="panel-header">
                        <i class="fas fa-info-circle"></i>
                        <h3>Contact Information</h3>
                    </div>
                    <div class="panel-item">
                        <div class="icon-box-orange"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="panel-text">
                            <span class="panel-label">Office Address</span>
                            <p><?php echo nl2br(htmlspecialchars($settings['cont_address'] ?? "Magadi Road, Ongata Rongai\nNairobi, Kenya\nP.O Box 12345-00100")); ?></p>
                        </div>
                    </div>
                    <div class="dashed-divider"></div>
                    <div class="panel-item">
                        <div class="icon-box-orange"><i class="fas fa-phone-alt"></i></div>
                        <div class="panel-text">
                            <span class="panel-label">Phone Numbers</span>
                            <a href="tel:<?php echo preg_replace('/[^0-9+]/', '', $settings['cont_phone_off'] ?? '+254712345678'); ?>" class="hover-link"><i class="fas fa-phone-volume"></i> Office: <?php echo htmlspecialchars($settings['cont_phone_off'] ?? '+254 712 345 678'); ?></a>
                            <a href="tel:<?php echo preg_replace('/[^0-9+]/', '', $settings['cont_phone_em'] ?? '+254701345789'); ?>" class="hover-link"><i class="fas fa-bell"></i> Emergency: <?php echo htmlspecialchars($settings['cont_phone_em'] ?? '+254 701 345 789'); ?></a>
                        </div>
                    </div>
                    <div class="dashed-divider"></div>
                    <div class="panel-item">
                        <div class="icon-box-orange"><i class="fas fa-envelope"></i></div>
                        <div class="panel-text">
                            <span class="panel-label">Email</span>
                            <a href="mailto:<?php echo htmlspecialchars($settings['cont_email'] ?? 'info@maxwell.co.ke'); ?>" class="hover-link"><?php echo htmlspecialchars($settings['cont_email'] ?? 'info@maxwell.co.ke'); ?></a>
                        </div>
                    </div>
                </div>

                <div class="info-card-large white-panel">
                    <div class="panel-header">
                        <i class="far fa-clock"></i>
                        <h3>Business Hours</h3>
                    </div>
                    <div class="business-hours-list">
                        <div class="hours-item">
                            <span>Monday - Thursday</span>
                            <span class="hours-time orange-text"><?php echo htmlspecialchars($settings['cont_hours_mt'] ?? '8:30 AM - 5:30 PM'); ?></span>
                        </div>
                        <div class="dashed-divider"></div>
                        <div class="hours-item">
                            <span>Friday</span>
                            <span class="hours-status orange-text"><?php echo htmlspecialchars($settings['cont_hours_fri'] ?? '8:30 AM - 12:30 PM'); ?></span>
                        </div>
                        <div class="dashed-divider"></div>
                        <div class="hours-item">
                            <span>Saturday</span>
                            <span class="hours-status grey-text"><?php echo htmlspecialchars($settings['cont_hours_sat'] ?? 'Closed'); ?></span>
                        </div>
                        <div class="dashed-divider"></div>
                        <div class="hours-item">
                            <span>Sunday</span>
                            <span class="hours-status grey-text"><?php echo htmlspecialchars($settings['cont_hours_sun'] ?? 'Closed'); ?></span>
                        </div>
                    </div>
                </div>

                <div class="info-card-large white-panel">
                    <div class="panel-header" style="color: #333;">
                        <i class="fas fa-share-alt" style="color: #ff9100;"></i>
                        <h3>Connect With Us</h3>
                    </div>
                    <div class="social-grid-four">
                        <a href="#" class="social-btn fb"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-btn x-tw"><i class="fab fa-x-twitter"></i></a>
                        <a href="#" class="social-btn ig"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-btn wa"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="map-section">
    <div class="staff-container">
        <div class="section-title-center">
            <h2>Find Us Here</h2>
            <p>Visit our campus on Magadi Road, Ongata Rongai, Nairobi Kenya.</p>
        </div>
        <div class="map-wrapper">
            <iframe 
                src="https://www.google.com/maps?q=Maxwell+Adventist+Academy,+Magadi+Road,+Nairobi&output=embed" 
                width="100%" 
                height="450" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade"
                class="w-full">
            </iframe>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>