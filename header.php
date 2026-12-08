<?php
/**
 * Site header. Overlay (transparent over hero) on the front page only.
 */
if (!defined('ABSPATH')) {
    exit;
}

$arena_overlay = is_front_page();
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>document.documentElement.classList.add('js');</script>
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <a class="skip-link screen-reader-text" href="#main"><?php esc_html_e('Lewati ke konten', 'arena-wisata'); ?></a>

    <header id="site-header" class="site-header<?php echo $arena_overlay ? ' site-header--overlay' : ''; ?>">
        <div class="container site-header__inner">

            <div class="site-logo">
                <?php if (has_custom_logo()): ?>
                    <?php the_custom_logo(); ?>
                <?php else: ?>
                    <a class="site-logo__text" href="<?php echo esc_url(home_url('/')); ?>">
                        <?php bloginfo('name'); ?>
                    </a>
                <?php endif; ?>
            </div>

            <?php
            wp_nav_menu(
                array(
                    'theme_location' => 'primary',
                    'container' => 'nav',
                    'container_id' => 'site-nav',
                    'container_class' => 'site-nav',
                    'container_aria_label' => __('Navigasi utama', 'arena-wisata'),
                    'menu_class' => 'site-nav__list',
                    'fallback_cb' => false,
                )
            );
            ?>

            <div class="site-header__actions">
                <a class="icon-btn" href="<?php echo esc_url(home_url('/#cari')); ?>"
                    aria-label="<?php esc_attr_e('Cari pelatihan', 'arena-wisata'); ?>">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m20 20-3.5-3.5" />
                    </svg>
                </a>
                <a class="btn btn--primary btn--pill"
                    href="#kontak"><?php esc_html_e('Hubungi Kami', 'arena-wisata'); ?></a>
                <button class="site-header__toggle" type="button" aria-controls="site-nav" aria-expanded="false"
                    aria-label="<?php esc_attr_e('Buka menu', 'arena-wisata'); ?>">
                    <span></span><span></span><span></span>
                </button>
            </div>

        </div>
    </header>

    <main id="main" class="site-main"></main>