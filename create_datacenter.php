<?php
require_once __DIR__ . '/wp-load.php';

// Create a new page for the server room images
$page = array(
    'post_title'    => 'Our Data Center',
    'post_content'  => '<!-- wp:heading {"level":1} -->
<h1>Our State-of-the-Art Data Center</h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Welcome to our advanced data center facility, where we maintain the highest standards of security, reliability, and performance.</p>
<!-- /wp:paragraph -->

<!-- wp:gallery {"linkTo":"media"} -->
<figure class="wp-block-gallery has-nested-images columns-default is-cropped">
</figure>
<!-- /wp:gallery -->

<!-- wp:paragraph -->
<p>Our data center features:</p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul>
<li>24/7 Monitoring and Support</li>
<li>Advanced Security Systems</li>
<li>Redundant Power Systems</li>
<li>Climate-Controlled Environment</li>
<li>High-Speed Network Infrastructure</li>
</ul>
<!-- /wp:list -->',
    'post_status'   => 'publish',
    'post_type'     => 'page'
);

$page_id = wp_insert_post($page);

// Add to primary menu
$menu_name = 'Primary Menu';
$menu_exists = wp_get_nav_menu_object($menu_name);
if ($menu_exists) {
    wp_update_nav_menu_item($menu_exists->term_id, 0, array(
        'menu-item-title' => 'Data Center',
        'menu-item-object-id' => $page_id,
        'menu-item-object' => 'page',
        'menu-item-status' => 'publish',
        'menu-item-type' => 'post_type',
        'menu-item-position' => 3
    ));
}

echo "Created Data Center page with ID: $page_id\n";
echo "Added to Primary Menu\n";
?>