<?php
// Lensa Rev favicon: LR mark on a dark tile, served from the plugin's icons/ folder.
if (!defined('ABSPATH')) exit;

function lensarev_favicon_tags() {
    $u = plugins_url('icons/', __FILE__);
    $v = '?v=1';
    echo '<link rel="icon" href="' . esc_url($u . 'favicon.ico' . $v) . '" sizes="48x48">' . "\n";
    echo '<link rel="icon" type="image/png" href="' . esc_url($u . 'favicon-32.png' . $v) . '" sizes="32x32">' . "\n";
    echo '<link rel="icon" type="image/png" href="' . esc_url($u . 'favicon-192.png' . $v) . '" sizes="192x192">' . "\n";
    echo '<link rel="apple-touch-icon" href="' . esc_url($u . 'apple-touch-icon.png' . $v) . '">' . "\n";
    echo '<meta name="theme-color" content="#0a0a0b">' . "\n";
}
// Our tags replace WordPress's own site icon output everywhere.
remove_action('wp_head', 'wp_site_icon', 99);
remove_action('admin_head', 'wp_site_icon');
remove_action('login_head', 'wp_site_icon');
add_action('wp_head', 'lensarev_favicon_tags', 2);
add_action('admin_head', 'lensarev_favicon_tags');
add_action('login_head', 'lensarev_favicon_tags');
