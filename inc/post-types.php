<?php
/**
 * Custom Post Type "pelatihan" and its taxonomies.
 */

if (!defined('ABSPATH')) {
    exit;
}

function arena_register_post_types()
{
    register_post_type(
        'pelatihan',
        array(
            'labels' => array(
                'name' => __('Pelatihan', 'arena-wisata'),
                'singular_name' => __('Pelatihan', 'arena-wisata'),
                'add_new_item' => __('Tambah Pelatihan', 'arena-wisata'),
                'edit_item' => __('Edit Pelatihan', 'arena-wisata'),
                'all_items' => __('Semua Pelatihan', 'arena-wisata'),
            ),
            'public' => true,
            'has_archive' => false, // The catalog lives on the front page.
            'menu_icon' => 'dashicons-welcome-learn-more',
            'menu_position' => 5,
            'rewrite' => array('slug' => 'pelatihan'),
            'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
            'show_in_rest' => true,
        )
    );
}
add_action('init', 'arena_register_post_types');

function arena_register_taxonomies()
{
    $taxonomies = array(
        'jenis_pelatihan' => array('Jenis Pelatihan', 'Jenis Pelatihan', true),  // Sertifikasi / Non Sertifikasi
        'kategori' => array('Kategori', 'Kategori', true),                  // K3 & Safety, etc.
        'metode' => array('Metode', 'Metode', false),                     // Online / Tatap Muka
        'lokasi' => array('Lokasi', 'Lokasi', false),                     // Yogyakarta, etc.
    );

    foreach ($taxonomies as $slug => $cfg) {
        register_taxonomy(
            $slug,
            'pelatihan',
            array(
                'labels' => array(
                    'name' => $cfg[0],
                    'singular_name' => $cfg[1],
                ),
                'hierarchical' => $cfg[2],
                'public' => true,
                'show_admin_column' => true,
                'show_in_rest' => true,
                // IMPORTANT: no query_var. Public query vars like ?kategori=x would
                // hijack the main query on the front page. We use our own GET params
                // (f_kategori, f_metode, ...) with custom WP_Query instead.
                'query_var' => false,
                'rewrite' => array('slug' => $slug),
            )
        );
    }
}
add_action('init', 'arena_register_taxonomies');

/**
 * Flush rewrite rules once on activation so single pelatihan URLs resolve.
 */
function arena_flush_on_activation()
{
    arena_register_post_types();
    arena_register_taxonomies();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'arena_flush_on_activation');