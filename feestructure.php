<?php 
include 'header.php'; 
$conn = new mysqli("localhost", "root", "", "maxwell_db");

// Fetch Site Settings (Titles and Dates)
$settings = [];
$res_settings = $conn->query("SELECT * FROM site_settings");
while($s = $res_settings->fetch_assoc()) { 
    $settings[$s['setting_key']] = $s['setting_value']; 
}

// Fetch Fee Data
$fee_data_res = $conn->query("SELECT * FROM school_fees ORDER BY id ASC");
$grades = [];
while($row = $fee_data_res->fetch_assoc()) {
    $grades[] = $row;
}
?>

<?php 
  // Map settings for the Fees page
  $hero_bg_key = 'fees_hero_bg'; 
  $hero_badge  = $settings['fees_hero_badge'] ?? 'FEES & FINANCIALS';
  $hero_h1     = $settings['fees_hero_title'] ?? 'Investing in Excellence';
  $hero_p      = $settings['fees_hero_subtitle'] ?? 'We are committed to providing a world-class Adventist education that remains accessible and transparent.';

  include 'hero_section.php'; 
?>

<section class="fees-body-section">
    <div class="requirements-container">
        
        <div class="section-title-area centered">
            <span class="small-caps-subtitle"><?php echo htmlspecialchars($settings['fees_year_subtitle'] ?? 'SCHOOL YEAR 2025-2026'); ?></span>
            <h2><?php echo htmlspecialchars($settings['fees_section_title'] ?? 'Annual Fee Structure'); ?></h2>
            <div class="title-accent-line centered"></div>
            <p class="curriculum-intro"><?php echo htmlspecialchars($settings['fees_intro_desc'] ?? 'All figures are presented in Kenya Shillings (KES).'); ?></p>
        </div>

        <div class="fee-summary-grid">
            <?php foreach($grades as $index => $g): 
                $total = $g['general_fee'] + $g['tuition_fee'] + $g['boarding_fee'];
                $featured = ($index === 2) ? 'featured-fee' : ''; // Keeps Junior featured as per original
            ?>
            <div class="fee-card <?php echo $featured; ?>">
                <div class="fee-grade"><?php echo $g['grade_level']; ?></div>
                <div class="total-amount"><span>KES</span> <?php echo number_format($total, 2); ?></div>
                <ul class="fee-breakdown">
                    <li>General Fee: <?php echo number_format($g['general_fee'], 2); ?></li>
                    <li>Tuition: <?php echo number_format($g['tuition_fee'], 2); ?></li>
                    <li>Boarding: <?php echo number_format($g['boarding_fee'], 2); ?></li>
                </ul>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="payment-schedule-container">
            <h3>Schedule of Payment</h3>
            <div class="responsive-table-wrapper">
                <table class="schedule-table">
                    <thead>
                        <tr>
                            <th>Due Date</th>
                            <th>Description</th>
                            <?php foreach($grades as $g) echo "<th>" . $g['grade_level'] . "</th>"; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        for($i = 1; $i <= 4; $i++): 
                            $isFirst = ($i === 1);
                            $date_val = $settings["date_$i"] ?? "TBD";
                        ?>
                        <tr class="date-row">
                            <td rowspan="<?php echo $isFirst ? 4 : 3; ?>"><strong><?php echo htmlspecialchars($date_val); ?></strong></td>
                            <?php if($isFirst): ?>
                                <td>Entrance Fee</td>
                                <?php foreach($grades as $g) echo "<td>" . number_format($g['general_fee'], 2) . "</td>"; ?>
                            </tr><tr>
                            <?php endif; ?>
                            <td>Boarding</td>
                            <?php foreach($grades as $g) echo "<td>" . number_format($g['boarding_fee']/4, 2) . "</td>"; ?>
                        </tr>
                        <tr>
                            <td>Tuition</td>
                            <?php foreach($grades as $g) echo "<td>" . number_format($g['tuition_fee']/4, 2) . "</td>"; ?>
                        </tr>
                        <tr class="subtotal-row">
                            <td><strong>Total</strong></td>
                            <?php foreach($grades as $g): 
                                $subtotal = ($g['boarding_fee']/4) + ($g['tuition_fee']/4) + ($isFirst ? $g['general_fee'] : 0);
                                echo "<td><strong>" . number_format($subtotal, 2) . "</strong></td>";
                            endforeach; ?>
                        </tr>
                        <?php endfor; ?>
                    </tbody>
                    <tfoot>
                        <tr class="annual-total-footer">
                            <td colspan="2">Annual Total</td>
                            <?php foreach($grades as $g): 
                                $total = $g['general_fee'] + $g['tuition_fee'] + $g['boarding_fee'];
                                echo "<td>" . number_format($total, 2) . "</td>";
                            endforeach; ?>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

    </div>
</section>

<?php include 'footer.php'; ?>