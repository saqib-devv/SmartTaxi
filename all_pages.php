<?php
/** List all pages (including trashed/drafts) for debugging */
require_once __DIR__ . '/wp-load.php';
header('Content-Type: text/plain; charset=utf-8');

echo "All pages in wp_posts (post_type=page):\n\n";

global $wpdb;
$rows = $wpdb->get_results("SELECT ID, post_title, post_status, post_date, LENGTH(post_content) AS content_len FROM {$wpdb->posts} WHERE post_type = 'page' ORDER BY ID ASC");
if (!$rows) {
    echo "No rows returned.\n";
    exit;
}
foreach ($rows as $r) {
    printf("ID: %d | status: %s | date: %s | len: %d | title: %s\n", $r->ID, $r->post_status, $r->post_date, $r->content_len, $r->post_title);
}

?>