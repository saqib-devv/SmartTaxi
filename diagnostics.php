<?php
/** Simple diagnostics for missing pages - open in browser: /Dragonwave/diagnostics.php */
require_once __DIR__ . '/wp-load.php';
header('Content-Type: text/plain; charset=utf-8');

echo "=== WordPress diagnostics ===\n\n";

// Basic site options
echo "WP_HOME: " . (get_option('home') ?: '(empty)') . "\n";
echo "WP_SITEURL: " . (get_option('siteurl') ?: '(empty)') . "\n";
echo "show_on_front: " . (get_option('show_on_front') ?: 'not set') . "\n";
echo "page_on_front (ID): " . (get_option('page_on_front') ?: '0') . "\n";
echo "page_for_posts (ID): " . (get_option('page_for_posts') ?: '0') . "\n\n";

// Theme and active plugins
echo "Active theme: " . get_option('template') . " / " . get_option('stylesheet') . "\n";
echo "Active plugins (count): " . count(get_option('active_plugins') ?: array()) . "\n";
$active = get_option('active_plugins') ?: array();
foreach ($active as $p) {
    echo " - " . $p . "\n";
}
echo "\n";

// Pages: published
$pages = get_posts(array('post_type' => 'page', 'post_status' => 'publish', 'numberposts' => -1));
echo "Published pages: " . count($pages) . "\n";
foreach ($pages as $p) {
    echo $p->ID . " | " . $p->post_title . " | " . $p->post_status . " | " . get_permalink($p->ID) . "\n";
}
echo "\n";

// Totals in posts table
global $wpdb;
$total_posts = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->posts}");
echo "Total rows in {$wpdb->posts}: " . $total_posts . "\n";

// Show recent 10 rows types to see if pages exist but with different status
$recent = $wpdb->get_results("SELECT ID, post_title, post_status, post_type FROM {$wpdb->posts} ORDER BY ID DESC LIMIT 10");
echo "\nRecent 10 rows in posts table:\n";
foreach ($recent as $r) {
    echo $r->ID . " | " . $r->post_type . " | " . $r->post_status . " | " . $r->post_title . "\n";
}

echo "\n=== end ===\n";
?>