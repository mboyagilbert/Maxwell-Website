<?php
session_start();
include 'db_connect.php';

if(!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // START TRANSACTION - This makes the saving MUCH faster
    $conn->begin_transaction();

    try {
        // 1. Save to site_settings
        $stmt = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
        foreach ($_POST['settings'] as $key => $value) {
            $stmt->bind_param("sss", $key, $value, $value);
            $stmt->execute();
        }

        // 2. Update age_requirements
        $conn->query("DELETE FROM age_requirements"); // Delete is faster than Truncate for small tables
        $ages = [
            ['7', $_POST['settings']['req_age_g7']],
            ['8', $_POST['settings']['req_age_g8']],
            ['9', $_POST['settings']['req_age_g9']],
            ['10', $_POST['settings']['req_age_g10']],
            ['11', $_POST['settings']['req_age_g11']],
            ['12', $_POST['settings']['req_age_g12']]
        ];
        $stmt_age = $conn->prepare("INSERT INTO age_requirements (grade_level, min_age) VALUES (?, ?)");
        foreach ($ages as $age) {
            $stmt_age->bind_param("ss", $age[0], $age[1]);
            $stmt_age->execute();
        }

        // 3. Update admission_procedures
        $conn->query("DELETE FROM admission_procedures");
        $stmt_proc = $conn->prepare("INSERT INTO admission_procedures (student_type, requirement_text) VALUES (?, ?)");
        for($i=1; $i<=5; $i++) {
            $val = $_POST['settings']["req_proc_item$i"] ?? '';
            if(!empty($val)) { $t="New"; $stmt_proc->bind_param("ss", $t, $val); $stmt_proc->execute(); }
        }
        for($i=1; $i<=4; $i++) {
            $val = $_POST['settings']["req_reapp_$i"] ?? '';
            if(!empty($val)) { $t="Returning"; $stmt_proc->bind_param("ss", $t, $val); $stmt_proc->execute(); }
        }

        // 4. Update curriculum_courses
        $conn->query("DELETE FROM curriculum_courses");
        $stmt_curr = $conn->prepare("INSERT INTO curriculum_courses (grade_level, course_name, credits) VALUES (?, ?, ?)");
        foreach([9, 10, 11, 12] as $g) {
            for($i=1; $i<=10; $i++) {
                $name = $_POST['settings']["curr_{$g}_nm_$i"] ?? '';
                $cred = $_POST['settings']["curr_{$g}_cr_$i"] ?? '0.0';
                if(!empty($name)) {
                    $stmt_curr->bind_param("isd", $g, $name, $cred);
                    $stmt_curr->execute();
                }
            }
        }

        // 5. Update graduation_credits
        $conn->query("DELETE FROM graduation_credits");
        $stmt_grad = $conn->prepare("INSERT INTO graduation_credits (subject_name, college_prep, general, basic) VALUES (?, ?, ?, ?)");
        for($i=0; $i<=11; $i++) {
            $s = $_POST['settings']["table_sub_nm_$i"] ?? '';
            if(!empty($s)) {
                $cp = $_POST['settings']["table_cp_$i"] ?? '0';
                $gn = $_POST['settings']["table_gen_$i"] ?? '0';
                $ba = $_POST['settings']["table_bas_$i"] ?? '0';
                $stmt_grad->bind_param("ssss", $s, $cp, $gn, $ba);
                $stmt_grad->execute();
            }
        }

        $conn->commit(); // Save all changes at once
        $success = "Everything updated and synced successfully!";
    } catch (Exception $e) {
        $conn->rollback(); // Cancel if error occurs
        $error = "Error updating: " . $e->getMessage();
    }
}

$settings = [];
$res = $conn->query("SELECT * FROM site_settings");
while($row = $res->fetch_assoc()) { $settings[$row['setting_key']] = $row['setting_value']; }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Admission Requirements</title>
    <link rel="icon" type="image/png" href="images/MAA-round-logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --navy: #002D62; --orange: #d47019; --light-bg: #f4f7f9; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--light-bg); margin: 0; display: flex; }
        .admin-sidebar { width: 250px; background: #05203d; color: white; min-height: 100vh; padding: 20px; position: fixed; }
        .main-content { margin-left: 290px; flex: 1; padding: 40px; }
        .card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .section-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .triple-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; }
        .quad-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
        label { display: block; font-weight: bold; margin-bottom: 8px; color: var(--navy); margin-top: 15px; }
        input, textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; font-size: 14px; font-family: inherit; }
        .btn-save { background: var(--orange); color: white; padding: 15px 40px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; font-size: 18px; transition: 0.3s; margin-top: 20px; display: block; width: 100%; }
        .btn-save:hover { background: #b55d14; transform: translateY(-2px); }
        .success-msg { background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #c3e6cb; }
        h2 { color: var(--navy); margin-top: 0; }
        h3 { color: var(--orange) !important; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 0; }
        .admin-sidebar h3 { color: #fff; border-bottom: 1px solid #1a3a5a; padding-bottom: 15px; }
        .course-row { display: flex; gap: 5px; margin-bottom: 5px; }
        .course-row input[type="text"]:first-child { width: 45px; text-align: center; }
        .grade-col-title { background: #f8f9fa; padding: 10px; border-radius: 6px; text-align: center; font-weight: bold; color: var(--navy); margin-bottom: 10px; border: 1px solid #e9ecef; }
    </style>
</head>
<body>

<div class="admin-sidebar">
    <h3>MAXWELL ADMIN</h3>
    <p><a href="admin_dashboard.php" style="color:white; text-decoration:none;"><i class="fas fa-home"></i> Dashboard</a></p>
</div>

<div class="main-content">
    <h2>Manage Admission Requirements & Curriculum</h2>

    <?php if(isset($success)) echo "<div class='success-msg' id='success-alert'><i class='fas fa-check-circle'></i> $success</div>"; ?>

    <form method="POST">
        <div class="card">
            <h3>Hero Section (Top Header)</h3>
            <div class="section-grid">
                <div>
                    <label>Yellow Badge Text</label>
                    <input type="text" name="settings[req_hero_badge]" value="<?php echo htmlspecialchars($settings['req_hero_badge'] ?? 'REQUIREMENTS'); ?>">
                </div>
                <div>
                    <label>Main Hero Title (H1)</label>
                    <input type="text" name="settings[req_hero_h1]" value="<?php echo htmlspecialchars($settings['req_hero_h1'] ?? 'Ready for Excellence'); ?>">
                </div>
            </div>
            <label>Hero Description (Paragraph)</label>
            <textarea name="settings[req_hero_p]" rows="3"><?php echo htmlspecialchars($settings['req_hero_p'] ?? 'Discover the academic prerequisites and graduation standards that define our community...'); ?></textarea>
        </div>

        <div class="card">
            <h3>Age Requirements</h3>
            <div class="triple-grid">
                <div><label>Grade 7 Age</label><input type="text" name="settings[req_age_g7]" value="<?php echo htmlspecialchars($settings['req_age_g7'] ?? '12 Years'); ?>"></div>
                <div><label>Grade 8 Age</label><input type="text" name="settings[req_age_g8]" value="<?php echo htmlspecialchars($settings['req_age_g8'] ?? '13 Years'); ?>"></div>
                <div><label>Grade 9 Age</label><input type="text" name="settings[req_age_g9]" value="<?php echo htmlspecialchars($settings['req_age_g9'] ?? '14 Years'); ?>"></div>
                <div><label>Grade 10 Age</label><input type="text" name="settings[req_age_g10]" value="<?php echo htmlspecialchars($settings['req_age_g10'] ?? '15 Years'); ?>"></div>
                <div><label>Grade 11 Age</label><input type="text" name="settings[req_age_g11]" value="<?php echo htmlspecialchars($settings['req_age_g11'] ?? '16 Years'); ?>"></div>
                <div><label>Grade 12 Age</label><input type="text" name="settings[req_age_g12]" value="<?php echo htmlspecialchars($settings['req_age_g12'] ?? '17 Years'); ?>"></div>
            </div>
            <label>Age Disclaimer Text</label>
            <input type="text" name="settings[req_age_disclaimer]" value="<?php echo htmlspecialchars($settings['req_age_disclaimer'] ?? 'Any age variance is subject to Academic Standards Committee approval.'); ?>">
        </div>

        <div class="card">
            <h3>Academic Placement (MAP Assessment)</h3>
            <div class="section-grid">
                <div>
                    <label>Small Subtitle</label>
                    <input type="text" name="settings[req_map_subtitle]" value="<?php echo htmlspecialchars($settings['req_map_subtitle'] ?? 'ACADEMIC PLACEMENT'); ?>">
                </div>
                <div>
                    <label>Section Title</label>
                    <input type="text" name="settings[req_map_title]" value="<?php echo htmlspecialchars($settings['req_map_title'] ?? 'MAP Assessment'); ?>">
                </div>
            </div>
            <label>MAP Description</label>
            <textarea name="settings[req_map_p]" rows="3"><?php echo htmlspecialchars($settings['req_map_p'] ?? 'Every applicant is required to take the Measure of Academic Progress (MAP) test...'); ?></textarea>
            <label>MAP Alert/Info Box Text</label>
            <textarea name="settings[req_map_alert]" rows="2"><?php echo htmlspecialchars($settings['req_map_alert'] ?? 'Low assessment scores or language challenges may result in placement in a lower grade level.'); ?></textarea>
        </div>

        <div class="card">
            <h3>Procedures for New Applicants</h3>
            <label>List Items</label>
            <input type="text" name="settings[req_proc_item1]" value="<?php echo htmlspecialchars($settings['req_proc_item1'] ?? 'Completed Online Application Form'); ?>" style="margin-bottom:10px;">
            <input type="text" name="settings[req_proc_item2]" value="<?php echo htmlspecialchars($settings['req_proc_item2'] ?? 'Clear Picture of the Applicant'); ?>" style="margin-bottom:10px;">
            <input type="text" name="settings[req_proc_item3]" value="<?php echo htmlspecialchars($settings['req_proc_item3'] ?? 'Birth Certificate (PDF Format)'); ?>" style="margin-bottom:10px;">
            <input type="text" name="settings[req_proc_item4]" value="<?php echo htmlspecialchars($settings['req_proc_item4'] ?? 'Previous School Transcripts / Diploma'); ?>" style="margin-bottom:10px;">
            <input type="text" name="settings[req_proc_item5]" value="<?php echo htmlspecialchars($settings['req_proc_item5'] ?? 'Two References (Teacher & Pastor)'); ?>" style="margin-bottom:10px;">
            <label>Application Fee</label>
            <input type="text" name="settings[req_proc_fee]" value="<?php echo htmlspecialchars($settings['req_proc_fee'] ?? 'USD 40'); ?>">
        </div>

        <div class="card">
            <h3>Re-Application Process (Returning Students)</h3>
            <label>Section Description</label>
            <textarea name="settings[req_reapp_p]" rows="2"><?php echo htmlspecialchars($settings['req_reapp_p'] ?? 'Acceptances are for one year only. Returning students must re-enroll annually.'); ?></textarea>
            <div class="section-grid">
                <div><label>Requirement 1</label><input type="text" name="settings[req_reapp_1]" value="<?php echo htmlspecialchars($settings['req_reapp_1'] ?? 'Cumulative GPA of at least 1.50'); ?>"></div>
                <div><label>Requirement 2</label><input type="text" name="settings[req_reapp_2]" value="<?php echo htmlspecialchars($settings['req_reapp_2'] ?? 'Satisfactory citizenship record'); ?>"></div>
                <div><label>Requirement 3</label><input type="text" name="settings[req_reapp_3]" value="<?php echo htmlspecialchars($settings['req_reapp_3'] ?? 'Online re-enrollment submission'); ?>"></div>
                <div><label>Requirement 4</label><input type="text" name="settings[req_reapp_4]" value="<?php echo htmlspecialchars($settings['req_reapp_4'] ?? 'Updated Medical/Participation info'); ?>"></div>
            </div>
        </div>

        <div class="card">
            <h3>Upon Acceptance Notice</h3>
            <label>Notice Title</label>
            <input type="text" name="settings[req_final_title]" value="<?php echo htmlspecialchars($settings['req_final_title'] ?? 'Upon Acceptance'); ?>">
            <label>Notice Description</label>
            <textarea name="settings[req_final_p]" rows="3"><?php echo htmlspecialchars($settings['req_final_p'] ?? 'Once accepted, you will be required to provide an International Health Certificate...'); ?></textarea>
        </div>

        <div class="card">
            <h3>Our Curriculum (Academic Pathway)</h3>
            <div class="section-grid">
                <div>
                    <label>Small Subtitle</label>
                    <input type="text" name="settings[curr_subtitle]" value="<?php echo htmlspecialchars($settings['curr_subtitle'] ?? 'ACADEMIC PATHWAY'); ?>">
                </div>
                <div>
                    <label>Main Title (H2)</label>
                    <input type="text" name="settings[curr_title]" value="<?php echo htmlspecialchars($settings['curr_title'] ?? 'Our Curriculum'); ?>">
                </div>
            </div>
            <label>Curriculum Introduction Paragraph</label>
            <textarea name="settings[curr_intro]" rows="3"><?php echo htmlspecialchars($settings['curr_intro'] ?? 'Maxwell Adventist Academy education is based on the K-12, American curriculum...'); ?></textarea>

            <div class="quad-grid" style="margin-top:20px;">
                <div>
                    <div class="grade-col-title">9th Grade</div>
                    <label style="font-size:12px;">Credits | Course Name</label>
                    <?php for($i=1; $i<=8; $i++): ?>
                    <div class="course-row">
                        <input type="text" name="settings[curr_9_cr_<?php echo $i; ?>]" value="<?php echo htmlspecialchars($settings["curr_9_cr_$i"] ?? ''); ?>" placeholder="Cr">
                        <input type="text" name="settings[curr_9_nm_<?php echo $i; ?>]" value="<?php echo htmlspecialchars($settings["curr_9_nm_$i"] ?? ''); ?>" placeholder="Course">
                    </div>
                    <?php endfor; ?>
                    <label>Total Credits</label>
                    <input type="text" name="settings[curr_9_total]" value="<?php echo htmlspecialchars($settings['curr_9_total'] ?? '6.5'); ?>">
                </div>

                <div>
                    <div class="grade-col-title">10th Grade</div>
                    <label style="font-size:12px;">Credits | Course Name</label>
                    <?php for($i=1; $i<=8; $i++): ?>
                    <div class="course-row">
                        <input type="text" name="settings[curr_10_cr_<?php echo $i; ?>]" value="<?php echo htmlspecialchars($settings["curr_10_cr_$i"] ?? ''); ?>" placeholder="Cr">
                        <input type="text" name="settings[curr_10_nm_<?php echo $i; ?>]" value="<?php echo htmlspecialchars($settings["curr_10_nm_$i"] ?? ''); ?>" placeholder="Course">
                    </div>
                    <?php endfor; ?>
                    <label>Total Credits</label>
                    <input type="text" name="settings[curr_10_total]" value="<?php echo htmlspecialchars($settings['curr_10_total'] ?? '7'); ?>">
                </div>

                <div>
                    <div class="grade-col-title">11th Grade</div>
                    <label style="font-size:12px;">Credits | Course Name</label>
                    <?php for($i=1; $i<=10; $i++): ?>
                    <div class="course-row">
                        <input type="text" name="settings[curr_11_cr_<?php echo $i; ?>]" value="<?php echo htmlspecialchars($settings["curr_11_cr_$i"] ?? ''); ?>" placeholder="Cr">
                        <input type="text" name="settings[curr_11_nm_<?php echo $i; ?>]" value="<?php echo htmlspecialchars($settings["curr_11_nm_$i"] ?? ''); ?>" placeholder="Course">
                    </div>
                    <?php endfor; ?>
                    <label>Total Credits</label>
                    <input type="text" name="settings[curr_11_total]" value="<?php echo htmlspecialchars($settings['curr_11_total'] ?? '8'); ?>">
                </div>

                <div>
                    <div class="grade-col-title">12th Grade</div>
                    <label style="font-size:12px;">Credits | Course Name</label>
                    <?php for($i=1; $i<=10; $i++): ?>
                    <div class="course-row">
                        <input type="text" name="settings[curr_12_cr_<?php echo $i; ?>]" value="<?php echo htmlspecialchars($settings["curr_12_cr_$i"] ?? ''); ?>" placeholder="Cr">
                        <input type="text" name="settings[curr_12_nm_<?php echo $i; ?>]" value="<?php echo htmlspecialchars($settings["curr_12_nm_$i"] ?? ''); ?>" placeholder="Course">
                    </div>
                    <?php endfor; ?>
                    <label>Total Credits</label>
                    <input type="text" name="settings[curr_12_total]" value="<?php echo htmlspecialchars($settings['curr_12_total'] ?? '8'); ?>">
                </div>
            </div>
        </div>

        <div class="card">
            <h3>General Information (Academic Standards)</h3>
            <div class="section-grid">
                <div>
                    <label>Small Subtitle</label>
                    <input type="text" name="settings[gen_subtitle]" value="<?php echo htmlspecialchars($settings['gen_subtitle'] ?? 'ACADEMIC STANDARDS'); ?>">
                </div>
                <div>
                    <label>Main Title</label>
                    <input type="text" name="settings[gen_title]" value="<?php echo htmlspecialchars($settings['gen_title'] ?? 'General Information'); ?>">
                </div>
            </div>

            <div class="triple-grid">
                <div>
                    <label>Carnegie Units Title</label>
                    <input type="text" name="settings[gen_carnegie_h]" value="<?php echo htmlspecialchars($settings['gen_carnegie_h'] ?? 'Carnegie Units'); ?>">
                    <label>Carnegie Description</label>
                    <textarea name="settings[gen_carnegie_p]" rows="3"><?php echo htmlspecialchars($settings['gen_carnegie_p'] ?? 'MAA uses the Carnegie Unit of Credit...'); ?></textarea>
                </div>
                <div>
                    <label>Course Load Title</label>
                    <input type="text" name="settings[gen_load_h]" value="<?php echo htmlspecialchars($settings['gen_load_h'] ?? 'Course Load'); ?>">
                    <label>Course Load Description</label>
                    <textarea name="settings[gen_load_p]" rows="3"><?php echo htmlspecialchars($settings['gen_load_p'] ?? 'Students must be enrolled in five (5) core classes...'); ?></textarea>
                </div>
                <div>
                    <label>Private Music Title</label>
                    <input type="text" name="settings[gen_music_h]" value="<?php echo htmlspecialchars($settings['gen_music_h'] ?? 'Private Music'); ?>">
                    <label>Private Music Description</label>
                    <textarea name="settings[gen_music_p]" rows="3"><?php echo htmlspecialchars($settings['gen_music_p'] ?? 'This requires one 30-min lesson...'); ?></textarea>
                </div>
            </div>

            <h4 style="margin-top:25px; color:var(--navy);">Math & Science Sequence Table</h4>
            <div class="section-grid">
                <div>
                    <label>Math: Grade 9</label><input type="text" name="settings[seq_m9]" value="<?php echo htmlspecialchars($settings['seq_m9'] ?? 'Algebra I'); ?>">
                    <label>Math: Grade 10</label><input type="text" name="settings[seq_m10]" value="<?php echo htmlspecialchars($settings['seq_m10'] ?? 'Geometry'); ?>">
                    <label>Math: Grade 11</label><input type="text" name="settings[seq_m11]" value="<?php echo htmlspecialchars($settings['seq_m11'] ?? 'Algebra II'); ?>">
                    <label>Math: Grade 12</label><input type="text" name="settings[seq_m12]" value="<?php echo htmlspecialchars($settings['seq_m12'] ?? 'Precalculus (B- Pre-req)'); ?>">
                </div>
                <div>
                    <label>Science: Grade 9</label><input type="text" name="settings[seq_s9]" value="<?php echo htmlspecialchars($settings['seq_s9'] ?? 'Physical Science'); ?>">
                    <label>Science: Grade 10</label><input type="text" name="settings[seq_s10]" value="<?php echo htmlspecialchars($settings['seq_s10'] ?? 'Biology'); ?>">
                    <label>Science: Grade 11</label><input type="text" name="settings[seq_s11]" value="<?php echo htmlspecialchars($settings['seq_s11'] ?? 'Chemistry (Alg II Pre-req)'); ?>">
                    <label>Science: Grade 12</label><input type="text" name="settings[seq_s12]" value="<?php echo htmlspecialchars($settings['seq_s12'] ?? 'Physics (Alg II Pre-req)'); ?>">
                </div>
            </div>
            
            <label>Sequence Footer Note 1</label>
            <input type="text" name="settings[seq_note1]" value="<?php echo htmlspecialchars($settings['seq_note1'] ?? 'Numbered courses must be taken in sequence...'); ?>">
            <label>Sequence Footer Note 2</label>
            <input type="text" name="settings[seq_note2]" value="<?php echo htmlspecialchars($settings['seq_note2'] ?? 'The Academic Standards Committee considers special curricula problems...'); ?>">
        </div>

        <div class="card">
            <h3>National Testing Center (ACT)</h3>
            <div class="section-grid">
                <div>
                    <label>Testing Subtitle</label>
                    <input type="text" name="settings[act_subtitle]" value="<?php echo htmlspecialchars($settings['act_subtitle'] ?? 'NATIONAL TESTING CENTER'); ?>">
                </div>
                <div>
                    <label>Testing Title</label>
                    <input type="text" name="settings[act_title]" value="<?php echo htmlspecialchars($settings['act_title'] ?? 'ACT Testing Center'); ?>">
                </div>
            </div>
            <label>ACT Description</label>
            <textarea name="settings[act_p]" rows="3"><?php echo htmlspecialchars($settings['act_p'] ?? 'Maxwell Adventist Academy is a proud American College Testing (ACT) center...'); ?></textarea>
            <div class="section-grid">
                <div>
                    <label>Link Text</label>
                    <input type="text" name="settings[act_link_text]" value="<?php echo htmlspecialchars($settings['act_link_text'] ?? 'Visit ACT.org'); ?>">
                </div>
                <div>
                    <label>Link URL</label>
                    <input type="text" name="settings[act_link_url]" value="<?php echo htmlspecialchars($settings['act_link_url'] ?? 'https://www.act.org'); ?>">
                </div>
            </div>
        </div>

        <div class="card">
            <h3>Graduation Requirements (Header & Cards)</h3>
            <div class="section-grid">
                <div>
                    <label>Small Subtitle</label>
                    <input type="text" name="settings[grad_subtitle]" value="<?php echo htmlspecialchars($settings['grad_subtitle'] ?? 'PATHWAY TO COMPLETION'); ?>">
                </div>
                <div>
                    <label>Main Title (H2)</label>
                    <input type="text" name="settings[grad_title]" value="<?php echo htmlspecialchars($settings['grad_title'] ?? 'Graduation Requirements'); ?>">
                </div>
            </div>
            <label>Graduation Intro Paragraph</label>
            <textarea name="settings[grad_intro]" rows="3"><?php echo htmlspecialchars($settings['grad_intro'] ?? 'A diploma is granted to students with satisfactory conduct and attendance who meet the minimum requirements below...'); ?></textarea>

            <div class="triple-grid" style="margin-top:20px;">
                <div style="background: #f8f9fa; padding: 15px; border-radius: 8px;">
                    <div class="grade-col-title">Basic Diploma</div>
                    <label>Total Credits</label>
                    <input type="text" name="settings[grad_basic_credits]" value="<?php echo htmlspecialchars($settings['grad_basic_credits'] ?? '22.5'); ?>">
                    <label>Min GPA</label>
                    <input type="text" name="settings[grad_basic_gpa]" value="<?php echo htmlspecialchars($settings['grad_basic_gpa'] ?? '1.50'); ?>">
                    <label>Description</label>
                    <textarea name="settings[grad_basic_desc]" rows="2"><?php echo htmlspecialchars($settings['grad_basic_desc'] ?? 'Foundational requirement for general high school completion.'); ?></textarea>
                </div>

                <div style="background: #eef4f9; padding: 15px; border-radius: 8px; border: 1px solid var(--navy);">
                    <div class="grade-col-title">General Diploma</div>
                    <label>Total Credits</label>
                    <input type="text" name="settings[grad_gen_credits]" value="<?php echo htmlspecialchars($settings['grad_gen_credits'] ?? '25.5'); ?>">
                    <label>Min GPA</label>
                    <input type="text" name="settings[grad_gen_gpa]" value="<?php echo htmlspecialchars($settings['grad_gen_gpa'] ?? '1.50'); ?>">
                    <label>Description</label>
                    <textarea name="settings[grad_gen_desc]" rows="2"><?php echo htmlspecialchars($settings['grad_gen_desc'] ?? 'Standard academic track for students moving toward higher education.'); ?></textarea>
                </div>

                <div style="background: #f8f9fa; padding: 15px; border-radius: 8px;">
                    <div class="grade-col-title">Intl College Prep</div>
                    <label>Total Credits</label>
                    <input type="text" name="settings[grad_intl_credits]" value="<?php echo htmlspecialchars($settings['grad_intl_credits'] ?? '27.5'); ?>">
                    <label>Min GPA</label>
                    <input type="text" name="settings[grad_intl_gpa]" value="<?php echo htmlspecialchars($settings['grad_intl_gpa'] ?? '2.00'); ?>">
                    <label>Description</label>
                    <textarea name="settings[grad_intl_desc]" rows="2"><?php echo htmlspecialchars($settings['grad_intl_desc'] ?? 'Advanced track for students targeting competitive international universities.'); ?></textarea>
                </div>
            </div>
        </div>

        <div class="card">
            <h3>Credit Distribution by Subject</h3>
            <label>Table Section Title</label>
            <input type="text" name="settings[grad_table_title]" value="<?php echo htmlspecialchars($settings['grad_table_title'] ?? 'Credit Distribution by Subject'); ?>" style="margin-bottom: 20px;">
            
            <div style="display: grid !important; grid-template-columns: 3fr 1fr 1fr 1fr !important; gap: 10px; margin-bottom: 10px; font-weight: bold; color: var(--navy); text-align: center;">
                <div style="text-align: left;">Subject Name</div>
                <div>College Prep</div>
                <div>General</div>
                <div>Basic</div>
            </div>

            <?php 
            $subjects = [
                'Religion', 'English', 'Mathematics', 'Science', 'Social Studies', 
                'Foreign Language', 'Health/PE', 'Computer', 'Fine Arts', 
                'Applied Arts/Life Skills', 'Study Skills', 'Electives'
            ];
            foreach($subjects as $index => $sub): 
            ?>
            <div class="course-row" style="display: grid !important; grid-template-columns: 3fr 1fr 1fr 1fr !important; gap: 10px; margin-bottom: 8px; align-items: center;">
                <input type="text" name="settings[table_sub_nm_<?php echo $index; ?>]" value="<?php echo htmlspecialchars($settings["table_sub_nm_$index"] ?? $sub); ?>" style="width: 100%;">
                <input type="text" name="settings[table_cp_<?php echo $index; ?>]" value="<?php echo htmlspecialchars($settings["table_cp_$index"] ?? ''); ?>" placeholder="0" style="text-align: center; width: 100%;">
                <input type="text" name="settings[table_gen_<?php echo $index; ?>]" value="<?php echo htmlspecialchars($settings["table_gen_$index"] ?? ''); ?>" placeholder="0" style="text-align: center; width: 100%;">
                <input type="text" name="settings[table_bas_<?php echo $index; ?>]" value="<?php echo htmlspecialchars($settings["table_bas_$index"] ?? ''); ?>" placeholder="0" style="text-align: center; width: 100%;">
            </div>
            <?php endforeach; ?>

            <div class="course-row" style="display: grid !important; grid-template-columns: 3fr 1fr 1fr 1fr !important; gap: 10px; margin-top: 15px; padding-top: 15px; border-top: 2px solid #eee; font-weight: bold;">
                <span style="display: flex; align-items: center; color: var(--navy);">TOTAL CREDITS</span>
                <input type="text" name="settings[table_total_cp]" value="<?php echo htmlspecialchars($settings['table_total_cp'] ?? '27.5'); ?>" style="text-align: center; background: #fff9f0; width: 100%;">
                <input type="text" name="settings[table_total_gen]" value="<?php echo htmlspecialchars($settings['table_total_gen'] ?? '25.5'); ?>" style="text-align: center; background: #fff9f0; width: 100%;">
                <input type="text" name="settings[table_total_bas]" value="<?php echo htmlspecialchars($settings['table_total_bas'] ?? '22.5'); ?>" style="text-align: center; background: #fff9f0; width: 100%;">
            </div>
        </div>

        <div style="display: flex; justify-content: flex-start; margin-top: 30px; padding: 0 20px 20px;">
            <button type="submit" class="btn-save" style="width: auto; padding: 12px 25px; display: flex; align-items: center; gap: 10px;">
                Save All Admission Requirements & Curriculum
            </button>
        </div>
    </form>
</div>

<script>
    setTimeout(function() {
        var msg = document.getElementById('success-alert');
        if (msg) {
            msg.style.transition = "opacity 0.5s ease";
            msg.style.opacity = "0";
            setTimeout(function() { msg.style.display = "none"; }, 500);
        }
    }, 4000);
</script>

<?php include 'timeout_manager.php'; ?>

</body>
</html>