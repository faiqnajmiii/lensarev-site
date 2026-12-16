<?php
/**
 * Plugin Name: Lensa Rev Site
 * Description: Landing page Lensa Rev (portfolio, pakej, tempahan Amelia, kalkulator perjalanan). Pilih template "Lensa Rev (landing)" pada mana-mana page.
 * Version: 1.0.0
 * Author: Lensa Rev
 */
if (!defined('ABSPATH')) exit;
const LENSAREV_TPL = 'lensarev-landing';

add_filter('theme_page_templates', function ($t) { $t[LENSAREV_TPL] = 'Lensa Rev (landing)'; return $t; });

function lensarev_is_landing() {
    return is_singular('page') && get_page_template_slug(get_queried_object_id()) === LENSAREV_TPL;
}

add_filter('template_include', function ($tpl) {
    if (!lensarev_is_landing()) return $tpl;
    add_theme_support('title-tag');
    return __DIR__ . '/template.php';
}, 99);

// Our page brings its own design: drop the theme's and block-library CSS on it.
add_action('wp_enqueue_scripts', function () {
    if (!lensarev_is_landing()) return;
    $theme = [get_template_directory_uri(), get_stylesheet_directory_uri()];
    foreach (wp_styles()->queue as $h) {
        $src = wp_styles()->registered[$h]->src ?? '';
        foreach ($theme as $t) if ($src && strpos($src, $t) === 0) wp_dequeue_style($h);
    }
    foreach (wp_styles()->queue as $h) {
        if (strpos($h, 'woocommerce') === 0 || strpos($h, 'wc-blocks') === 0) wp_dequeue_style($h);
    }
    foreach (['wp-block-library', 'wp-block-library-theme', 'global-styles', 'classic-theme-styles'] as $h) wp_dequeue_style($h);
    // The theme's local @font-face rules reuse our font names (Inter, Archivo) without the width axis.
    remove_action('wp_head', 'wp_print_font_faces', 50);
}, 999);
