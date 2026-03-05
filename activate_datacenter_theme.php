<?php
require_once __DIR__ . '/wp-load.php';

// Activate our custom theme
switch_theme('dragonwave-datacenter');

// Create uploads directory if it doesn't exist
$upload_dir = wp_upload_dir();
if (!file_exists($upload_dir['path'])) {
    wp_mkdir_p($upload_dir['path']);
}

// Create an array of image data
$server_images = array(
    array(
        'name' => 'server-room-1',
        'title' => 'Server Room Main View',
        'description' => 'Main view of our state-of-the-art server facility'
    ),
    array(
        'name' => 'server-room-2',
        'title' => 'Network Infrastructure',
        'description' => 'High-performance networking equipment'
    ),
    array(
        'name' => 'server-room-3',
        'title' => 'Server Racks',
        'description' => 'Enterprise-grade server racks with redundant power'
    )
);

echo "Theme 'DragonWave Datacenter' activated\n";
echo "Please upload your server room images through the WordPress admin:\n";
echo "1. Go to: http://localhost/Dragonwave/wp-admin/upload.php\n";
echo "2. Click 'Add New'\n";
echo "3. Upload your server room images\n";
?>