<?php
session_start();

// Security: If the user is not logged in, kick them back to the login page
if(!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Maxwell Academy</title>
    <link rel="icon" type="image/png" href="images/MAA-round-logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --navy: #05203d;
            --orange: #d47019;
            --light-bg: #f4f7f9;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--light-bg);
            margin: 0;
            display: flex;
        }

        /* Sidebar Styling */
        .sidebar {
            width: 260px;
            background: var(--navy);
            height: 100vh;
            color: white;
            padding: 20px;
            position: fixed;
        }

        .sidebar h2 {
            font-size: 1.2rem;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding-bottom: 20px;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
            margin-top: 30px;
        }

        .sidebar ul li {
            padding: 15px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .sidebar ul li a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: 0.3s;
        }

        .sidebar ul li a:hover {
            color: var(--orange);
        }

        /* Main Content */
        .main-content {
            margin-left: 300px;
            padding: 40px;
            width: calc(100% - 300px);
        }

        .header-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .logout-btn {
            background: #e74c3c;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 0.9rem;
        }

        /* Dashboard Grid */
        .stats-grid {
            display: grid;
            /* Updated to exactly 6 per line */
            grid-template-columns: repeat(6, 1fr);
            gap: 20px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            text-align: center;
            transition: transform 0.3s;
            cursor: pointer;
            border-bottom: 4px solid var(--navy);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            border-bottom-color: var(--orange);
        }

        .stat-card i {
            font-size: 2.5rem;
            color: var(--navy);
            margin-bottom: 15px;
        }

        .stat-card h3 {
            margin: 0;
            color: #333;
            font-size: 1.1rem;
        }

        .stat-card p {
            color: #777;
            font-size: 0.85rem;
        }
        h2 { color: var(--navy); margin-top: 0; }
        h2 { color: var(--orange) !important; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 0; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>MAXWELL ADMIN</h2>
        <ul>
            <li><a href="admin_dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="manage_staff.php"><i class="fas fa-users"></i> Staff Directory</a></li>
            <li><a href="manage_news.php"><i class="fas fa-newspaper"></i> Latest News</a></li>
            <li><a href="manage_admission_requirements.php"><i class="fas fa-list-ul"></i> Admission Requirements</a></li>
            <li><a href="manage_calendar.php"><i class="fas fa-calendar-check"></i> School Calendar</a></li>
            <li><a href="manage_timetable.php"><i class="fas fa-calendar-alt"></i> Timetables</a></li>
            <li><a href="manage_fees.php"><i class="fas fa-money-bill-wave"></i> School Fees</a></li>
            <li><a href="settings.php"><i class="fas fa-cog"></i> General Settings</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header-flex">
            <div>
                <h1 class="navy-title">Welcome, Admin</h1>
                <p class="body-grey">Manage your website content efficiently.</p>
            </div>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>

        <div class="stats-grid">
            <div class="stat-card" onclick="window.location='manage_home.php'">
                <i class="fas fa-home"></i>
                <h3>Home Page</h3>
                <p>Manage the Home Page</p>
            </div>

            <div class="stat-card" onclick="window.location='manage_admission_process.php'">
                <i class="fas fa-pen-alt"></i>
                <h3>Admission Process</h3>
                <p>Manage Admission Process</p>
            </div>

            <div class="stat-card" onclick="window.location='manage_online_application.php'">
                <i class="fas fa-laptop"></i>
                <h3>Online Application</h3>
                <p>Manage Online Application</p>
            </div>

            <div class="stat-card" onclick="window.location='manage_admission_requirements.php'">
                <i class="fas fa-list-ul"></i>
                <h3>Admission Requirements</h3>
                <p>Manage Requirements</p>
            </div>

            <div class="stat-card" onclick="window.location='manage_fees.php'">
                <i class="fas fa-money-bill-wave"></i>
                <h3>Fees</h3>
                <p>Update Payment Structures</p>
            </div>

            <div class="stat-card" onclick="window.location='manage_intstudents.php'">
                <i class="fas fa-user-friends"></i>
                <h3>International Students</h3>
                <p>Manage International Students</p>
            </div>

            <div class="stat-card" onclick="window.location='manage_calendar.php'">
                <i class="fas fa-calendar-days"></i>
                <h3>School Calendar</h3>
                <p>Update Academic Dates</p>
            </div>

            <div class="stat-card" onclick="window.location='manage_timetable.php'">
                <i class="fas fa-file-pdf"></i>
                <h3>Timetables</h3>
                <p>Upload New Schedules</p>
            </div>

            <div class="stat-card" onclick="window.location='manage_nhs.php'">
                <i class="fas fa-award"></i>
                <h3>NHS</h3>
                <p>National Honor Society</p>
            </div>

            <div class="stat-card" onclick="window.location='manage_about.php'">
                <i class="fas fa-address-card"></i>
                <h3>About Us</h3>
                <p>Manage About Us</p>
            </div>

            <div class="stat-card" onclick="window.location='manage_staff.php'">
                <i class="fas fa-chalkboard-teacher"></i>
                <h3>Staff</h3>
                <p>Add or Edit Faculty Members</p>
            </div>

            <div class="stat-card" onclick="window.location='manage_news.php'">
                <i class="fas fa-bullhorn"></i>
                <h3>Latest News</h3>
                <p>Post the Latest News & Videos</p>
            </div>

            <div class="stat-card" onclick="window.location='manage_gallery.php'">
                <i class="fas fa-photo-video"></i>
                <h3>Gallery</h3>
                <p>Add or Delete Photos</p>
            </div>

            <div class="stat-card" onclick="window.location='manage_alumni.php'">
                <i class="fas fa-user-graduate"></i>
                <h3>Alumni</h3>
                <p>Manage School Graduates</p>
            </div>

            <div class="stat-card" onclick="window.location='manage_contacts.php'">
                <i class="fas fa-phone-square"></i>
                <h3>Contact Us</h3>
                <p>Edit Contacts</p>
            </div>

            <div class="stat-card" onclick="window.location='manage_boys_dorm.php'">
                <i class="fas fa-mars"></i>
                <h3>Boys' Dorm</h3>
                <p>Update Boys' Dorm</p>
            </div>

            <div class="stat-card" onclick="window.location='manage_girls_dorm.php'">
                <i class="fas fa-venus"></i>
                <h3>Girls' Dorm</h3>
                <p>Update Girls' Dorm</p>
            </div>

            <div class="stat-card" onclick="window.location='manage_cafeteria.php'">
                <i class="fas fa-hamburger"></i>
                <h3>Cafeteria</h3>
                <p>Edit Cafeteria</p>
            </div>

            <div class="stat-card" onclick="window.location='manage_asb.php'">
                <i class="fas fa-user-tie"></i>
                <h3>ASB</h3>
                <p>Edit Student Body</p>
            </div>

            <div class="stat-card" onclick="window.location='manage_header.php'">
                <i class="fa-solid fa-heading"></i>
                <h3>Header</h3>
                <p>Manage Website Header</p>
            </div>

            <div class="stat-card" onclick="window.location='manage_footer.php'">
                <i class="fa-solid fa-f"></i>
                <h3>Footer</h3>
                <p>Manage Website Footer</p>
            </div>

            <div class="stat-card" onclick="window.location='manage_hero.php'">
                <i class="fas fa-crosshairs"></i>
                <h3>Hero</h3>
                <p>Manage Hero for all pages</p>
            </div>
        </div>
    </div>

    <?php include 'timeout_manager.php'; ?>

</body>
</html>