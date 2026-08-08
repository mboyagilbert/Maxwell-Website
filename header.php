<?php
include 'db_connect.php';
$current_page = basename($_SERVER['PHP_SELF']);

// Fetch Site Identity
$settings_query = $conn->query("SELECT setting_key, setting_value FROM site_settings");
$settings = [];
while($row = $settings_query->fetch_assoc()) { $settings[$row['setting_key']] = $row['setting_value']; }

// Fetch Navbar Menu
$menu_query = $conn->query("SELECT * FROM navbar_menu ORDER BY parent_id ASC, sort_order ASC");
$menu_items = [];
while($row = $menu_query->fetch_assoc()) {
    if ($row['parent_id'] == null) {
        $menu_items[$row['id']] = $row;
        $menu_items[$row['id']]['children'] = [];
    } else {
        $menu_items[$row['parent_id']]['children'][] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($settings['site_name'] ?? 'Maxwell Adventist Academy') ?></title>
    <link rel="icon" type="image/png" href="<?= htmlspecialchars($settings['favicon'] ?? 'images/MAA-round-logo.png') ?>">
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@800;900&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<header class="site-header">
    <div class="container">
        <div class="logo">
            <a href="index.php">
                <img src="<?= htmlspecialchars($settings['header_logo'] ?? 'images/MAA-long-logo.png') ?>" alt="Logo">
            </a>
        </div>
        <button class="menu-toggle" id="mobile-menu-btn"><span></span><span></span><span></span></button>
        <nav class="main-nav" id="main-navigation">
            <ul>
                <?php foreach ($menu_items as $item): 
                    $has_children = !empty($item['children']);
                    $child_links = array_column($item['children'], 'link');
                    $is_active = ($current_page == $item['link'] || in_array($current_page, $child_links)) ? 'active' : '';
                ?>
                    <li class="<?= $has_children ? 'dropdown' : '' ?>">
                        <a href="<?= $item['link'] ?>" class="<?= $is_active ?>">
                            <?= htmlspecialchars($item['label']) ?>
                        </a>
                        <?php if ($has_children): ?>
                            <ul class="dropdown-menu">
                                <?php foreach ($item['children'] as $child): ?>
                                    <li><a href="<?= $child['link'] ?>"><?= htmlspecialchars($child['label']) ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </div>
</header>