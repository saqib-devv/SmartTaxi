<?php
require_once __DIR__ . '/wp-load.php';

// Create About page with more detailed content
$about_page = array(
    'post_title'    => 'About Us',
    'post_content'  => '<!-- wp:heading {"level":1} -->
<h1>About Us</h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Welcome to DragonWave. We are dedicated to providing excellent services and solutions to our customers.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Our company has been at the forefront of innovation and customer service, committed to delivering the highest quality products and services.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2>Our Mission</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>To provide exceptional service and innovative solutions that exceed our customers\' expectations.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2>Contact Information</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Feel free to reach out to us:</p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul>
<li>Email: contact@example.com</li>
<li>Phone: (555) 123-4567</li>
<li>Address: Your Business Address</li>
</ul>
<!-- /wp:list -->',
    'post_status'   => 'publish',
    'post_type'     => 'page',
    'page_template' => 'default'
);

$about_id = wp_insert_post($about_page);

// Create main menu if it doesn't exist
$menu_name = 'Primary Menu';
$menu_exists = wp_get_nav_menu_object($menu_name);
if (!$menu_exists) {
    $menu_id = wp_create_nav_menu($menu_name);
} else {
    $menu_id = $menu_exists->term_id;
}

// Add About page to menu
wp_update_nav_menu_item($menu_id, 0, array(
    'menu-item-title' => 'About Us',
    'menu-item-object-id' => $about_id,
    'menu-item-object' => 'page',
    'menu-item-status' => 'publish',
    'menu-item-type' => 'post_type',
    'menu-item-position' => 2
));

// Set menu location
$locations = get_theme_mod('nav_menu_locations');
$locations['primary'] = $menu_id;
set_theme_mod('nav_menu_locations', $locations);

echo "Created About page with ID: $about_id\n";
echo "Added to Primary Menu\n";
?>