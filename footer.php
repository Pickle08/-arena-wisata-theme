<?php
/**
 * Site footer.
 */
if (!defined('ABSPATH')) {
    exit;
}

$arena_company = 'PT FRESH GALANG MANDIRI';
$arena_address = 'No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162';
$arena_phone = '(0274) 422-1986';
$arena_email = 'fresh_consultant@yahoo.com';
$arena_social = array(
    'LinkedIn' => array('linkedin.webp', '#'),
    'Instagram' => array('instagram.webp', '#'),
    'Facebook' => array('facebook.webp', '#'),
    'YouTube' => array('youtube.webp', '#'),
    'TikTok' => array('tiktok.webp', '#'),
);
?>
</main>

<footer id="kontak" class="site-footer">
    <div class="container">

        <div class="site-footer__top">
            <div class="site-footer__brand">
                <div class="site-logo site-logo--footer">
                    <?php if (has_custom_logo()): ?>
                        <?php the_custom_logo(); ?>
                    <?php else: ?>
                        <span class="site-logo__text"><?php bloginfo('name'); ?></span>
                    <?php endif; ?>
                </div>

                <p class="site-footer__company"><?php echo esc_html($arena_company); ?></p>
                <p class="site-footer__address"><?php echo esc_html($arena_address); ?></p>

                <div class="site-footer__badges">
                    <div>
                        <p class="site-footer__label"><?php esc_html_e('Terdaftar di', 'arena-wisata'); ?></p>
                        <span class="badge-logo badge-logo--pill">
                            <img src="<?php echo esc_url(ARENA_THEME_URI . '/assets/images/alpk3.webp'); ?>"
                                alt="ALPK3 Indonesia" loading="lazy">
                        </span>
                    </div>
                    <div>
                        <p class="site-footer__label"><?php esc_html_e('Tersertifikasi', 'arena-wisata'); ?></p>
                        <span class="badge-logo badge-logo--circle">
                            <img src="<?php echo esc_url(ARENA_THEME_URI . '/assets/images/iso9001.webp'); ?>"
                                alt="ISO 9001:2015" loading="lazy">
                        </span>
                        <span class="badge-logo badge-logo--circle">
                            <img src="<?php echo esc_url(ARENA_THEME_URI . '/assets/images/iso45001.webp'); ?>"
                                alt="ISO 45001:2018" loading="lazy">
                        </span>
                    </div>
                </div>
            </div>

            <div class="site-footer__nav">
                <h2 class="site-footer__title"><?php esc_html_e('Navigasi', 'arena-wisata'); ?></h2>
                <?php
                wp_nav_menu(
                    array(
                        'theme_location' => 'footer',
                        'container' => false,
                        'menu_class' => 'footer-menu',
                        'fallback_cb' => false,
                    )
                );
                ?>
            </div>

            <div class="site-footer__help">
                <h2 class="site-footer__title"><?php esc_html_e('Butuh bantuan?', 'arena-wisata'); ?></h2>
                <ul class="contact-list">
                    <li>
                        <span class="contact-list__icon" aria-hidden="true">&#9742;</span>
                        <span>
                            <strong><?php esc_html_e('Kontak', 'arena-wisata'); ?></strong><br>
                            <a
                                href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $arena_phone)); ?>"><?php echo esc_html($arena_phone); ?></a>
                        </span>
                    </li>
                    <li>
                        <span class="contact-list__icon" aria-hidden="true">&#9993;</span>
                        <span>
                            <strong>Email</strong><br>
                            <a
                                href="mailto:<?php echo esc_attr($arena_email); ?>"><?php echo esc_html($arena_email); ?></a>
                        </span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="site-footer__bottom">
            <p>Copyright <?php echo esc_html(gmdate('Y')); ?>. <?php echo esc_html($arena_company); ?></p>
            <ul class="social-list">
                <?php foreach ($arena_social as $label => $item): ?>
                    <li>
                        <a href="<?php echo esc_url($item[1]); ?>" aria-label="<?php echo esc_attr($label); ?>">
                            <img src="<?php echo esc_url(ARENA_THEME_URI . '/assets/images/social/' . $item[0]); ?>" alt=""
                                width="40" height="40" loading="lazy">
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

    </div>
</footer>

<?php wp_footer(); ?>
</body>

</html>