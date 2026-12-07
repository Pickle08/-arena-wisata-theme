<?php
/**
 * Admin meta box for the "pelatihan" detail data (no plugin needed).
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * key => array( label, input type, help text ). Single source for render + save.
 */
function arena_meta_fields()
{
    return array(
        '_arena_tanggal_mulai' => array('Tanggal Mulai', 'date', ''),
        '_arena_tanggal_selesai' => array('Tanggal Selesai', 'date', ''),
        '_arena_badge' => array('Keterangan Sertifikasi', 'text', 'Tampil di bawah judul pada hero. Kosongkan jika tidak ada.'),
        '_arena_modul' => array('Modul yang Dipelajari', 'textarea', 'Baris diawali "#" = judul kelompok. Baris lain = materi di kelompok itu.'),
        '_arena_persyaratan' => array('Persyaratan Peserta', 'textarea', 'Satu item per baris.'),
        '_arena_fasilitas' => array('Fasilitas', 'textarea', 'Satu item per baris.'),
        '_arena_training' => array('Training Method', 'textarea', 'Satu item per baris.'),
        '_arena_jadwal' => array('Jadwal Tersedia', 'textarea', 'Satu jadwal per baris, format: Tanggal | Tempat | Kota'),
    );
}

function arena_add_meta_boxes()
{
    add_meta_box('arena_detail', __('Detail Pelatihan', 'arena-wisata'), 'arena_render_meta_box', 'pelatihan', 'normal', 'high');
}
add_action('add_meta_boxes', 'arena_add_meta_boxes');

function arena_render_meta_box($post)
{
    wp_nonce_field('arena_save_detail', 'arena_detail_nonce');

    echo '<table class="form-table" role="presentation">';
    foreach (arena_meta_fields() as $key => $field) {
        list($label, $type, $help) = $field;
        $value = get_post_meta($post->ID, $key, true);

        echo '<tr><th scope="row"><label for="' . esc_attr($key) . '">' . esc_html($label) . '</label></th><td>';

        if ('textarea' === $type) {
            printf('<textarea id="%1$s" name="%1$s" rows="6" class="large-text">%2$s</textarea>', esc_attr($key), esc_textarea($value));
        } else {
            printf('<input type="%1$s" id="%2$s" name="%2$s" value="%3$s" class="regular-text">', esc_attr($type), esc_attr($key), esc_attr($value));
        }

        if ($help) {
            echo '<p class="description">' . esc_html($help) . '</p>';
        }
        echo '</td></tr>';
    }
    echo '</table>';
}

function arena_valid_date($s)
{
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $s, $m)) {
        return false;
    }
    return checkdate((int) $m[2], (int) $m[3], (int) $m[1]);
}

function arena_save_meta_box($post_id)
{
    if (!isset($_POST['arena_detail_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['arena_detail_nonce'])), 'arena_save_detail')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    foreach (arena_meta_fields() as $key => $field) {
        $raw = (isset($_POST[$key]) && is_string($_POST[$key])) ? wp_unslash($_POST[$key]) : '';

        if ('date' === $field[1]) {
            $value = arena_valid_date($raw) ? $raw : '';
        } elseif ('textarea' === $field[1]) {
            $value = sanitize_textarea_field($raw);
        } else {
            $value = sanitize_text_field($raw);
        }

        if ('' === $value) {
            delete_post_meta($post_id, $key);
        } else {
            update_post_meta($post_id, $key, $value);
        }
    }
}
add_action('save_post_pelatihan', 'arena_save_meta_box');