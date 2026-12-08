<?php
/**
 * Small shared helpers.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Format a Y-m-d date as "12 September 2026" (Indonesian month names),
 * independent of the site locale.
 */
function arena_date_id($ymd)
{
    static $months = array(
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember',
    );

    $ts = strtotime($ymd);
    if (!$ts) {
        return '';
    }

    return gmdate('j', $ts) . ' ' . $months[(int) gmdate('n', $ts)] . ' ' . gmdate('Y', $ts);
}

/**
 * Name of the first term of a taxonomy for a post ('' if none).
 */
function arena_first_term($post_id, $taxonomy)
{
    $terms = get_the_terms($post_id, $taxonomy);
    if (empty($terms) || is_wp_error($terms)) {
        return '';
    }
    return $terms[0]->name;
}

/**
 * "2 - 4 September 2026" when in the same month, otherwise full range.
 */
function arena_date_range($start, $end)
{
    if (!$start) {
        return '';
    }
    if (!$end || $end === $start) {
        return arena_date_id($start);
    }

    $s = strtotime($start);
    $e = strtotime($end);
    if ($s && $e && gmdate('Y-m', $s) === gmdate('Y-m', $e)) {
        return gmdate('j', $s) . ' - ' . arena_date_id($end);
    }

    return arena_date_id($start) . ' - ' . arena_date_id($end);
}

/**
 * Textarea -> trimmed non-empty lines.
 */
function arena_lines($text)
{
    $lines = preg_split('/\r\n|\r|\n/', (string) $text);
    $lines = array_map('trim', $lines);
    return array_values(array_filter($lines, 'strlen'));
}

/**
 * Curriculum text -> array of array( 'title' => ..., 'items' => array(...) ).
 * A line starting with "#" opens a new group.
 */
function arena_parse_modul($text)
{
    $groups = array();
    $cur = null;

    foreach (arena_lines($text) as $line) {
        if (0 === strpos($line, '#')) {
            $groups[] = array(
                'title' => trim(ltrim($line, '#')),
                'items' => array(),
            );
            $cur = count($groups) - 1;
            continue;
        }
        if (null === $cur) {
            $groups[] = array(
                'title' => 'Modul',
                'items' => array(),
            );
            $cur = 0;
        }
        $groups[$cur]['items'][] = $line;
    }

    return $groups;
}

/**
 * "Tanggal | Tempat | Kota" lines -> array of 3-item arrays.
 */
function arena_parse_jadwal($text)
{
    $rows = array();
    foreach (arena_lines($text) as $line) {
        $cols = array_map('trim', explode('|', $line));
        $rows[] = array_pad(array_slice($cols, 0, 3), 3, '');
    }
    return $rows;
}

/**
 * URL of the registration page (created by the seeder, slug "pendaftaran").
 */
function arena_registration_url()
{
    $page = get_page_by_path('pendaftaran');
    return $page ? get_permalink($page) : home_url('/pendaftaran/');
}

/**
 * Inline SVG icons (static, trusted markup).
 */
function arena_icon($name)
{
    $paths = array(
        'check' => '<circle cx="12" cy="12" r="9"/><path d="m8.5 12.5 2.5 2.5 4.5-5"/>',
        'chevron' => '<path d="m6 9 6 6 6-6"/>',
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
        'book' => '<path d="M4 5a2 2 0 0 1 2-2h13v16H6a2 2 0 0 0-2 2z"/><path d="M4 21V5"/>',
        'pin' => '<path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
    );

    if (!isset($paths[$name])) {
        return '';
    }

    return '<svg class="icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[$name] . '</svg>';
}

/**
 * Echo a check list.
 */
function arena_check_list(array $items, $class = '')
{
    echo '<ul class="check-list ' . esc_attr($class) . '">';
    foreach ($items as $item) {
        echo '<li>' . arena_icon('check') . '<span>' . esc_html($item) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
    }
    echo '</ul>';
}

/**
 * IDs of up to $count related trainings: same kategori first, then any other.
 */
function arena_related_ids($post_id, $count = 3)
{
    $base = array(
        'post_type' => 'pelatihan',
        'post_status' => 'publish',
        'fields' => 'ids',
        'no_found_rows' => true,
        'posts_per_page' => $count,
        'post__not_in' => array($post_id),
    );

    $ids = array();
    $terms = wp_get_post_terms($post_id, 'kategori', array('fields' => 'ids'));

    if (!empty($terms) && !is_wp_error($terms)) {
        $ids = get_posts(
            $base + array(
                'tax_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery
                    array(
                        'taxonomy' => 'kategori',
                        'field' => 'term_id',
                        'terms' => $terms,
                    ),
                ),
            )
        );
    }

    if (count($ids) < $count) {
        $base['post__not_in'] = array_merge(array($post_id), $ids);
        $base['posts_per_page'] = $count - count($ids);
        $ids = array_merge($ids, get_posts($base));
    }

    return $ids;
}

/**
 * Render one form field (label + control + error slot).
 * Types: text, email, tel, number, date, select, textarea.
 * The id doubles as the field name; data-label feeds the JS summary and errors.
 */
function arena_form_field(array $a)
{
    $a = wp_parse_args(
        $a,
        array(
            'id' => '',
            'label' => '',
            'type' => 'text',
            'value' => '',
            'placeholder' => '',
            'required' => false,
            'options' => array(),
            'attrs' => array(),
            'wide' => false,
        )
    );

    $id = $a['id'];
    $attrs = array(
        'id' => $id,
        'name' => $id,
        'data-label' => $a['label'],
        'aria-describedby' => $id . '-error',
    );
    if ($a['placeholder'] && 'select' !== $a['type']) {
        $attrs['placeholder'] = $a['placeholder'];
    }
    $attrs = array_merge($attrs, $a['attrs']);

    $attr_html = '';
    foreach ($attrs as $k => $v) {
        $attr_html .= ' ' . esc_attr($k) . '="' . esc_attr($v) . '"';
    }
    if ($a['required']) {
        $attr_html .= ' required';
    }

    echo '<div class="field' . ($a['wide'] ? ' field--wide' : '') . '">';
    echo '<label for="' . esc_attr($id) . '">' . esc_html($a['label']);
    if ($a['required']) {
        echo ' <span class="req" aria-hidden="true">*</span>';
    }
    echo '</label>';

    if ('select' === $a['type']) {
        echo '<select' . $attr_html . '>'; // phpcs:ignore WordPress.Security.EscapeOutput
        echo '<option value="">' . esc_html($a['placeholder'] ? $a['placeholder'] : 'Pilih') . '</option>';
        foreach ($a['options'] as $slug => $name) {
            echo '<option value="' . esc_attr($slug) . '"' . selected($a['value'], $slug, false) . '>' . esc_html($name) . '</option>'; // phpcs:ignore WordPress.Security.EscapeOutput
        }
        echo '</select>';
    } elseif ('textarea' === $a['type']) {
        echo '<textarea rows="4"' . $attr_html . '>' . esc_textarea($a['value']) . '</textarea>'; // phpcs:ignore WordPress.Security.EscapeOutput
    } else {
        echo '<input type="' . esc_attr($a['type']) . '" value="' . esc_attr($a['value']) . '"' . $attr_html . '>'; // phpcs:ignore WordPress.Security.EscapeOutput
    }

    echo '<p class="field__error" id="' . esc_attr($id) . '-error" hidden></p>';
    echo '</div>';
}

/**
 * Training title => image number (assets/images/pelatihan/<n>.webp).
 * Used when a training has no Featured Image.
 */
function arena_training_images()
{
    return array(
        'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI' => 7,
        'Pelatihan Ahli K3 Umum' => 15,
        'Ahli K3 Konstruksi' => 2,
        'Ahli K3 Listrik' => 14,
        'Ahli K3 Pesawat Angkat dan Angkut' => 10,
        'Ahli K3 Lingkungan Kerja' => 13,
        'Teknisi Rigging Dasar' => 33,
        'Operator Forklift Bersertifikat' => 23,
        'Petugas Pertolongan Pertama pada Kecelakaan (P3K)' => 24,
        'Petugas Penanggulangan Kebakaran Kelas C' => 16,
        'Ahli Muda K3 Konstruksi' => 12,
        'Ahli K3 Kimia' => 11,
        'Pengawas Operasional Pertama (POP)' => 6,
        'Pengawas Operasional Madya (POM)' => 26,
        'Auditor Internal SMK3' => 3,
        'Manajemen Risiko Proyek Konstruksi' => 20,
        'Leadership untuk Supervisor Lapangan' => 32,
        'Dasar-Dasar Pengadaan Barang dan Jasa' => 25,
        'Komunikasi Efektif di Tempat Kerja' => 17,
        'Excel untuk Administrasi Proyek' => 1,
        'Manajemen Waktu dan Prioritas' => 21,
        'Pengelolaan Limbah B3 Dasar' => 19,
        'Dasar Membaca Gambar Teknik' => 5,
        'Budaya Keselamatan Kerja (Safety Culture)' => 30,
        'Investigasi Insiden dan Root Cause Analysis' => 29,
        'Manajemen Kontrak Proyek' => 18,
        'Presentasi Teknis yang Efektif' => 27,
        'Dasar-Dasar Manajemen Proyek' => 4,
        'Pengantar ISO 45001' => 9,
        'Pengantar ISO 14001' => 8,
    );
}

/**
 * Image URL for a training without Featured Image: by title, then by jenis
 * (31 = generic Sertifikasi badge, 28 = generic Non Sertifikasi badge),
 * then the neutral placeholder. 22 (MKP) is currently unused.
 */
function arena_thumb_url($post_id)
{
    $map = arena_training_images();
    $title = get_post_field('post_title', $post_id); // Raw title, no display filters.

    if (isset($map[$title])) {
        $num = $map[$title];
    } else {
        $num = has_term('sertifikasi', 'jenis_pelatihan', $post_id) ? 31 : 28;
    }

    $rel = '/assets/images/pelatihan/' . (int) $num . '.webp';
    if (file_exists(ARENA_THEME_DIR . $rel)) {
        return ARENA_THEME_URI . $rel;
    }

    return ARENA_THEME_URI . '/assets/images/placeholder.svg';
}