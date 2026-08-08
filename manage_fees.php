<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "maxwell_db");

// Handle Delete All Data
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_all_data'])) {
    // Reset all fee values to 0
    $conn->query("UPDATE school_fees SET general_fee = 0, tuition_fee = 0, boarding_fee = 0");
    
    // Clear the specific payment dates from settings
    $conn->query("DELETE FROM site_settings WHERE setting_key IN ('date_1', 'date_2', 'date_3', 'date_4')");
    
    header("Location: manage_fees.php?success=1");
    exit();
}

// Handle Header, Fee Amounts, & Date Updates
if ($_SERVER['REQUEST_METHOD'] == 'POST' && (isset($_POST['update_header_settings']) || isset($_POST['save_schedule']) || isset($_POST['update_fee_values']))) {
    
    // Save Settings (Titles and Dates)
    if(isset($_POST['settings'])){
        foreach ($_POST['settings'] as $key => $value) {
            $stmt = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
            $stmt->bind_param("sss", $key, $value, $value);
            $stmt->execute();
        }
    }
    
    // Save Fee Data
    if(isset($_POST['fees'])){
        foreach ($_POST['fees'] as $id => $values) {
            $gen = $values['general'] ?? 0;
            
            // Fixed: Check for the split values across all 4 installments
            $tui = 0;
            if(isset($values['tuition_split'])) {
                $tui = array_sum($values['tuition_split']);
            } else {
                $tui = $values['tuition'] ?? 0;
            }

            $brd = 0;
            if(isset($values['boarding_split'])) {
                $brd = array_sum($values['boarding_split']);
            } else {
                $brd = $values['boarding'] ?? 0;
            }
            
            $stmt = $conn->prepare("UPDATE school_fees SET general_fee = ?, tuition_fee = ?, boarding_fee = ? WHERE id = ?");
            $stmt->bind_param("dddi", $gen, $tui, $brd, $id);
            $stmt->execute();
        }
    }
    header("Location: manage_fees.php?success=1");
    exit();
}

$settings = [];
$res_settings = $conn->query("SELECT * FROM site_settings");
while($s = $res_settings->fetch_assoc()) { $settings[$s['setting_key']] = $s['setting_value']; }

$fee_data_res = $conn->query("SELECT * FROM school_fees ORDER BY id ASC");
$grades = [];
while($row = $fee_data_res->fetch_assoc()) {
    $grades[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Fees | Maxwell Admin</title>
    <link rel="icon" type="image/png" href="images/MAA-round-logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --navy: #002D62; --orange: #d47019; --light: #f4f7f9; --red: #d9534f; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--light); margin: 0; display: flex; }
        .sidebar { width: 260px; background: #05203d; height: 100vh; color: white; padding: 20px; position: fixed; }
        .sidebar a { color: white; text-decoration: none; display: block; padding: 12px; margin-bottom: 5px; border-radius: 5px; }
        .main-content { margin-left: 300px; padding: 40px; width: calc(100% - 340px); }
        .card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .full { grid-column: span 2; }
        h2 { color: var(--navy); margin-top: 0; }
        h3 { color: var(--orange) !important; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 0; }
        label { display: block; font-weight: bold; margin-bottom: 5px; color: var(--navy); }
        input, textarea { width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        table { width: 100%; border-collapse: collapse; }
        table th, table td { padding: 10px; border: 1px solid #eee; text-align: left; }
        table th { background: #002D62; color: white; text-transform: uppercase; font-size: 0.75rem; }
        .subtotal-row { background: #f9f9f9; font-weight: bold; }
        .annual-footer { background: var(--navy) !important; color: white !important; font-weight: bold; }
        .btn { background: var(--orange); color: white; padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .btn-danger { background: var(--red); margin-top: 10px; }
        .sched-input { width: 110px !important; margin-bottom: 0; font-size: 0.85rem; }
        .bold-input { font-weight: bold; }
        .date-input { width: 140px !important; font-weight: bold; color: var(--navy); margin-bottom: 0; border: 1px solid #ccc; }

        /* Smooth fade for success message */
        #success-alert {
            transition: opacity 0.5s ease;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h3>MAXWELL ADMIN</h3>
        <p><a href="admin_dashboard.php" style="color:white; text-decoration:none;"><i class="fas fa-home"></i> Dashboard</a></p>
    </div>

    <div class="main-content">
        <h1>Fee Structure Management</h1>
        <?php if(isset($_GET['success'])): ?>
            <div id="success-alert" style="background: #d4edda; padding: 15px; border-radius: 5px; margin-bottom: 20px; color: #155724;">Updates saved successfully!</div>
        <?php endif; ?>

        <div class="card">
            <h3>Header & Titles</h3>
            <form method="POST">
                <div class="grid">
                    <div><label>Yellow Badge Text</label><input type="text" name="settings[fees_hero_badge]" value="<?php echo htmlspecialchars($settings['fees_hero_badge'] ?? 'FEES & FINANCIALS'); ?>"></div>
                    <div><label>Hero Title</label><input type="text" name="settings[fees_hero_title]" value="<?php echo htmlspecialchars($settings['fees_hero_title'] ?? 'Investing in Excellence'); ?>"></div>
                    <div><label>Academic Year</label><input type="text" name="settings[fees_year_subtitle]" value="<?php echo htmlspecialchars($settings['fees_year_subtitle'] ?? 'SCHOOL YEAR 2025-2026'); ?>"></div>
                    <div class="full"><label>Hero Subtitle</label><textarea name="settings[fees_hero_subtitle]" rows="2"><?php echo htmlspecialchars($settings['fees_hero_subtitle'] ?? ''); ?></textarea></div>
                    <div><label>Section Title</label><input type="text" name="settings[fees_section_title]" value="<?php echo htmlspecialchars($settings['fees_section_title'] ?? 'Annual Fee Structure'); ?>"></div>
                    <div class="full"><label>Fee Intro Description</label><textarea name="settings[fees_intro_desc]" rows="2"><?php echo htmlspecialchars($settings['fees_intro_desc'] ?? ''); ?></textarea></div>
                </div>
                <button type="submit" name="update_header_settings" class="btn">Save Headers</button>
            </form>
        </div>

        <div class="card">
            <h3>Fee Amounts (Annual)</h3>
            <form method="POST">
                <table>
                    <thead>
                        <tr>
                            <th>Grade</th>
                            <th>General Fee</th>
                            <th>Tuition (Annual)</th>
                            <th>Boarding (Annual)</th>
                            <th>Total Annual</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($grades as $row): 
                            $annual_total = $row['general_fee'] + $row['tuition_fee'] + $row['boarding_fee'];
                        ?>
                        <tr>
                            <td><strong><?php echo $row['grade_level']; ?></strong></td>
                            <td><input type="number" step="0.01" name="fees[<?php echo $row['id']; ?>][general]" value="<?php echo $row['general_fee']; ?>"></td>
                            <td><input type="number" step="0.01" name="fees[<?php echo $row['id']; ?>][tuition]" value="<?php echo $row['tuition_fee']; ?>"></td>
                            <td><input type="number" step="0.01" name="fees[<?php echo $row['id']; ?>][boarding]" value="<?php echo $row['boarding_fee']; ?>"></td>
                            <td><input type="number" step="0.01" class="sched-input bold-input" value="<?php echo $annual_total; ?>" readonly></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <button type="submit" name="update_fee_values" class="btn" style="margin-top:20px;">Save Fee Amounts</button>
            </form>
        </div>

        <div class="card">
            <h3>Schedule of Payment</h3>
            <form method="POST">
                <table>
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
                            $isAug = ($i === 1);
                            $date_key = "date_" . $i;
                        ?>
                        <tr>
                            <td rowspan="<?php echo $isAug ? 4 : 3; ?>">
                                <input type="text" name="settings[<?php echo $date_key; ?>]" class="date-input" value="<?php echo htmlspecialchars($settings[$date_key] ?? ''); ?>" placeholder="Enter Date">
                            </td>
                            <?php if($isAug): ?>
                                <td>Entrance Fee</td>
                                <?php foreach($grades as $g) echo "<td><input type='number' step='0.01' name='fees[".$g['id']."][general]' class='sched-input' value='".($g['general_fee'])."'></td>"; ?>
                            </tr><tr>
                            <?php endif; ?>
                            <td>Boarding</td>
                            <?php foreach($grades as $g) echo "<td><input type='number' step='0.01' name='fees[".$g['id']."][boarding_split][$i]' class='sched-input' value='".($g['boarding_fee']/4)."'></td>"; ?>
                        </tr>
                        <tr>
                            <td>Tuition</td>
                            <?php foreach($grades as $g) echo "<td><input type='number' step='0.01' name='fees[".$g['id']."][tuition_split][$i]' class='sched-input' value='".($g['tuition_fee']/4)."'></td>"; ?>
                        </tr>
                        <tr class="subtotal-row">
                            <td>Total</td>
                            <?php foreach($grades as $g): 
                                $total = ($g['boarding_fee']/4) + ($g['tuition_fee']/4) + ($isAug ? $g['general_fee'] : 0);
                                echo "<td><input type='number' step='0.01' class='sched-input bold-input' value='".$total."' readonly></td>";
                            endforeach; ?>
                        </tr>
                        <?php endfor; ?>
                    </tbody>
                    <tfoot>
                        <tr class="annual-footer">
                            <td colspan="2">Annual Total</td>
                            <?php foreach($grades as $g): 
                                $annual_sum = $g['general_fee'] + $g['tuition_fee'] + $g['boarding_fee'];
                                echo "<td>" . number_format($annual_sum, 2) . "</td>";
                            endforeach; ?>
                        </tr>
                    </tfoot>
                </table>
                <button type="submit" name="save_schedule" class="btn" style="margin-top:20px;">Save Schedule Amounts & Dates</button>
            </form>
        </div>

        <div class="card" style="border: 1px solid #ffcccc;">
            <h3 style="color: var(--red);">Danger Zone</h3>
            <p>This will reset all fee amounts to zero and clear the payment schedule dates.</p>
            <form method="POST" onsubmit="return confirm('ARE YOU SURE? This will delete all fee data and schedule dates. This action cannot be undone.');">
                <button type="submit" name="delete_all_data" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Delete All Fee & Schedule Data
                </button>
            </form>
        </div>
    </div>

<script>
    // Automatically hide success message after 3 seconds
    document.addEventListener('DOMContentLoaded', function() {
        const alert = document.getElementById('success-alert');
        if (alert) {
            setTimeout(function() {
                alert.style.opacity = '0';
                setTimeout(function() {
                    alert.style.display = 'none';
                }, 500); // Wait for fade transition to finish
            }, 3000); // 3 seconds
        }
    });
</script>

<?php include 'timeout_manager.php'; ?>

</body>
</html>