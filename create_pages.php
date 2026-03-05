<?php
require_once __DIR__ . '/wp-load.php';

// Create Home page
$home_page = array(
    'post_title'    => 'Home',
    'post_content'  => 'Welcome to DragonWave. This is our home page.',
    'post_status'   => 'publish',
    'post_type'     => 'page'
);
$home_id = wp_insert_post($home_page);

// Create About page
$about_page = array(
    'post_title'    => 'About',
    'post_content'  => 'About DragonWave - Learn more about our company and services.',
    'post_status'   => 'publish',
    'post_type'     => 'page'
);
$about_id = wp_insert_post($about_page);

// Create primary menu if it doesn't exist
$menu_name = 'Primary Menu';
$menu_exists = wp_get_nav_menu_object($menu_name);
if (!$menu_exists) {
    $menu_id = wp_create_nav_menu($menu_name);
} else {
    $menu_id = $menu_exists->term_id;
}

// Add pages to menu
wp_update_nav_menu_item($menu_id, 0, array(
    'menu-item-title' => 'Home',
    'menu-item-object-id' => $home_id,
    'menu-item-object' => 'page',
    'menu-item-status' => 'publish',
    'menu-item-type' => 'post_type',
    'menu-item-position' => 1
));

wp_update_nav_menu_item($menu_id, 0, array(
    'menu-item-title' => 'About',
    'menu-item-object-id' => $about_id,
    'menu-item-object' => 'page',
    'menu-item-status' => 'publish',
    'menu-item-type' => 'post_type',
    'menu-item-position' => 2
));

// Set Home as front page
update_option('show_on_front', 'page');
update_option('page_on_front', $home_id);

echo "Created:\n";
echo "- Home page (ID: $home_id)\n";
echo "- About page (ID: $about_id)\n";
echo "- Added both to Primary Menu\n";
echo "- Set Home as front page\n";
?>