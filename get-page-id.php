<?php
if (php_sapi_name() === 'cli' && !isset($_SERVER['HTTP_HOST'])) {
    $_SERVER['HTTP_HOST'] = 'localhost';
}
require_once('wp-load.php');
$p = get_page_by_path('tour-kediri-landing');
if ($p) {
    echo "PAGE_ID:" . $p->ID . "\n";
    echo "PAGE_SLUG:" . $p->post_name . "\n";
} else {
    echo "PAGE_NOT_FOUND. Listing all pages:\n";
    $pages = get_pages();
    foreach ($pages as $page) {
        echo "ID: " . $page->ID . " - Slug: " . $page->post_name . " - Title: " . $page->post_title . "\n";
    }
}
?>
