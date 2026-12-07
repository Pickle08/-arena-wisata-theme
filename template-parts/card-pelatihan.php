<?php
/**
 * Reusable training card. Use inside a loop:
 * get_template_part( 'template-parts/card-pelatihan' );
 */
if (!defined('ABSPATH')) {
    exit;
}

$arena_id = get_the_ID();
$arena_metode = arena_first_term($arena_id, 'metode');
$arena_kat = arena_first_term($arena_id, 'kategori');
$arena_lokasi = arena_first_term($arena_id, 'lokasi');
$arena_tanggal = arena_date_id(get_post_meta($arena_id, '_arena_tanggal_mulai', true));
?>
<article class="card-pelatihan reveal">
    <a class="card-pelatihan__link" href="<?php the_permalink(); ?>">
        <div class="card-pelatihan__thumb">
            <?php if (has_post_thumbnail()): ?>
                <?php the_post_thumbnail('arena-card', array('alt' => '', 'loading' => 'lazy')); ?>
            <?php else: ?>
                <img src="<?php echo esc_url(ARENA_THEME_URI . '/assets/images/placeholder.svg'); ?>" alt="" width="320"
                    height="320" loading="lazy">
            <?php endif; ?>
            <?php if ($arena_metode): ?>
                <span
                    class="card-pelatihan__badge"><?php echo esc_html(preg_replace('/\s*\(.*\)$/', '', $arena_metode)); ?></span>
            <?php endif; ?>
        </div>

        <div class="card-pelatihan__body">
            <h3 class="card-pelatihan__title"><?php the_title(); ?></h3>
            <p class="card-pelatihan__meta">
                <?php echo esc_html($arena_kat); ?>
                <?php if ($arena_kat && $arena_lokasi): ?><span class="card-pelatihan__sep"
                        aria-hidden="true">|</span><?php endif; ?>
                <?php echo esc_html($arena_lokasi); ?>
            </p>
            <?php if ($arena_tanggal): ?>
                <p class="card-pelatihan__date">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="16" rx="2" />
                        <path d="M3 10h18M8 3v4M16 3v4" />
                    </svg>
                    <?php echo esc_html($arena_tanggal); ?>
                </p>
            <?php endif; ?>
        </div>
    </a>
</article>