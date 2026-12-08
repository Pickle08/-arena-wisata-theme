<?php
/**
 * Training detail (Design 1.2).
 */
if (!defined('ABSPATH')) {
    exit;
}

get_header();

while (have_posts()):
    the_post();

    $post_id = get_the_ID();
    $mulai = get_post_meta($post_id, '_arena_tanggal_mulai', true);
    $selesai = get_post_meta($post_id, '_arena_tanggal_selesai', true);
    $badge = get_post_meta($post_id, '_arena_badge', true);
    $modul = arena_parse_modul(get_post_meta($post_id, '_arena_modul', true));
    $syarat = arena_lines(get_post_meta($post_id, '_arena_persyaratan', true));
    $fasilitas = arena_lines(get_post_meta($post_id, '_arena_fasilitas', true));
    $training = arena_lines(get_post_meta($post_id, '_arena_training', true));
    $jadwal = arena_parse_jadwal(get_post_meta($post_id, '_arena_jadwal', true));
    $metode = arena_first_term($post_id, 'metode');
    $lokasi = arena_first_term($post_id, 'lokasi');
    $tanggal = arena_date_range($mulai, $selesai);

    // id => array( label, has content ). Sections without content are skipped everywhere.
    $anchors = array(
        'overview' => array('Overview', true),
        'kurikulum' => array('Kurikulum', !empty($modul)),
        'persyaratan' => array('Persyaratan', !empty($syarat)),
        'fasilitas' => array('Fasilitas', !empty($fasilitas)),
        'training' => array('Training Method', !empty($training)),
        'jadwal' => array('Jadwal', !empty($jadwal)),
    );
    $first_anchor = 'overview';
    ?>

    <section class="detail-hero">
        <div class="container detail-hero__inner">
            <div class="detail-hero__text">
                <h1 class="detail-hero__title"><?php the_title(); ?></h1>
                <?php if ($badge): ?>
                    <p class="detail-hero__badge">
                        <?php echo arena_icon('check'); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html($badge); ?></span>
                    </p>
                <?php endif; ?>
                <a class="btn btn--primary btn--pill"
                    href="#daftar"><?php esc_html_e('Daftar Pelatihan Sekarang', 'arena-wisata'); ?></a>
            </div>
            <div class="detail-hero__media">
                <?php if (has_post_thumbnail()): ?>
                    <?php the_post_thumbnail('arena-hero', array('alt' => get_the_title())); ?>
                <?php else: ?>
                    <img src="<?php echo esc_url(arena_thumb_url($post_id)); ?>" alt="<?php echo esc_attr(get_the_title()); ?>"
                        width="320" height="320">
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="detail-info" aria-label="<?php esc_attr_e('Ringkasan pelatihan', 'arena-wisata'); ?>">
        <div class="container">
            <ul class="detail-info__list">
                <?php if ($tanggal): ?>
                    <li><?php echo arena_icon('calendar'); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html($tanggal); ?></span>
                    </li>
                <?php endif; ?>
                <?php if ($metode): ?>
                    <li><?php echo arena_icon('book'); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html($metode); ?></span>
                    </li>
                <?php endif; ?>
                <?php if ($lokasi): ?>
                    <li><?php echo arena_icon('pin'); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html($lokasi); ?></span>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </section>

    <nav class="anchor-nav" aria-label="<?php esc_attr_e('Bagian halaman', 'arena-wisata'); ?>">
        <div class="container">
            <ul>
                <?php foreach ($anchors as $id => $anchor): ?>
                    <?php if ($anchor[1]): ?>
                        <li><a href="#<?php echo esc_attr($id); ?>" <?php echo $id === $first_anchor ? ' class="is-active" aria-current="true"' : ''; ?>><?php echo esc_html($anchor[0]); ?></a></li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </div>
    </nav>

    <div class="container detail-layout">

        <div class="detail-main">

            <section id="overview" class="detail-section">
                <h2><?php esc_html_e('Tentang Pelatihan', 'arena-wisata'); ?></h2>
                <div class="prose">
                    <?php
                    if ('' !== trim(get_the_content())) {
                        the_content();
                    } else {
                        the_excerpt();
                    }
                    ?>
                </div>
            </section>

            <?php if ($modul): ?>
                <section id="kurikulum" class="detail-section">
                    <h2><?php esc_html_e('Modul yang Dipelajari', 'arena-wisata'); ?></h2>
                    <div class="accordion" data-accordion>
                        <?php foreach ($modul as $i => $group): ?>
                            <?php $uid = 'mod-' . $post_id . '-' . $i; ?>
                            <div class="accordion__item is-open">
                                <h3 class="accordion__heading">
                                    <button type="button" class="accordion__trigger" id="<?php echo esc_attr($uid); ?>-btn"
                                        aria-expanded="true" aria-controls="<?php echo esc_attr($uid); ?>">
                                        <span><?php echo esc_html($group['title']); ?></span>
                                        <span
                                            class="accordion__chevron"><?php echo arena_icon('chevron'); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
                                    </button>
                                </h3>
                                <div class="accordion__panel" id="<?php echo esc_attr($uid); ?>" role="region"
                                    aria-labelledby="<?php echo esc_attr($uid); ?>-btn">
                                    <div class="accordion__inner">
                                        <?php arena_check_list($group['items']); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

            <?php if ($syarat): ?>
                <section id="persyaratan" class="detail-section">
                    <h2><?php esc_html_e('Persyaratan Peserta', 'arena-wisata'); ?></h2>
                    <?php arena_check_list($syarat, 'check-list--panel'); ?>
                </section>
            <?php endif; ?>

            <?php if ($fasilitas): ?>
                <section id="fasilitas" class="detail-section">
                    <h2><?php esc_html_e('Fasilitas', 'arena-wisata'); ?></h2>
                    <?php arena_check_list($fasilitas, 'check-list--panel'); ?>
                </section>
            <?php endif; ?>

            <?php if ($training): ?>
                <section id="training" class="detail-section">
                    <h2><?php esc_html_e('Training Method', 'arena-wisata'); ?></h2>
                    <?php arena_check_list($training, 'check-list--panel'); ?>
                </section>
            <?php endif; ?>

            <?php if ($jadwal): ?>
                <section id="jadwal" class="detail-section">
                    <h2><?php esc_html_e('Jadwal Pelatihan Tersedia', 'arena-wisata'); ?></h2>
                    <div class="table-scroll" tabindex="0" role="region"
                        aria-label="<?php esc_attr_e('Tabel jadwal pelatihan', 'arena-wisata'); ?>">
                        <table class="schedule-table">
                            <thead>
                                <tr>
                                    <th scope="col"><?php esc_html_e('Tanggal', 'arena-wisata'); ?></th>
                                    <th scope="col"><?php esc_html_e('Tempat', 'arena-wisata'); ?></th>
                                    <th scope="col"><?php esc_html_e('Kota', 'arena-wisata'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($jadwal as $row): ?>
                                    <tr>
                                        <td><?php echo esc_html($row[0]); ?></td>
                                        <td><?php echo esc_html('' !== $row[1] ? $row[1] : '-'); ?></td>
                                        <td><?php echo esc_html('' !== $row[2] ? $row[2] : '-'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            <?php endif; ?>

        </div>

        <aside id="daftar" class="detail-aside" aria-label="<?php esc_attr_e('Form pendaftaran', 'arena-wisata'); ?>">
            <?php /* GET to the registration page: it only carries prefill values, nothing is saved here. */ ?>
            <form class="side-form" method="get" action="<?php echo esc_url(arena_registration_url()); ?>">

                <div class="side-form__field">
                    <label for="r_nama"><?php esc_html_e('Nama Lengkap', 'arena-wisata'); ?> <span class="req"
                            aria-hidden="true">*</span></label>
                    <input type="text" id="r_nama" name="r_nama" placeholder="Masukkan nama lengkap Anda"
                        autocomplete="name" required>
                </div>

                <div class="side-form__field">
                    <label for="r_perusahaan"><?php esc_html_e('Nama Perusahaan', 'arena-wisata'); ?> <span class="req"
                            aria-hidden="true">*</span></label>
                    <input type="text" id="r_perusahaan" name="r_perusahaan" placeholder="Masukkan nama perusahaan"
                        autocomplete="organization" required>
                </div>

                <div class="side-form__field">
                    <label for="r_email"><?php esc_html_e('Email', 'arena-wisata'); ?> <span class="req"
                            aria-hidden="true">*</span></label>
                    <input type="email" id="r_email" name="r_email" placeholder="Masukkan email Anda" autocomplete="email"
                        required>
                </div>

                <div class="side-form__field">
                    <label for="r_hp"><?php esc_html_e('No Hp', 'arena-wisata'); ?> <span class="req"
                            aria-hidden="true">*</span></label>
                    <input type="tel" id="r_hp" name="r_hp" placeholder="Masukkan nomor HP Anda" autocomplete="tel"
                        inputmode="tel" pattern="[0-9+\-\s]{8,20}" title="Gunakan angka, 8–20 karakter" required>
                </div>

                <div class="side-form__field">
                    <label for="r_judul"><?php esc_html_e('Judul Pelatihan', 'arena-wisata'); ?> <span class="req"
                            aria-hidden="true">*</span></label>
                    <input type="text" id="r_judul" name="r_judul" value="<?php echo esc_attr(get_the_title()); ?>" readonly
                        required>
                </div>

                <div class="side-form__field">
                    <label for="r_catatan"><?php esc_html_e('Pesan', 'arena-wisata'); ?> <span class="req"
                            aria-hidden="true">*</span></label>
                    <textarea id="r_catatan" name="r_catatan" rows="3" placeholder="Tulis pesan Anda" required></textarea>
                </div>

                <button type="submit"
                    class="btn btn--primary btn--pill btn--block"><?php esc_html_e('Daftar Pelatihan Sekarang', 'arena-wisata'); ?></button>
            </form>
        </aside>

    </div>

    <?php
    $related_ids = arena_related_ids($post_id, 3);
    if ($related_ids):
        $related = new WP_Query(
            array(
                'post_type' => 'pelatihan',
                'post__in' => $related_ids,
                'orderby' => 'post__in',
                'posts_per_page' => count($related_ids),
                'no_found_rows' => true,
            )
        );
        ?>
        <section class="related">
            <div class="container">
                <h2 class="related__title"><?php esc_html_e('Pelatihan yang Mungkin Anda Butuhkan', 'arena-wisata'); ?></h2>
                <div class="card-grid">
                    <?php
                    while ($related->have_posts()):
                        $related->the_post();
                        get_template_part('template-parts/card-pelatihan');
                    endwhile;
                    ?>
                </div>
            </div>
        </section>
        <?php wp_reset_postdata(); ?>
    <?php endif; ?>

<?php endwhile; ?>

<?php
get_footer();