<?php
// Load WordPress to use its database functions
require_once('wp-load.php');

$theme_name = 'sella-glowup-theme';

echo "Updating theme to: $theme_name...\n";

// Update the active theme in the database
update_option('template', $theme_name);
update_option('stylesheet', $theme_name);
update_option('current_theme', $theme_name);

echo "Success! Theme updated to $theme_name. Please refresh your browser.\n";
?>
