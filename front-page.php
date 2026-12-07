<?php
/**
 * Catalog (Design 1.1): hero, search + filters, Sertifikasi / Non Sertifikasi.
 */
if (!defined('ABSPATH')) {
    exit;
}

get_header();

$filters = arena_get_filters();
$selects = arena_filter_selects();
$is_filtered = arena_is_filtered();

$hero_file = ARENA_THEME_DIR . '/assets/images/hero.jpg';
$hero_style = file_exists($hero_file)
    ? 'background-image:url(' . esc_url(ARENA_THEME_URI . '/assets/images/hero.jpg') . ');'
    : '';

$sections = array(
    array(
        'slug' => 'sertifikasi',
        'title' => 'Sertifikasi',
        'param' => 'paged_sert',
        'class' => '',
    ),
    array(
        'slug' => 'non-sertifikasi',
        'title' => 'Non Sertifikasi',
        'param' => 'paged_non',
        'class' => ' catalog-section--alt',
    ),
);
?>

<section class="hero" style="<?php echo esc_attr($hero_style); ?>">
    <div class="container hero__inner">
        <p class="hero__eyebrow"><?php esc_html_e('Program Pelatihan', 'arena-wisata'); ?></p>
        <h1 class="hero__title">
            <?php esc_html_e('Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional', 'arena-wisata'); ?>
        </h1>
    </div>
</section>

<div id="katalog" class="catalog">

    <section id="cari" class="container catalog-search">
        <form class="catalog-search__form" method="get" action="<?php echo esc_url(home_url('/')); ?>#katalog"
            role="search">
            <div class="catalog-search__row">
                <label class="screen-reader-text"
                    for="f_q"><?php esc_html_e('Cari pelatihan', 'arena-wisata'); ?></label>
                <div class="catalog-search__field">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m20 20-3.5-3.5" />
                    </svg>
                    <input type="search" id="f_q" name="f_q" value="<?php echo esc_attr($filters['q']); ?>"
                        placeholder="<?php esc_attr_e('Cari pelatihan atau kompetensi...', 'arena-wisata'); ?>">
                </div>
                <button class="btn btn--primary btn--pill"
                    type="submit"><?php esc_html_e('Cari Pelatihan', 'arena-wisata'); ?></button>
            </div>

            <div class="catalog-search__filters">
                <?php foreach ($selects as $select): ?>
                    <div class="filter-select">
                        <label class="screen-reader-text"
                            for="<?php echo esc_attr($select['name']); ?>"><?php echo esc_html($select['label']); ?></label>
                        <select id="<?php echo esc_attr($select['name']); ?>"
                            name="<?php echo esc_attr($select['name']); ?>" data-autosubmit>
                            <option value=""><?php echo esc_html($select['label']); ?></option>
                            <?php foreach ($select['options'] as $slug => $name): ?>
                                <option value="<?php echo esc_attr($slug); ?>" <?php selected($select['selected'], $slug); ?>><?php echo esc_html($name); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endforeach; ?>

                <?php if ($is_filtered): ?>
                    <a class="catalog-search__reset"
                        href="<?php echo esc_url(home_url('/') . '#katalog'); ?>"><?php esc_html_e('Reset', 'arena-wisata'); ?></a>
                <?php endif; ?>
            </div>
        </form>
    </section>

    <?php foreach ($sections as $section): ?>
        <?php
        // The "jenis" filter hides the other section entirely.
        if ($filters['jenis'] && $filters['jenis'] !== $section['slug']) {
            continue;
        }
        $query = arena_catalog_query($section['slug'], $section['param']);
        ?>
        <section id="<?php echo esc_attr($section['slug']); ?>"
            class="catalog-section<?php echo esc_attr($section['class']); ?>">
            <div class="container">
                <h2 class="catalog-section__title"><?php echo esc_html($section['title']); ?></h2>

                <?php if ($query->have_posts()): ?>
                    <div class="card-grid">
                        <?php
                        while ($query->have_posts()):
                            $query->the_post();
                            get_template_part('template-parts/card-pelatihan');
                        endwhile;
                        ?>
                    </div>
                    <?php arena_render_pagination($query, $section['param'], $section['slug']); ?>
                <?php else: ?>
                    <p class="catalog-section__empty">
                        <?php esc_html_e('Tidak ada pelatihan yang cocok dengan pencarian Anda.', 'arena-wisata'); ?></p>
                <?php endif; ?>
            </div>
        </section>
        <?php wp_reset_postdata(); ?>
    <?php endforeach; ?>

</div>

<?php
get_footer();