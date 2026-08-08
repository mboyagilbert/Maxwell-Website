<?php 
include 'header.php'; 
$conn = new mysqli("localhost", "root", "", "maxwell_db");

// --- FETCH SETTINGS FROM DATABASE ---
$settings = [];
$res_settings = $conn->query("SELECT * FROM site_settings");
while($s = $res_settings->fetch_assoc()) { 
    $settings[$s['setting_key']] = $s['setting_value']; 
}

$heroTitle = $settings['timetable_hero_title'] ?? 'School Timetable';
$heroSubtitle = $settings['timetable_hero_subtitle'] ?? 'A balanced routine designed to maximize learning, spiritual growth, and personal development.';
$academicYear = $settings['timetable_academic_year'] ?? 'ACADEMIC YEAR 2025-2026';
$sectionTitle = $settings['timetable_section_title'] ?? 'School Timetable';

// --- FETCH TIMETABLE DATA FROM DATABASE ---
$timetableData = [];
$res_table = $conn->query("SELECT * FROM school_timetable ORDER BY sort_order ASC, time_slot ASC");
while($row = $res_table->fetch_assoc()) {
    $timetableData[$row['grade_level']][] = $row;
}
?>

<?php 
  // Map settings for the School Timetable page
  $hero_bg_key = 'timetable_hero_bg'; 
  $hero_badge  = $settings['timetable_hero_badge'] ?? 'THE DAILY PATHWAY';
  $hero_h1     = $heroTitle;
  $hero_p      = $heroSubtitle;

  include 'hero_section.php'; 
?>

<section class="timetable-section">
    <div class="requirements-container mb-50 tight-header">
        <div class="section-title-area centered">
            <span class="small-caps-subtitle"><?php echo htmlspecialchars($academicYear); ?></span>
            <h2><?php echo htmlspecialchars($sectionTitle); ?></h2>
            <div class="title-accent-line centered"></div>
        </div>

        <div class="grade-filter-box">
            <label for="gradeSelector">View Schedule For:</label>
            <div class="select-wrapper">
                <select id="gradeSelector">
                    <option value="9">Grade 9 (Freshmen)</option>
                    <option value="10">Grade 10 (Sophomores)</option>
                    <option value="11">Grade 11 (Juniors)</option>
                    <option value="12">Grade 12 (Seniors)</option>
                </select>
                <i class="fas fa-chevron-down"></i>
            </div>
        </div>

        <div class="table-card">
            <div class="table-header">
                <i class="fas fa-clock"></i>
                <h3 id="displayGradeTitle">Grade 9 Schedule</h3>
            </div>
            <div class="responsive-table-wrapper">
                <table class="schedule-table">
                    <thead>
                        <tr>
                            <th style="width: 12%">Time & Min</th>
                            <th style="width: 15%">Monday</th>
                            <th style="width: 15%">Tuesday</th>
                            <th style="width: 15%">Wednesday</th>
                            <th style="width: 15%">Thursday</th>
                            <th style="width: 15%">Friday</th>
                        </tr>
                    </thead>
                    <tbody id="timetableBody">
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<script>
    // This now converts your PHP database results into a JavaScript object automatically
    const timetableData = <?php echo json_encode($timetableData); ?>;
    const gradeNames = { "9": "Grade 9 (Freshmen)", "10": "Grade 10 (Sophomores)", "11": "Grade 11 (Juniors)", "12": "Grade 12 (Seniors)" };

    function renderSchedule(gradeId) {
        const rows = timetableData[gradeId] || [];
        const tbody = document.getElementById('timetableBody');
        if(!tbody) return;
        
        document.getElementById('displayGradeTitle').innerText = gradeNames[gradeId] + " Schedule";
        
        tbody.innerHTML = rows.map(row => {
            const isTuesdayWorship = row.time_slot === "7:30-8:10";
            return `
            <tr class="${row.row_type === 'shared' ? 'shared-row' : ''}">
                <td class="time-cell">
                    <strong>${row.time_slot}</strong>
                    <small>${row.duration} min</small>
                </td>
                <td>${row.monday || ''}</td>
                <td class="${isTuesdayWorship ? 'worship-highlight' : ''}">${row.tuesday || ''}</td>
                <td>${row.wednesday || ''}</td>
                <td>${row.thursday || ''}</td>
                <td class="${row.friday === '' ? 'friday-blank' : ''}">${row.friday || ''}</td>
            </tr>`;
        }).join('');
    }

    document.getElementById('gradeSelector').addEventListener('change', (e) => renderSchedule(e.target.value));
    document.addEventListener('DOMContentLoaded', () => renderSchedule("9"));
</script>

<?php include 'footer.php'; ?>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const menuBtn = document.getElementById('mobile-menu-btn');
        const nav = document.getElementById('main-navigation');
        const dropdowns = document.querySelectorAll('.dropdown');

        if (menuBtn && nav) {
            menuBtn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                nav.classList.toggle('active');
                menuBtn.classList.toggle('open'); 
            });
        }

        dropdowns.forEach(dropdown => {
            const link = dropdown.querySelector('a');
            link.addEventListener('click', function(e) {
                if (window.innerWidth <= 992) {
                    e.preventDefault();
                    e.stopPropagation();
                    const isOpen = dropdown.classList.contains('open');
                    dropdowns.forEach(d => d.classList.remove('open'));
                    if (!isOpen) { dropdown.classList.add('open'); }
                }
            });
        });

        document.addEventListener('click', function(e) {
            if (nav && !e.target.closest('.main-nav') && !e.target.closest('.menu-toggle')) {
                nav.classList.remove('active');
                dropdowns.forEach(d => d.classList.remove('open'));
                if(menuBtn) menuBtn.classList.remove('open');
            }
        });

        const header = document.querySelector('.site-header');
        const handleScroll = () => {
            if (window.scrollY > 10) { header.classList.add('scrolled'); } 
            else { header.classList.remove('scrolled'); }
        };
        window.addEventListener('scroll', handleScroll);
        handleScroll();
    });
</script>
</body>
</html>