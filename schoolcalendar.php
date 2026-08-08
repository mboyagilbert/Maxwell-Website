<?php 
include 'header.php'; 
// Database Connection
$conn = new mysqli("localhost", "root", "", "maxwell_db");

// --- FETCH SETTINGS FROM DATABASE ---
$settings = [];
$res_settings = $conn->query("SELECT * FROM site_settings");
while($s = $res_settings->fetch_assoc()) { 
    $settings[$s['setting_key']] = $s['setting_value']; 
}

$heroTitle = $settings['calendar_hero_title'] ?? 'Academic & Events';
$heroSubtitle = $settings['calendar_hero_subtitle'] ?? 'Stay informed and engaged with our vibrant school life.';
$sectionSubtitle = $settings['calendar_section_subtitle'] ?? 'OUR EVENTS';
$academicYear = $settings['calendar_academic_year'] ?? ''; // Added to fetch from DB

// --- DYNAMIC YEAR LOGIC ---
$currentYear = date('Y');
$currentMonthNum = date('n'); 
$startYear = ($currentMonthNum <= 7) ? $currentYear - 1 : $currentYear; 
$nextYear = $startYear + 1;

// Fallback logic if database academic year is empty
if (empty($academicYear)) {
    $academicYear = "$startYear-$nextYear School Calendar";
}

$monthNames = [
    "aug" => "August $startYear", "sep" => "September $startYear", "oct" => "October $startYear",
    "nov" => "November $startYear", "dec" => "December $startYear", "jan" => "January $nextYear",
    "feb" => "February $nextYear", "mar" => "March $nextYear", "apr" => "April $nextYear",
    "may" => "May $nextYear", "jun" => "June $nextYear", "jul" => "July $nextYear"
];
?>

<?php 
  // Map settings for the School Calendar page
  $hero_bg_key = 'calendar_hero_bg'; 
  $hero_badge  = $settings['calendar_hero_badge'] ?? 'MAXWELL CALENDAR';
  $hero_h1     = $heroTitle;
  $hero_p      = $heroSubtitle;

  include 'hero_section.php'; 
?>

<section class="calendar-focused-section">
    <div class="calendar-container mb-50 tight-header">
        <div class="centered">
            <span class="small-caps-subtitle"><?php echo htmlspecialchars($sectionSubtitle); ?></span>
            <h2><?php echo htmlspecialchars($academicYear); ?></h2>
            <div class="title-accent-line"></div>
        </div>

        <div class="grade-filter-box">
            <label for="month-select">Choose a Month:</label>
            <div class="select-wrapper">
                <select id="month-select">
                    <?php foreach($monthNames as $val => $name): ?>
                        <option value="<?php echo $val; ?>"><?php echo $name; ?></option>
                    <?php endforeach; ?>
                </select>
                <i class="fas fa-chevron-down"></i>
            </div>
        </div>

        <div class="table-card calendar-display-card">
            <div class="table-header">
                <i class="fas fa-calendar-alt"></i>
                <h3 id="display-month-name">Select a Month</h3>
            </div>

            <div id="calendar-content-area">
                <?php
                $months = ["aug", "sep", "oct", "nov", "dec", "jan", "feb", "mar", "apr", "may", "jun", "jul"];

                foreach ($months as $m) {
                    $result = $conn->query("SELECT * FROM school_calendar WHERE event_month = '$m' ORDER BY ABS(event_days) ASC");
                    
                    echo '<div class="month-content" id="content-' . $m . '" style="display:none;">';
                    echo '<ul class="activity-list">';

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $dateClass = (strlen($row['event_days']) > 6) ? 'day-circle long-date' : 'day-circle';
                            $styled_desc = preg_replace('/\[(.*?)\]/', '<span class="important-bracket">[$1]</span>', htmlspecialchars($row['event_description']));

                            echo '<li>
                                    <span class="' . $dateClass . '">' . $row['event_days'] . '</span>
                                    <div class="act-info">
                                        <strong>' . $row['event_title'] . '</strong>
                                        <p>' . $styled_desc . '</p>
                                    </div>
                                  </li>';
                        }
                    } else {
                        echo '<li><div class="act-info"><p>No events scheduled for this month.</p></div></li>';
                    }
                    echo '</ul></div>';
                }
                ?>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const monthSelect = document.getElementById('month-select');
        const displayTitle = document.getElementById('display-month-name');
        const months = document.querySelectorAll('.month-content');

        const switchMonth = (monthValue) => {
            const selectedOption = monthSelect.querySelector(`option[value="${monthValue}"]`);
            if (selectedOption) {
                displayTitle.textContent = selectedOption.text;
                months.forEach(m => { m.style.display = 'none'; m.style.opacity = '0'; });
                const activeMonth = document.getElementById('content-' + monthValue);
                if (activeMonth) {
                    activeMonth.style.display = 'block';
                    setTimeout(() => { activeMonth.style.opacity = '1'; }, 50);
                }
            }
        };

        const date = new Date();
        const monthNamesJS = ["jan", "feb", "mar", "apr", "may", "jun", "jul", "aug", "sep", "oct", "nov", "dec"];
        let currentMonthValue = monthNamesJS[date.getMonth()]; 

        if (!document.getElementById('content-' + currentMonthValue)) {
            currentMonthValue = 'aug'; 
        }

        monthSelect.value = currentMonthValue;
        switchMonth(currentMonthValue);

        monthSelect.addEventListener('change', (e) => switchMonth(e.target.value));
    });
</script>
</body>
</html>