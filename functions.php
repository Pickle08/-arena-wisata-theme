<?php
/**
 * Arena Wisata Theme bootstrap.
 */

if (!defined('ABSPATH')) {
    exit;
}

define('ARENA_THEME_DIR', get_template_directory());
define('ARENA_THEME_URI', get_template_directory_uri());

require_once ARENA_THEME_DIR . '/inc/post-types.php';
require_once ARENA_THEME_DIR . '/inc/helpers.php';
require_once ARENA_THEME_DIR . '/inc/seeder.php';
require_once ARENA_THEME_DIR . '/inc/catalog.php';
require_once ARENA_THEME_DIR . '/inc/meta-boxes.php';
require_once ARENA_THEME_DIR . '/inc/registration.php';

/**
 * Theme supports, menus, image sizes.
 */
function arena_setup()
{
    load_theme_textdomain('arena-wisata', ARENA_THEME_DIR . '/languages');

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'gallery', 'caption', 'style', 'script'));
    add_theme_support(
        'custom-logo',
        array(
            'height' => 80,
            'width' => 240,
            'flex-height' => true,
            'flex-width' => true,
        )
    );

    register_nav_menus(
        array(
            'primary' => __('Menu Utama', 'arena-wisata'),
            'footer' => __('Menu Footer', 'arena-wisata'),
        )
    );

    add_image_size('arena-card', 320, 320, true);
    add_image_size('arena-hero', 1200, 800, true);
}
add_action('after_setup_theme', 'arena_setup');

/**
 * Enqueue assets. filemtime() as version so browser cache busts on every edit.
 */
function arena_enqueue_assets()
{
    $css_main = '/assets/css/main.css';
    $css_anim = '/assets/css/animations.css';
    $js_ui = '/assets/js/ui-interactions.js';

    wp_enqueue_style('arena-main', ARENA_THEME_URI . $css_main, array(), filemtime(ARENA_THEME_DIR . $css_main));
    wp_enqueue_style('arena-animations', ARENA_THEME_URI . $css_anim, array('arena-main'), filemtime(ARENA_THEME_DIR . $css_anim));
    wp_enqueue_script('arena-ui', ARENA_THEME_URI . $js_ui, array(), filemtime(ARENA_THEME_DIR . $js_ui), array('in_footer' => true, 'strategy' => 'defer'));
}
add_action('wp_enqueue_scripts', 'arena_enqueue_assets');