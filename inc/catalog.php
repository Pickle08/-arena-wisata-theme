<?php
/**
 * Catalog logic: filter parsing, two independent queries, pagination links.
 *
 * GET params (all prefixed so WordPress core never treats them as query vars):
 *   f_q, f_kategori, f_metode, f_lokasi, f_jenis, f_urut
 *   paged_sert, paged_non   independent page numbers per section
 */

if (!defined('ABSPATH')) {
    exit;
}

define('ARENA_PER_PAGE', 12);

/**
 * Read one GET param as a sanitized string ('' if missing or an array).
 * Filters are read-only, so no nonce is needed; everything is sanitized/whitelisted.
 */
function arena_get_param($key)
{
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    if (!isset($_GET[$key]) || !is_string($_GET[$key])) {
        return '';
    }
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    return sanitize_text_field(wp_unslash($_GET[$key]));
}

function arena_get_page($key)
{
    return max(1, absint(arena_get_param($key)));
}

/**
 * Validated filters. Unknown term slugs or values are dropped silently.
 */
function arena_get_filters()
{
    static $filters = null;
    if (null !== $filters) {
        return $filters;
    }

    $filters = array(
        'q' => arena_get_param('f_q'),
        'kategori' => '',
        'metode' => '',
        'lokasi' => '',
        'jenis' => '',
        'urut' => 'terbaru',
    );

    foreach (array('kategori', 'metode', 'lokasi') as $tax) {
        $slug = sanitize_title(arena_get_param('f_' . $tax));
        if ($slug && term_exists($slug, $tax)) {
            $filters[$tax] = $slug;
        }
    }

    $jenis = sanitize_title(arena_get_param('f_jenis'));
    if (in_array($jenis, array('sertifikasi', 'non-sertifikasi'), true)) {
        $filters['jenis'] = $jenis;
    }

    $urut = arena_get_param('f_urut');
    if (in_array($urut, array('terbaru', 'judul', 'jadwal'), true)) {
        $filters['urut'] = $urut;
    }

    return $filters;
}

function arena_is_filtered()
{
    $f = arena_get_filters();
    return '' !== $f['q'] || $f['kategori'] || $f['metode'] || $f['lokasi'] || $f['jenis'] || 'terbaru' !== $f['urut'];
}

/**
 * One section's query: same filters, fixed jenis_pelatihan, own page number.
 */
function arena_catalog_query($jenis_slug, $page_param)
{
    $f = arena_get_filters();

    $tax_query = array(
        'relation' => 'AND',
        array(
            'taxonomy' => 'jenis_pelatihan',
            'field' => 'slug',
            'terms' => $jenis_slug,
        ),
    );

    foreach (array('kategori', 'metode', 'lokasi') as $tax) {
        if ($f[$tax]) {
            $tax_query[] = array(
                'taxonomy' => $tax,
                'field' => 'slug',
                'terms' => $f[$tax],
            );
        }
    }

    $args = array(
        'post_type' => 'pelatihan',
        'post_status' => 'publish',
        'posts_per_page' => ARENA_PER_PAGE,
        'paged' => arena_get_page($page_param),
        'tax_query' => $tax_query, // phpcs:ignore WordPress.DB.SlowDBQuery
        'ignore_sticky_posts' => true,
    );

    if ('' !== $f['q']) {
        $args['s'] = $f['q'];
    }

    switch ($f['urut']) {
        case 'judul':
            $args['orderby'] = 'title';
            $args['order'] = 'ASC';
            break;
        case 'jadwal':
            $args['meta_key'] = '_arena_tanggal_mulai'; // phpcs:ignore WordPress.DB.SlowDBQuery
            $args['orderby'] = 'meta_value';
            $args['order'] = 'ASC';
            break;
        default:
            $args['orderby'] = 'date';
            $args['order'] = 'DESC';
    }

    return new WP_Query($args);
}

/**
 * Catalog URL that keeps current filters and BOTH page params.
 * $extra overrides/adds params; a page of 1 or an empty value is dropped.
 */
function arena_catalog_url(array $extra = array())
{
    $f = arena_get_filters();
    $args = array(
        'f_q' => $f['q'],
        'f_kategori' => $f['kategori'],
        'f_metode' => $f['metode'],
        'f_lokasi' => $f['lokasi'],
        'f_jenis' => $f['jenis'],
        'f_urut' => 'terbaru' === $f['urut'] ? '' : $f['urut'],
        'paged_sert' => arena_get_page('paged_sert'),
        'paged_non' => arena_get_page('paged_non'),
    );

    $args = array_merge($args, $extra);
    $args = array_filter(
        $args,
        static function ($v) {
            return '' !== $v && null !== $v && 1 !== $v;
        }
    );

    return add_query_arg(rawurlencode_deep($args), home_url('/'));
}

function arena_term_options($taxonomy)
{
    $terms = get_terms(
        array(
            'taxonomy' => $taxonomy,
            'hide_empty' => true,
        )
    );
    if (is_wp_error($terms)) {
        return array();
    }
    return wp_list_pluck($terms, 'name', 'slug');
}

/**
 * Data for the five filter dropdowns, in design order.
 */
function arena_filter_selects()
{
    $f = arena_get_filters();

    return array(
        array(
            'name' => 'f_kategori',
            'label' => 'Kategori',
            'selected' => $f['kategori'],
            'options' => arena_term_options('kategori'),
        ),
        array(
            'name' => 'f_metode',
            'label' => 'Metode',
            'selected' => $f['metode'],
            'options' => arena_term_options('metode'),
        ),
        array(
            'name' => 'f_jenis',
            'label' => 'Semua Jenis',
            'selected' => $f['jenis'],
            'options' => array(
                'sertifikasi' => 'Sertifikasi',
                'non-sertifikasi' => 'Non Sertifikasi',
            ),
        ),
        array(
            'name' => 'f_lokasi',
            'label' => 'Lokasi',
            'selected' => $f['lokasi'],
            'options' => arena_term_options('lokasi'),
        ),
        array(
            'name' => 'f_urut',
            'label' => 'Urutan',
            'selected' => 'terbaru' === $f['urut'] ? '' : $f['urut'],
            'options' => array(
                'terbaru' => 'Terbaru',
                'judul' => 'Judul A–Z',
                'jadwal' => 'Jadwal Terdekat',
            ),
        ),
    );
}

/**
 * Pagination for one section. Links keep filters and the other section's page.
 */
function arena_render_pagination(WP_Query $query, $page_param, $anchor)
{
    $total = (int) $query->max_num_pages;
    if ($total < 2) {
        return;
    }

    $current = min(arena_get_page($page_param), $total);
    $link = static function ($page) use ($page_param, $anchor) {
        return esc_url(arena_catalog_url(array($page_param => $page)) . '#' . $anchor);
    };

    echo '<nav class="pagination" aria-label="' . esc_attr('Halaman ' . $anchor) . '"><ul>';

    if ($current > 1) {
        echo '<li><a class="pagination__item pagination__item--nav" href="' . $link($current - 1) . '" aria-label="Sebelumnya">&#8249;</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
    }

    for ($i = 1; $i <= $total; $i++) {
        if ($i === $current) {
            echo '<li><span class="pagination__item is-active" aria-current="page">' . (int) $i . '</span></li>';
        } else {
            echo '<li><a class="pagination__item" href="' . $link($i) . '">' . (int) $i . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
        }
    }

    if ($current < $total) {
        echo '<li><a class="pagination__item pagination__item--nav" href="' . $link($current + 1) . '" aria-label="Berikutnya">&#8250;</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
    }

    echo '</ul></nav>';
}