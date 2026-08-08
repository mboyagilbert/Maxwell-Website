<?php 
include 'header.php'; 
include 'db_connect.php'; 

// 1. Fetch General Settings into an array
$settings = [];
$settings_res = mysqli_query($conn, "SELECT * FROM site_settings");
while($row = mysqli_fetch_assoc($settings_res)) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

// 2. Fetch specialized tables
$age_result = mysqli_query($conn, "SELECT * FROM age_requirements ORDER BY id ASC");
$proc_result = mysqli_query($conn, "SELECT * FROM admission_procedures ORDER BY id ASC");
$course_result = mysqli_query($conn, "SELECT * FROM curriculum_courses ORDER BY grade_level ASC, id ASC");
$grad_result = mysqli_query($conn, "SELECT * FROM graduation_credits ORDER BY id ASC");
?>

<?php 
  // Map your existing database keys to the hero section variables
  $hero_bg_key = 'req_hero_bg'; 
  $hero_badge  = $settings['req_hero_badge'] ?? 'REQUIREMENTS';
  $hero_h1     = $settings['req_hero_h1'] ?? 'Ready for Excellence';
  $hero_p      = $settings['req_hero_p'] ?? 'Discover the academic prerequisites...';

  include 'hero_section.php'; 
?>

<section class="requirements-body-section">
    <div class="requirements-container">
        <div class="info-row">
            <div class="age-card">
                <div class="card-header">
                    <i class="fas fa-birthday-cake"></i>
                    <h3>Age Requirements</h3>
                </div>
                <ul class="age-list">
                    <li><span>Grade 7</span> <strong><?php echo htmlspecialchars($settings['req_age_g7'] ?? '12 Years'); ?></strong></li>
                    <li><span>Grade 8</span> <strong><?php echo htmlspecialchars($settings['req_age_g8'] ?? '13 Years'); ?></strong></li>
                    <li><span>Grade 9</span> <strong><?php echo htmlspecialchars($settings['req_age_g9'] ?? '14 Years'); ?></strong></li>
                    <li><span>Grade 10</span> <strong><?php echo htmlspecialchars($settings['req_age_g10'] ?? '15 Years'); ?></strong></li>
                    <li><span>Grade 11</span> <strong><?php echo htmlspecialchars($settings['req_age_g11'] ?? '16 Years'); ?></strong></li>
                    <li><span>Grade 12</span> <strong><?php echo htmlspecialchars($settings['req_age_g12'] ?? '17 Years'); ?></strong></li>
                </ul>
                <p class="disclaimer"><?php echo htmlspecialchars($settings['req_age_disclaimer'] ?? 'Any age variance is subject to approval.'); ?></p>
            </div>

            <div class="map-assessment-box">
                <span class="small-caps-subtitle"><?php echo htmlspecialchars($settings['req_map_subtitle'] ?? 'ACADEMIC PLACEMENT'); ?></span>
                <h3><?php echo htmlspecialchars($settings['req_map_title'] ?? 'MAP Assessment'); ?></h3>
                
                <p><?php echo $settings['req_map_p'] ?? 'Every applicant is required...'; ?></p>
                
                <div class="alert-box">
                    <i class="fas fa-info-circle"></i>
                    <p><?php echo $settings['req_map_alert'] ?? 'Low assessment scores...'; ?></p>
                </div>
            </div>
        </div>

        <div class="procedures-grid">
            <div class="procedure-card">
                <div class="proc-badge">NEW STUDENTS</div>
                <h3>Procedures for New Applicants</h3>
                <ul class="check-list">
                    <?php 
                    mysqli_data_seek($proc_result, 0);
                    while($proc = mysqli_fetch_assoc($proc_result)): 
                        if($proc['student_type'] == 'New'): ?>
                        <li><i class="fas fa-check-circle"></i> <?php echo $proc['requirement_text']; ?></li>
                    <?php endif; endwhile; ?>
                    <?php if(isset($settings['req_proc_fee'])): ?>
                        <li style="margin-top:10px; font-weight:bold; color:var(--navy);">Application Fee: <?php echo $settings['req_proc_fee']; ?></li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="procedure-card dark">
                <div class="proc-badge orange">RETURNING STUDENTS</div>
                <h3>Re-Application Process</h3>
                <p><?php echo htmlspecialchars($settings['req_reapp_p'] ?? 'Acceptances are for one year only.'); ?></p>
                <ul class="check-list light">
                    <?php 
                    mysqli_data_seek($proc_result, 0);
                    while($proc = mysqli_fetch_assoc($proc_result)): 
                        if($proc['student_type'] == 'Returning'): ?>
                        <li><i class="fas fa-star"></i> <?php echo $proc['requirement_text']; ?></li>
                    <?php endif; endwhile; ?>
                </ul>
            </div>
        </div>

        <div class="final-notice">
            <h3><?php echo htmlspecialchars($settings['req_final_title'] ?? 'Upon Acceptance'); ?></h3>
            <p><?php echo htmlspecialchars($settings['req_final_p'] ?? 'Once accepted...'); ?></p>
        </div>
    </div>
</section>

<section class="curriculum-section">
    <div class="curriculum-container">
        <div class="redirect-header">
            <span class="small-caps-subtitle"><?php echo htmlspecialchars($settings['curr_subtitle'] ?? 'ACADEMIC PATHWAY'); ?></span>
            <h2><?php echo htmlspecialchars($settings['curr_title'] ?? 'Our Curriculum'); ?></h2>
            <p class="curriculum-intro"><?php echo htmlspecialchars($settings['curr_intro'] ?? 'Maxwell Adventist Academy education...'); ?></p>
            <div class="title-accent-line"></div>
        </div>

        <div class="grade-grid">
            <?php 
            $grades = [9, 10, 11, 12];
            foreach($grades as $grade): 
                $total_credits = $settings["curr_{$grade}_total"] ?? 0;
            ?>
            <div class="grade-column">
                <div class="grade-header"><?php echo $grade; ?><sup>th</sup> Grade</div>
                <div class="course-list">
                    <?php 
                    mysqli_data_seek($course_result, 0);
                    while($course = mysqli_fetch_assoc($course_result)): 
                        if($course['grade_level'] == $grade):
                    ?>
                        <div class="course-item">
                            <span class="credits"><?php echo $course['credits']; ?></span> 
                            <span class="name"><?php echo $course['course_name']; ?></span>
                        </div>
                    <?php endif; endwhile; ?>
                    <div class="total-row"><span>Total Credits</span> <strong><?php echo $total_credits; ?></strong></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="general-info-section">
    <div class="requirements-container">
        <div class="section-title-area centered">
            <span class="small-caps-subtitle"><?php echo htmlspecialchars($settings['gen_subtitle'] ?? 'ACADEMIC STANDARDS'); ?></span>
            <h2><?php echo htmlspecialchars($settings['gen_title'] ?? 'General Information'); ?></h2>
            <div class="title-accent-line centered"></div>
        </div>

        <div class="rules-grid">
            <div class="rule-card">
                <i class="fas fa-clock"></i>
                <h4><?php echo htmlspecialchars($settings['gen_carnegie_h'] ?? 'Carnegie Units'); ?></h4>
                <p><?php echo htmlspecialchars($settings['gen_carnegie_p'] ?? 'MAA uses the Carnegie Unit...'); ?></p>
            </div>
            <div class="rule-card">
                <i class="fas fa-layer-group"></i>
                <h4><?php echo htmlspecialchars($settings['gen_load_h'] ?? 'Course Load'); ?></h4>
                <p><?php echo htmlspecialchars($settings['gen_load_p'] ?? 'Students must be enrolled...'); ?></p>
            </div>
            <div class="rule-card">
                <i class="fas fa-music"></i>
                <h4><?php echo htmlspecialchars($settings['gen_music_h'] ?? 'Private Music'); ?></h4>
                <p><?php echo htmlspecialchars($settings['gen_music_p'] ?? 'This requires one 30-min lesson...'); ?></p>
            </div>
        </div>

        <div class="sequence-box">
            <h3>Math and Science Sequence</h3>
            <div class="sequence-table-wrapper">
                <table class="custom-sequence-table">
                    <thead>
                        <tr>
                            <th>Department</th>
                            <th>Grade 9</th>
                            <th>Grade 10</th>
                            <th>Grade 11</th>
                            <th>Grade 12</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="dept-label">MATH</td>
                            <td><?php echo $settings['seq_m9'] ?? 'Algebra I'; ?></td>
                            <td><?php echo $settings['seq_m10'] ?? 'Geometry'; ?></td>
                            <td><?php echo $settings['seq_m11'] ?? 'Algebra II'; ?></td>
                            <td><?php echo $settings['seq_m12'] ?? 'Precalculus'; ?></td>
                        </tr>
                        <tr>
                            <td class="dept-label">SCIENCE</td>
                            <td><?php echo $settings['seq_s9'] ?? 'Physical Science'; ?></td>
                            <td><?php echo $settings['seq_s10'] ?? 'Biology'; ?></td>
                            <td><?php echo $settings['seq_s11'] ?? 'Chemistry'; ?></td>
                            <td><?php echo $settings['seq_s12'] ?? 'Physics'; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p class="sequence-note"><i class="fas fa-info-circle"></i> <?php echo $settings['seq_note1'] ?? ''; ?></p>
            <p class="sequence-note"><i class="fas fa-info-circle"></i> <?php echo $settings['seq_note2'] ?? ''; ?></p>
        </div>
    </div>
</section>

<section class="graduation-requirements-section">
    <div class="requirements-container">
        <div class="testing-center-box">
            <div class="testing-content">
                <div class="testing-icon"><i class="fas fa-edit"></i></div>
                <div class="testing-text">
                    <span class="small-caps-subtitle" style="color: #ff9100;"><?php echo $settings['act_subtitle'] ?? 'NATIONAL TESTING'; ?></span>
                    <h3><?php echo $settings['act_title'] ?? 'ACT Testing Center'; ?></h3>
                    <p><?php echo $settings['act_p'] ?? ''; ?></p>
                    <a href="<?php echo $settings['act_link_url'] ?? '#'; ?>" target="_blank" class="apply-now-link"><?php echo $settings['act_link_text'] ?? 'Visit ACT.org'; ?> <i class="fas fa-external-link-alt"></i></a>
                </div>
            </div>
        </div>

        <div class="section-title-area centered" style="margin-top: 80px;">
            <span class="small-caps-subtitle"><?php echo $settings['grad_subtitle'] ?? 'PATHWAY'; ?></span>
            <h2><?php echo $settings['grad_title'] ?? 'Graduation Requirements'; ?></h2>
            <div class="title-accent-line centered"></div>
            <p class="curriculum-intro"><?php echo $settings['grad_intro'] ?? ''; ?></p>
        </div>

        <div class="diploma-grid">
            <div class="diploma-card">
                <div class="diploma-header"><h4>Basic Diploma</h4></div>
                <div class="diploma-body">
                    <div class="stat-item"><span class="label">Total Credits</span> <span class="value"><?php echo $settings['grad_basic_credits'] ?? '22.5'; ?></span></div>
                    <div class="stat-item"><span class="label">Minimum GPA</span> <span class="value"><?php echo $settings['grad_basic_gpa'] ?? '1.50'; ?></span></div>
                    <p class="diploma-desc"><?php echo $settings['grad_basic_desc'] ?? ''; ?></p>
                </div>
            </div>
            <div class="diploma-card featured">
                <div class="diploma-header">
                    <div class="popular-tag">MOST COMMON</div>
                    <h4>General Diploma</h4>
                </div>
                <div class="diploma-body">
                    <div class="stat-item"><span class="label">Total Credits</span> <span class="value"><?php echo $settings['grad_gen_credits'] ?? '25.5'; ?></span></div>
                    <div class="stat-item"><span class="label">Minimum GPA</span> <span class="value"><?php echo $settings['grad_gen_gpa'] ?? '1.50'; ?></span></div>
                    <p class="diploma-desc"><?php echo $settings['grad_gen_desc'] ?? ''; ?></p>
                </div>
            </div>
            <div class="diploma-card">
                <div class="diploma-header"><h4>Intl College Prep</h4></div>
                <div class="diploma-body">
                    <div class="stat-item"><span class="label">Total Credits</span> <span class="value"><?php echo $settings['grad_intl_credits'] ?? '27.5'; ?></span></div>
                    <div class="stat-item"><span class="label">Minimum GPA</span> <span class="value"><?php echo $settings['grad_intl_gpa'] ?? '2.00'; ?></span></div>
                    <p class="diploma-desc"><?php echo $settings['grad_intl_desc'] ?? ''; ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="grad-table-section">
    <div class="requirements-container">
        <div class="table-intro-title"><h3><?php echo $settings['grad_table_title'] ?? 'Credit Distribution:'; ?></h3></div>
        <div class="table-card">
            <div class="responsive-table-wrapper">
                <table class="grad-detail-table">
                    <thead>
                        <tr>
                            <th>Course</th>
                            <th>College Prep</th>
                            <th>General</th>
                            <th>Basic</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($grad = mysqli_fetch_assoc($grad_result)): ?>
                        <tr>
                            <td><?php echo $grad['subject_name']; ?></td>
                            <td><?php echo $grad['college_prep']; ?></td>
                            <td><?php echo $grad['general']; ?></td>
                            <td><?php echo $grad['basic']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                    <tfoot>
                        <tr class="final-total-row">
                            <td>Total Credits</td>
                            <td><?php echo $settings['table_total_cp'] ?? '27.5'; ?></td>
                            <td><?php echo $settings['table_total_gen'] ?? '25.5'; ?></td>
                            <td><?php echo $settings['table_total_bas'] ?? '22.5'; ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>