<?php
/**
 * Demo data seeder. Runs once when the theme is activated:
 * terms, 30 pelatihan (15 sertifikasi + 15 non sertifikasi), registration
 * page, and the primary/footer menus.
 *
 * Post meta keys (all strings):
 *   _arena_tanggal_mulai / _arena_tanggal_selesai  Y-m-d
 *   _arena_badge        short certification note shown on detail hero
 *   _arena_modul        "# Group title" lines start a group, other lines are items
 *   _arena_persyaratan  one item per line
 *   _arena_fasilitas    one item per line
 *   _arena_training     one item per line (Training Method)
 *   _arena_jadwal       "tanggal | tempat | kota" per line
 *
 * To re-run: delete option arena_seeded_v1, then switch theme away and back.
 */

if (!defined('ABSPATH')) {
    exit;
}

function arena_seed_terms()
{
    $terms = array(
        'jenis_pelatihan' => array(
            'sertifikasi' => 'Sertifikasi',
            'non-sertifikasi' => 'Non Sertifikasi',
        ),
        'kategori' => array(
            'k3-safety' => 'K3 & Safety',
            'kepemimpinan' => 'Kepemimpinan',
            'manajemen-proyek' => 'Manajemen Proyek',
            'teknik-konstruksi' => 'Teknik & Konstruksi',
            'lingkungan' => 'Lingkungan',
        ),
        'metode' => array(
            'online' => 'Online',
            'tatap-muka' => 'Tatap Muka (Offline)',
            'hybrid' => 'Hybrid',
        ),
        'lokasi' => array(
            'yogyakarta' => 'Yogyakarta',
            'jakarta' => 'Jakarta',
            'bandung' => 'Bandung',
            'surabaya' => 'Surabaya',
        ),
    );

    foreach ($terms as $taxonomy => $list) {
        foreach ($list as $slug => $name) {
            if (!term_exists($slug, $taxonomy)) {
                wp_insert_term($name, $taxonomy, array('slug' => $slug));
            }
        }
    }
}

function arena_seed_catalog()
{
    $sertifikasi = array(
        array('Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI', 'k3-safety'),
        array('Pelatihan Ahli K3 Umum', 'k3-safety'),
        array('Ahli K3 Konstruksi', 'k3-safety'),
        array('Ahli K3 Listrik', 'k3-safety'),
        array('Ahli K3 Pesawat Angkat dan Angkut', 'k3-safety'),
        array('Ahli K3 Lingkungan Kerja', 'lingkungan'),
        array('Teknisi Rigging Dasar', 'teknik-konstruksi'),
        array('Operator Forklift Bersertifikat', 'teknik-konstruksi'),
        array('Petugas Pertolongan Pertama pada Kecelakaan (P3K)', 'k3-safety'),
        array('Petugas Penanggulangan Kebakaran Kelas C', 'k3-safety'),
        array('Ahli Muda K3 Konstruksi', 'k3-safety'),
        array('Ahli K3 Kimia', 'lingkungan'),
        array('Pengawas Operasional Pertama (POP)', 'kepemimpinan'),
        array('Pengawas Operasional Madya (POM)', 'kepemimpinan'),
        array('Auditor Internal SMK3', 'manajemen-proyek'),
    );

    $non_sertifikasi = array(
        array('Manajemen Risiko Proyek Konstruksi', 'manajemen-proyek'),
        array('Leadership untuk Supervisor Lapangan', 'kepemimpinan'),
        array('Dasar-Dasar Pengadaan Barang dan Jasa', 'manajemen-proyek'),
        array('Komunikasi Efektif di Tempat Kerja', 'kepemimpinan'),
        array('Excel untuk Administrasi Proyek', 'manajemen-proyek'),
        array('Manajemen Waktu dan Prioritas', 'kepemimpinan'),
        array('Pengelolaan Limbah B3 Dasar', 'lingkungan'),
        array('Dasar Membaca Gambar Teknik', 'teknik-konstruksi'),
        array('Budaya Keselamatan Kerja (Safety Culture)', 'k3-safety'),
        array('Investigasi Insiden dan Root Cause Analysis', 'k3-safety'),
        array('Manajemen Kontrak Proyek', 'manajemen-proyek'),
        array('Presentasi Teknis yang Efektif', 'kepemimpinan'),
        array('Dasar-Dasar Manajemen Proyek', 'manajemen-proyek'),
        array('Pengantar ISO 45001', 'k3-safety'),
        array('Pengantar ISO 14001', 'lingkungan'),
    );

    $metode_cycle = array('tatap-muka', 'online', 'online', 'hybrid');
    $lokasi_cycle = array('yogyakarta', 'jakarta', 'bandung', 'surabaya', 'yogyakarta');

    $modul = "# Kelompok Dasar\n"
        . "Peraturan Perundang-Undangan K3 dalam Pekerjaan (2JP)\n"
        . "Karakteristik dan Identifikasi Bahaya di Tempat Kerja (2JP)\n"
        . "Prinsip Penerapan Alat Pelindung Diri (1JP)\n"
        . "# Kelompok Inti\n"
        . "Teori dan Praktik Pengendalian Risiko (4JP)\n"
        . "Prosedur Kerja Aman dan Izin Kerja (3JP)\n"
        . "Studi Kasus dan Simulasi Lapangan (4JP)\n"
        . "# Kelompok Penunjang\n"
        . "Teori dan Praktik Penyelamatan dalam Keadaan Darurat (2JP)";

    $persyaratan = "Berpendidikan sekurang-kurangnya berpendidikan SD\nBerbadan sehat\nBerkelakuan baik\nBekerja penuh di instansi yang bersangkutan";
    $fasilitas = "Training Kit\nHandout\nSertifikat\n1x Makan Siang & 2x Coffee Break\nSouvenir";
    $training = "Pre Test\nPresentation\nDiscussion\nCase Study\nPost Test\nEvaluation";

    $n = 0;
    $sets = array(
        'sertifikasi' => $sertifikasi,
        'non-sertifikasi' => $non_sertifikasi,
    );

    foreach ($sets as $jenis => $items) {
        foreach ($items as $i => $item) {
            list($title, $kategori) = $item;
            ++$n;

            $metode = $metode_cycle[$i % count($metode_cycle)];
            $lokasi = $lokasi_cycle[$i % count($lokasi_cycle)];
            $start = strtotime('2027-01-12 +' . ($n * 3) . ' days');
            $end = strtotime('+2 days', $start);
            $tempat = ('online' === $metode) ? 'Zoom Meeting' : '-';

            $jadwal = array();
            for ($s = 0; $s < 3; $s++) {
                $js = strtotime('+' . ($s * 28) . ' days', $start);
                $je = strtotime('+2 days', $js);
                $jadwal[] = arena_date_id(gmdate('Y-m-d', $js)) . ' – ' . arena_date_id(gmdate('Y-m-d', $je)) . ' | ' . $tempat . ' | ' . ucfirst($lokasi);
            }

            $post_id = wp_insert_post(
                array(
                    'post_type' => 'pelatihan',
                    'post_status' => 'publish',
                    'post_title' => $title,
                    'post_excerpt' => 'Program ' . $title . ' dirancang untuk meningkatkan kompetensi dan kesiapan peserta di lingkungan kerja.',
                    'post_content' => '<p>' . $title . ' dirancang untuk membekali peserta dengan pengetahuan dan keterampilan yang dibutuhkan di lapangan. Materi mencakup dasar regulasi, identifikasi bahaya, praktik kerja aman, serta studi kasus nyata dari industri.</p><p>Pelatihan disampaikan oleh instruktur berpengalaman melalui kombinasi presentasi, diskusi, dan simulasi sehingga peserta dapat langsung menerapkan hasilnya di tempat kerja.</p>',
                    'post_date' => gmdate('Y-m-d H:i:s', time() - ($n * 60)),
                )
            );

            if (!$post_id || is_wp_error($post_id)) {
                continue;
            }

            wp_set_object_terms($post_id, array($jenis), 'jenis_pelatihan');
            wp_set_object_terms($post_id, array($kategori), 'kategori');
            wp_set_object_terms($post_id, array($metode), 'metode');
            wp_set_object_terms($post_id, array($lokasi), 'lokasi');

            update_post_meta($post_id, '_arena_tanggal_mulai', gmdate('Y-m-d', $start));
            update_post_meta($post_id, '_arena_tanggal_selesai', gmdate('Y-m-d', $end));
            update_post_meta($post_id, '_arena_badge', 'sertifikasi' === $jenis ? 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)' : '');
            update_post_meta($post_id, '_arena_modul', $modul);
            update_post_meta($post_id, '_arena_persyaratan', $persyaratan);
            update_post_meta($post_id, '_arena_fasilitas', $fasilitas);
            update_post_meta($post_id, '_arena_training', $training);
            update_post_meta($post_id, '_arena_jadwal', implode("\n", $jadwal));
        }
    }
}

function arena_seed_pages()
{
    if (get_page_by_path('pendaftaran')) {
        return;
    }

    $page_id = wp_insert_post(
        array(
            'post_type' => 'page',
            'post_status' => 'publish',
            'post_title' => 'Pendaftaran Pelatihan',
            'post_name' => 'pendaftaran',
        )
    );

    if ($page_id && !is_wp_error($page_id)) {
        update_post_meta($page_id, '_wp_page_template', 'page-registration.php');
    }
}

function arena_seed_menu($name, $location, $items)
{
    if (wp_get_nav_menu_object($name)) {
        return;
    }

    $menu_id = wp_create_nav_menu($name);
    if (is_wp_error($menu_id)) {
        return;
    }

    foreach ($items as $title => $url) {
        wp_update_nav_menu_item(
            $menu_id,
            0,
            array(
                'menu-item-title' => $title,
                'menu-item-url' => $url,
                'menu-item-type' => 'custom',
                'menu-item-status' => 'publish',
            )
        );
    }

    $locations = get_theme_mod('nav_menu_locations', array());
    $locations[$location] = $menu_id;
    set_theme_mod('nav_menu_locations', $locations);
}

function arena_seed_menus()
{
    arena_seed_menu(
        'Menu Utama',
        'primary',
        array(
            'Beranda' => home_url('/'),
            'Tentang Kami' => '#',
            'Pelatihan' => home_url('/#katalog'),
            'Artikel' => '#',
            'Aktivitas' => '#',
            'Kontak' => '#',
        )
    );

    arena_seed_menu(
        'Menu Footer',
        'footer',
        array(
            'Beranda' => home_url('/'),
            'Tentang Kami' => '#',
            'Kontak' => '#',
            'Artikel' => '#',
            'Aktivitas' => '#',
        )
    );
}

function arena_run_seeder()
{
    if (get_option('arena_seeded_v1')) {
        return;
    }

    arena_seed_terms();
    arena_seed_catalog();
    arena_seed_pages();
    arena_seed_menus();

    update_option('arena_seeded_v1', time());
}
add_action('after_switch_theme', 'arena_run_seeder', 20);