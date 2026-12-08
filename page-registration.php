<?php
/**
 * Template Name: Pendaftaran Pelatihan
 *
 * Multi-step registration form (Design 1.3).
 * Steps 2 and 3 are our own design decision (the mockup only shows step 1).
 */
if (!defined('ABSPATH')) {
    exit;
}

get_header();

// Prefill from the detail page sidebar (?r_*). Untrusted: sanitized, capped, escaped on output.
$pre = static function ($key, $max = 200) {
    return mb_substr(arena_get_param($key), 0, $max);
};

$titles = wp_list_pluck(
    get_posts(
        array(
            'post_type' => 'pelatihan',
            'post_status' => 'publish',
            'posts_per_page' => 200,
            'orderby' => 'title',
            'order' => 'ASC',
            'no_found_rows' => true,
            'suppress_filters' => true,
        )
    ),
    'post_title'
);
?>

<section class="register section">
    <div class="container">
        <div class="register__card">

            <div class="register__panel">
                <h1><?php esc_html_e('Pendaftaran Pelatihan', 'arena-wisata'); ?></h1>
                <p><?php esc_html_e('Lengkapi data secara bertahap', 'arena-wisata'); ?></p>
            </div>

            <div class="register__main">
                <h2 class="register__title"><?php esc_html_e('Daftarkan kebutuhan pelatihan Anda', 'arena-wisata'); ?>
                </h2>

                <div class="progress" aria-hidden="true">
                    <span class="progress__seg is-done"><span></span></span>
                    <span class="progress__seg"><span></span></span>
                    <span class="progress__seg"><span></span></span>
                </div>
                <div class="progress__labels" aria-live="polite">
                    <span data-progress-text>Langkah 1 dari 3</span>
                    <span data-progress-name>Kebutuhan Pelatihan</span>
                </div>

                <?php $reg = arena_get_param('reg'); ?>
                <div class="form-alert<?php echo 'success' === $reg ? ' form-alert--success' : ('failed' === $reg ? ' form-alert--error' : ''); ?>"
                    role="alert" data-form-alert<?php echo $reg ? '' : ' hidden'; ?>>
                    <?php
                    if ('success' === $reg) {
                        esc_html_e('Pendaftaran berhasil dikirim. Tim kami akan segera menghubungi Anda.', 'arena-wisata');
                    } elseif ('failed' === $reg) {
                        esc_html_e('Pendaftaran gagal dikirim. Periksa data Anda lalu coba lagi.', 'arena-wisata');
                    }
                    ?>
                </div>

                <form id="registration-form" class="multistep" method="post"
                    action="<?php echo esc_url(admin_url('admin-post.php')); ?>" novalidate data-multistep>
                    <input type="hidden" name="action" value="arena_registration">
                    <?php wp_nonce_field('arena_registration', 'arena_reg_nonce'); ?>
                    <div class="hp" aria-hidden="true">
                        <label for="website">Website</label>
                        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <fieldset class="step" data-step data-name="Kebutuhan Pelatihan">
                        <legend class="step__title" tabindex="-1">
                            <?php esc_html_e('Informasi Pelatihan', 'arena-wisata'); ?>
                        </legend>
                        <div class="step__fields">
                            <?php
                            arena_form_field(
                                array(
                                    'id' => 'judul_pelatihan',
                                    'label' => 'Judul Pelatihan',
                                    'value' => $pre('r_judul'),
                                    'placeholder' => 'Masukkan judul pelatihan',
                                    'required' => true,
                                    'attrs' => array(
                                        'list' => 'judul-options',
                                        'maxlength' => 200,
                                        'autocomplete' => 'off',
                                    ),
                                )
                            );
                            arena_form_field(
                                array(
                                    'id' => 'jumlah_peserta',
                                    'label' => 'Jumlah Peserta',
                                    'type' => 'number',
                                    'placeholder' => 'Contoh : 10 Peserta',
                                    'required' => true,
                                    'attrs' => array(
                                        'min' => 1,
                                        'max' => 1000,
                                        'step' => 1,
                                        'inputmode' => 'numeric',
                                    ),
                                )
                            );
                            arena_form_field(
                                array(
                                    'id' => 'nama_perusahaan',
                                    'label' => 'Nama Perusahaan',
                                    'value' => $pre('r_perusahaan', 150),
                                    'placeholder' => 'Masukkan nama perusahaan',
                                    'required' => true,
                                    'wide' => true,
                                    'attrs' => array(
                                        'maxlength' => 150,
                                        'autocomplete' => 'organization',
                                    ),
                                )
                            );
                            ?>
                        </div>
                        <datalist id="judul-options">
                            <?php foreach ($titles as $t): ?>
                                <option value="<?php echo esc_attr($t); ?>"></option>
                            <?php endforeach; ?>
                        </datalist>
                    </fieldset>

                    <fieldset class="step" data-step data-name="Kontak PIC" hidden>
                        <legend class="step__title" tabindex="-1">
                            <?php esc_html_e('Data PIC / Kontak Perusahaan', 'arena-wisata'); ?>
                        </legend>
                        <div class="step__fields">
                            <?php
                            arena_form_field(
                                array(
                                    'id' => 'pic_nama',
                                    'label' => 'Nama Lengkap',
                                    'value' => $pre('r_nama', 100),
                                    'placeholder' => 'Masukkan nama lengkap',
                                    'required' => true,
                                    'attrs' => array(
                                        'maxlength' => 100,
                                        'autocomplete' => 'name',
                                    ),
                                )
                            );
                            arena_form_field(
                                array(
                                    'id' => 'pic_jabatan',
                                    'label' => 'Jabatan',
                                    'placeholder' => 'Contoh : HRD Manager',
                                    'required' => true,
                                    'attrs' => array(
                                        'maxlength' => 100,
                                        'autocomplete' => 'organization-title',
                                    ),
                                )
                            );
                            arena_form_field(
                                array(
                                    'id' => 'pic_email',
                                    'label' => 'Email',
                                    'type' => 'email',
                                    'value' => $pre('r_email', 120),
                                    'placeholder' => 'nama@perusahaan.com',
                                    'required' => true,
                                    'attrs' => array(
                                        'maxlength' => 120,
                                        'autocomplete' => 'email',
                                    ),
                                )
                            );
                            arena_form_field(
                                array(
                                    'id' => 'pic_wa',
                                    'label' => 'No. WhatsApp',
                                    'type' => 'tel',
                                    'value' => $pre('r_hp', 20),
                                    'placeholder' => 'Contoh : 081234567890',
                                    'required' => true,
                                    'attrs' => array(
                                        'maxlength' => 20,
                                        'inputmode' => 'tel',
                                        'autocomplete' => 'tel',
                                        'data-validate' => 'phone',
                                    ),
                                )
                            );
                            ?>
                        </div>
                    </fieldset>

                    <fieldset class="step" data-step data-name="Preferensi & Ringkasan" hidden>
                        <legend class="step__title" tabindex="-1">
                            <?php esc_html_e('Preferensi & Ringkasan', 'arena-wisata'); ?>
                        </legend>
                        <div class="step__fields">
                            <?php
                            arena_form_field(
                                array(
                                    'id' => 'tanggal_preferensi',
                                    'label' => 'Preferensi Tanggal Pelaksanaan',
                                    'type' => 'date',
                                    'attrs' => array('min' => gmdate('Y-m-d')),
                                )
                            );
                            arena_form_field(
                                array(
                                    'id' => 'metode_preferensi',
                                    'label' => 'Metode Pelatihan',
                                    'type' => 'select',
                                    'placeholder' => 'Pilih metode',
                                    'options' => arena_term_options('metode'),
                                )
                            );
                            arena_form_field(
                                array(
                                    'id' => 'catatan',
                                    'label' => 'Catatan Tambahan',
                                    'type' => 'textarea',
                                    'value' => $pre('r_catatan', 1000),
                                    'placeholder' => 'Tulis kebutuhan atau catatan khusus Anda',
                                    'wide' => true,
                                    'attrs' => array('maxlength' => 1000),
                                )
                            );
                            ?>
                        </div>

                        <section class="summary" aria-labelledby="summary-title">
                            <h3 id="summary-title"><?php esc_html_e('Ringkasan Data', 'arena-wisata'); ?></h3>
                            <dl data-summary></dl>
                        </section>
                    </fieldset>

                    <div class="form-actions">
                        <button type="button" class="btn btn--outline btn--pill" data-prev
                            hidden><?php esc_html_e('Kembali', 'arena-wisata'); ?></button>
                        <button type="button" class="btn btn--primary btn--pill"
                            data-next><?php esc_html_e('Selanjutnya', 'arena-wisata'); ?> &#8250;</button>
                        <button type="submit" class="btn btn--primary btn--pill" data-submit
                            hidden><?php esc_html_e('Kirim Pendaftaran', 'arena-wisata'); ?></button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</section>

<?php
get_footer();