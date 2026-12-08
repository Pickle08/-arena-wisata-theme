<?php
/**
 * Registration backend: CPT "pendaftaran", admin-post handler, admin UI.
 *
 * Flow: JS fetch (or plain POST without JS) -> admin-post.php?action=arena_registration
 * -> nonce, honeypot, rate limit, sanitize + server-side validation -> save as CPT.
 */

if (!defined('ABSPATH')) {
    exit;
}

function arena_registration_fields()
{
    return array(
        'judul_pelatihan' => 'Judul Pelatihan',
        'jumlah_peserta' => 'Jumlah Peserta',
        'nama_perusahaan' => 'Nama Perusahaan',
        'pic_nama' => 'Nama PIC',
        'pic_jabatan' => 'Jabatan',
        'pic_email' => 'Email',
        'pic_wa' => 'No. WhatsApp',
        'tanggal_preferensi' => 'Preferensi Tanggal',
        'metode_preferensi' => 'Metode Pelatihan',
        'catatan' => 'Catatan Tambahan',
    );
}

function arena_register_registration_cpt()
{
    register_post_type(
        'pendaftaran',
        array(
            'labels' => array(
                'name' => __('Pendaftaran', 'arena-wisata'),
                'singular_name' => __('Pendaftaran', 'arena-wisata'),
                'all_items' => __('Semua Pendaftaran', 'arena-wisata'),
                'edit_item' => __('Detail Pendaftaran', 'arena-wisata'),
                'search_items' => __('Cari Pendaftaran', 'arena-wisata'),
            ),
            'public' => false, // Never exposed on the front end.
            'show_ui' => true,
            'menu_icon' => 'dashicons-clipboard',
            'menu_position' => 6,
            'supports' => array('title'),
            'capabilities' => array('create_posts' => 'do_not_allow'), // Entries only come from the form.
            'map_meta_cap' => true,
        )
    );
}
add_action('init', 'arena_register_registration_cpt');

/* ---------- Validation ---------- */

/**
 * @param array $in Raw $_POST.
 * @return array array( $clean, $errors ) where $errors is field id => message.
 */
function arena_validate_registration(array $in)
{
    $clean = array();
    $errors = array();

    $get = static function ($key) use ($in) {
        return (isset($in[$key]) && is_string($in[$key])) ? wp_unslash($in[$key]) : '';
    };

    $labels = arena_registration_fields();

    // Required text fields with max length.
    $text = array(
        'judul_pelatihan' => 200,
        'nama_perusahaan' => 150,
        'pic_nama' => 100,
        'pic_jabatan' => 100,
    );
    foreach ($text as $key => $max) {
        $v = sanitize_text_field($get($key));
        if ('' === $v) {
            $errors[$key] = $labels[$key] . ' wajib diisi.';
        } elseif (mb_strlen($v) > $max) {
            $errors[$key] = $labels[$key] . ' maksimal ' . $max . ' karakter.';
        } else {
            $clean[$key] = $v;
        }
    }

    // Participants: whole number 1..1000.
    $n = trim($get('jumlah_peserta'));
    if ('' === $n) {
        $errors['jumlah_peserta'] = 'Jumlah Peserta wajib diisi.';
    } elseif (!preg_match('/^\d{1,4}$/', $n) || (int) $n < 1 || (int) $n > 1000) {
        $errors['jumlah_peserta'] = 'Jumlah Peserta harus bilangan bulat antara 1 dan 1000.';
    } else {
        $clean['jumlah_peserta'] = absint($n);
    }

    // Email.
    $email = sanitize_email($get('pic_email'));
    if ('' === trim($get('pic_email'))) {
        $errors['pic_email'] = 'Email wajib diisi.';
    } elseif (!is_email($email) || strlen($email) > 120) {
        $errors['pic_email'] = 'Format email tidak valid.';
    } else {
        $clean['pic_email'] = $email;
    }

    // WhatsApp (Indonesian mobile): 08.., 628.. or +628..
    $wa = preg_replace('/[\s-]/', '', sanitize_text_field($get('pic_wa')));
    if ('' === $wa) {
        $errors['pic_wa'] = 'No. WhatsApp wajib diisi.';
    } elseif (!preg_match('/^(\+62|62|0)8\d{7,12}$/', $wa)) {
        $errors['pic_wa'] = 'Nomor WhatsApp tidak valid. Contoh: 081234567890';
    } else {
        $clean['pic_wa'] = $wa;
    }

    // Optional: preferred date (one day of slack for timezone differences).
    $date = $get('tanggal_preferensi');
    if ('' !== $date) {
        if (!arena_valid_date($date) || $date < gmdate('Y-m-d', time() - DAY_IN_SECONDS)) {
            $errors['tanggal_preferensi'] = 'Tanggal tidak valid atau sudah lewat.';
        } else {
            $clean['tanggal_preferensi'] = $date;
        }
    }

    // Optional: method must be an existing term slug.
    $metode = sanitize_title($get('metode_preferensi'));
    if ('' !== $metode) {
        if (!term_exists($metode, 'metode')) {
            $errors['metode_preferensi'] = 'Metode tidak valid.';
        } else {
            $clean['metode_preferensi'] = $metode;
        }
    }

    // Optional: notes.
    $note = sanitize_textarea_field($get('catatan'));
    if (mb_strlen($note) > 1000) {
        $errors['catatan'] = 'Catatan maksimal 1000 karakter.';
    } elseif ('' !== $note) {
        $clean['catatan'] = $note;
    }

    return array($clean, $errors);
}

/* ---------- Handler ---------- */

function arena_handle_registration()
{
    $is_ajax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 'fetch' === $_SERVER['HTTP_X_REQUESTED_WITH'];

    // JSON for fetch, redirect with ?reg=success|failed for plain POST (no-JS fallback).
    $respond = static function ($ok, $message, $errors = array (), $status = 200) use ($is_ajax) {
        if ($is_ajax) {
            wp_send_json(
                array(
                    'success' => $ok,
                    'message' => $message,
                    'errors' => (object) $errors,
                ),
                $status
            );
        }
        $back = wp_get_referer() ? wp_get_referer() : arena_registration_url();
        wp_safe_redirect(add_query_arg('reg', $ok ? 'success' : 'failed', remove_query_arg('reg', $back)));
        exit;
    };

    // 1. Nonce.
    $nonce = isset($_POST['arena_reg_nonce']) ? sanitize_text_field(wp_unslash($_POST['arena_reg_nonce'])) : '';
    if (!wp_verify_nonce($nonce, 'arena_registration')) {
        $respond(false, 'Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.', array(), 403);
    }

    $ok_message = 'Pendaftaran berhasil dikirim. Tim kami akan segera menghubungi Anda.';

    // 2. Honeypot: bots fill the hidden field. Pretend success, save nothing.
    if (!empty($_POST['website'])) {
        $respond(true, $ok_message);
    }

    // 3. Rate limit per IP (successful saves only).
    $ip = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : '';
    $rate_key = 'arena_reg_' . md5($ip);
    $count = (int) get_transient($rate_key);
    if ($count >= 10) {
        $respond(false, 'Terlalu banyak pengiriman. Silakan coba lagi beberapa menit lagi.', array(), 429);
    }

    // 4. Sanitize + validate again on the server (client checks are only UX).
    list($clean, $errors) = arena_validate_registration($_POST); // phpcs:ignore WordPress.Security.NonceVerification
    if ($errors) {
        $respond(false, 'Periksa kembali data yang ditandai.', $errors, 422);
    }

    // 5. Save.
    $post_id = wp_insert_post(
        array(
            'post_type' => 'pendaftaran',
            'post_status' => 'publish',
            'post_title' => $clean['nama_perusahaan'] . ' — ' . $clean['judul_pelatihan'],
        ),
        true
    );
    if (is_wp_error($post_id) || !$post_id) {
        $respond(false, 'Gagal menyimpan pendaftaran. Silakan coba lagi.', array(), 500);
    }

    foreach ($clean as $key => $value) {
        update_post_meta($post_id, '_reg_' . $key, $value);
    }

    set_transient($rate_key, $count + 1, 10 * MINUTE_IN_SECONDS);

    $respond(true, $ok_message);
}
add_action('admin_post_nopriv_arena_registration', 'arena_handle_registration');
add_action('admin_post_arena_registration', 'arena_handle_registration');

/* ---------- Admin UI ---------- */

function arena_wa_digits($number)
{
    $d = preg_replace('/\D/', '', $number);
    return 0 === strpos($d, '0') ? '62' . substr($d, 1) : $d;
}

function arena_registration_meta_box($post)
{
    echo '<table class="widefat striped"><tbody>';
    foreach (arena_registration_fields() as $key => $label) {
        $val = get_post_meta($post->ID, '_reg_' . $key, true);
        $out = '';

        if ('' !== $val) {
            if ('tanggal_preferensi' === $key) {
                $out = esc_html(arena_date_id($val));
            } elseif ('metode_preferensi' === $key) {
                $term = get_term_by('slug', $val, 'metode');
                $out = esc_html($term ? $term->name : $val);
            } elseif ('pic_email' === $key) {
                $out = '<a href="mailto:' . esc_attr($val) . '">' . esc_html($val) . '</a>';
            } elseif ('pic_wa' === $key) {
                $out = '<a href="' . esc_url('https://wa.me/' . arena_wa_digits($val)) . '" target="_blank" rel="noopener">' . esc_html($val) . '</a>';
            } else {
                $out = nl2br(esc_html($val));
            }
        }

        echo '<tr><th style="width:200px">' . esc_html($label) . '</th><td>' . ('' !== $out ? $out : '&mdash;') . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput
    }
    echo '</tbody></table>';
}

function arena_registration_add_meta_box()
{
    add_meta_box('arena_registration_detail', __('Data Pendaftaran', 'arena-wisata'), 'arena_registration_meta_box', 'pendaftaran', 'normal', 'high');
}
add_action('add_meta_boxes', 'arena_registration_add_meta_box');

function arena_registration_columns($cols)
{
    return array(
        'cb' => $cols['cb'],
        'title' => __('Perusahaan — Pelatihan', 'arena-wisata'),
        'reg_peserta' => __('Peserta', 'arena-wisata'),
        'reg_pic' => __('PIC', 'arena-wisata'),
        'reg_kontak' => __('Kontak', 'arena-wisata'),
        'date' => __('Dikirim', 'arena-wisata'),
    );
}
add_filter('manage_pendaftaran_posts_columns', 'arena_registration_columns');

function arena_registration_column_content($col, $post_id)
{
    $m = static function ($k) use ($post_id) {
        return get_post_meta($post_id, '_reg_' . $k, true);
    };

    switch ($col) {
        case 'reg_peserta':
            echo esc_html($m('jumlah_peserta'));
            break;
        case 'reg_pic':
            echo esc_html($m('pic_nama')) . '<br><small>' . esc_html($m('pic_jabatan')) . '</small>';
            break;
        case 'reg_kontak':
            echo esc_html($m('pic_email')) . '<br><small>' . esc_html($m('pic_wa')) . '</small>';
            break;
    }
}
add_action('manage_pendaftaran_posts_custom_column', 'arena_registration_column_content', 10, 2);