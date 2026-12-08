# Arena Wisata Theme

Custom WordPress theme untuk katalog, detail, dan pendaftaran pelatihan.
Dibuat sebagai tes tahap pertama Fullstack Website Developer di PT Arena Wisata Mandiri.

## Fitur

- **Katalog (Design 1.1):** hero, pencarian, 5 filter (kategori, metode, jenis, lokasi, urutan), section Sertifikasi dan Non Sertifikasi dengan pagination yang saling independen.
- **Detail pelatihan (Design 1.2):** hero, ringkasan, sticky anchor nav dengan penanda tab aktif, accordion modul, daftar persyaratan/fasilitas/training method, tabel jadwal, rekomendasi, dan form di sidebar.
- **Pendaftaran multi-step (Design 1.3):** 3 tahap, progress bar, validasi client dan server, prefill dari halaman detail, ringkasan data, notifikasi sukses/gagal, data tersimpan di WP Admin.
- **Animasi (Pure CSS + Vanilla JS, tanpa library):** scroll reveal dengan stagger, card hover, accordion halus, transisi antar-tahap form, shake saat validasi gagal, dan `prefers-reduced-motion`.
- Tanpa plugin. Data detail pelatihan diisi lewat meta box bawaan theme.

## Versi

|                         |                                                       |
| ----------------------- | ----------------------------------------------------- |
| WordPress (diuji)       | 7.1.5                                                 |
| PHP (diuji, web server) | 8.3.26                                                |
| Minimum                 | WordPress 6.3, PHP 8.0 (belum diuji di versi minimum) |
| Lingkungan              | Laragon, Apache 2.4, MySQL 8.4                        |

## Instalasi

1. Siapkan WordPress yang bersih (lokal atau server).
2. Clone repo ini ke folder theme:
    ```bash
    cd wp-content/themes
    git clone https://github.com/Pickle08/arena-wisata-theme.git
    ```
3. Aktifkan di **Appearance > Themes > Arena Wisata Theme**.
   Saat aktivasi, theme otomatis membuat data demo: 30 pelatihan (15 Sertifikasi, 15 Non Sertifikasi), term taxonomy, halaman **Pendaftaran Pelatihan** (slug `pendaftaran`), serta Menu Utama dan Menu Footer.
4. **Settings > Permalinks:** pilih **Post name**, lalu Save (supaya URL `/pelatihan/...` dan `/pendaftaran/` tidak 404).
5. Opsional:
    - Logo: **Appearance > Customize > Site Identity**. Tanpa logo, nama situs dipakai sebagai teks.
    - Hero: taruh gambar `hero.jpg` di `assets/images/`. Tanpa itu, hero memakai gradient.
    - Gambar pelatihan: set Featured Image di tiap pelatihan. Tanpa itu, card memakai placeholder.

### Menjalankan ulang seeder

Seeder hanya jalan sekali (ditandai option `arena_seeded_v1`). Untuk mengulang: hapus option itu (`wp option delete arena_seeded_v1` atau lewat tabel `wp_options`), hapus dulu semua Pelatihan yang ada agar tidak dobel, lalu pindah ke theme lain dan aktifkan kembali.

## Pengelolaan konten

**Pelatihan > Tambah Pelatihan**, lalu isi:

- Taxonomy: Jenis Pelatihan (menentukan masuk section mana), Kategori, Metode, Lokasi.
- Meta box **Detail Pelatihan**:
    - Modul: baris yang diawali `#` adalah judul kelompok, baris lain adalah materi.
    - Persyaratan, Fasilitas, Training Method: satu item per baris.
    - Jadwal: satu baris per jadwal, format `Tanggal | Tempat | Kota`.

Pendaftaran yang masuk muncul di **WP Admin > Pendaftaran**.

## Alur dan struktur

```
Katalog (front-page.php) -> Detail (single-pelatihan.php) -> Pendaftaran (page-registration.php)
```

| File                                | Fungsi                                                                |
| ----------------------------------- | --------------------------------------------------------------------- |
| `inc/post-types.php`                | CPT `pelatihan` dan 4 taxonomy                                        |
| `inc/catalog.php`                   | Parsing filter, dua query independen, link pagination                 |
| `inc/meta-boxes.php`                | Meta box detail pelatihan                                             |
| `inc/registration.php`              | CPT `pendaftaran`, handler `admin-post.php`, validasi, tampilan admin |
| `inc/seeder.php`                    | Data demo saat aktivasi                                               |
| `template-parts/card-pelatihan.php` | Card reusable (katalog dan rekomendasi)                               |

## Keputusan desain mandiri

- **Tahap 2 dan 3 form pendaftaran** tidak ada di mockup (hanya Tahap 1). Saya rancang sendiri:
    - Tahap 2, Data PIC: Nama Lengkap, Jabatan, Email, No. WhatsApp.
    - Tahap 3, Preferensi: tanggal, metode, catatan tambahan, dan ringkasan data sebelum kirim.
- **Perbedaan dari mockup:**
    - Typo "Lengkapi date" saya perbaiki menjadi "Lengkapi data".
    - Judul Pelatihan dan Jumlah Peserta dijadikan wajib.
    - Filter "Sertifikasi" saya beri label "Semua Jenis"; memilihnya menyembunyikan section yang lain.
    - Foto, logo, badge ALPK3/ISO, dan ikon sosial di mockup belum diganti aset aslinya (memakai placeholder teks/gradient).
- **Sidebar form di halaman detail** memakai GET ke halaman pendaftaran, hanya untuk prefill. Tidak ada yang disimpan di sana.
- **Param filter** memakai prefix `f_*` dan `paged_sert`/`paged_non`, dan taxonomy diset `query_var => false`, agar WordPress tidak membajak query halaman depan.

## Keamanan form pendaftaran

Nonce (`wp_nonce_field` + `wp_verify_nonce`), honeypot, rate limit per IP (10 pengiriman sukses per 10 menit), sanitasi (`sanitize_text_field`, `sanitize_email`, `sanitize_textarea_field`, `absint`), dan validasi ulang penuh di server. Nilai metode dicek ke term yang ada. Output admin selalu di-escape. Validasi JavaScript hanya untuk UX.

## Pengujian

1. **Alur utama:** Katalog (search, filter, pagination kedua section) -> klik card -> Detail (anchor, accordion, sidebar form) -> Pendaftaran -> kirim -> entri muncul di WP Admin > Pendaftaran.
2. **Keamanan:** kirim POST tanpa nonce harus ditolak; isi field `website` (honeypot) tidak membuat entri; ubah tipe input email di DevTools lalu isi nilai ngawur harus ditolak server.
3. **Responsive:** desktop, tablet, mobile (hamburger, tabel jadwal scroll horizontal, sidebar form pindah ke bawah).
4. **Aksesibilitas:** navigasi keyboard penuh, `prefers-reduced-motion`, halaman tetap terbaca dengan JavaScript dimatikan.
5. `WP_DEBUG` aktif, `debug.log` dan Console bersih.

## Keterbatasan

- Tidak ada notifikasi email ke admin saat ada pendaftaran baru, dan belum ada status pendaftaran (baru/diproses).
- Scroll-spy anchor nav belum menandai tab terakhir jika section-nya terlalu pendek.
- Pagination menampilkan semua nomor halaman (cukup untuk data demo; perlu windowing untuk data besar).
- Sebagian aset visual masih placeholder (lihat keputusan desain).

## Penggunaan AI

Saya memakai Claude (Anthropic) sepanjang pengerjaan.

**Dibantu AI:**

- Scaffolding theme: `functions.php`, CPT/taxonomy, seeder, meta box, template, dan draft awal CSS/JS (termasuk animasi) serta draft awal README ini.
- Rancangan arsitektur: filter dengan dua query dan pagination independen, alur form, lapisan keamanan form.

**Saya kerjakan, perbaiki, dan uji sendiri:**

- Setup lingkungan: Laragon, WordPress, dan database lewat CLI. Quick app Laragon gagal mengunduh WordPress (folder `arena` kosong), jadi saya instal manual: unduh WordPress, gabungkan folder yang bentrok dengan `cp`, lalu buat database lewat MySQL CLI 8.4. Saya juga menemukan bahwa PHP CLI (8.2.12) berbeda dari PHP web server (8.3.26), dan memakai versi web server untuk dokumentasi.
- Verifikasi aktivasi theme dan seeder: 30 pelatihan, menu, dan halaman terbentuk. Saya menjalankan `php -l` pada file PHP dan memantau `debug.log`.
- Debugging pengiriman form: request AJAX gagal dengan 404. Dari tab Network saya menangkap URL request yang salah (`.../[object HTMLInputElement]`). Penyebabnya (`<input name="action">` menimpa properti `form.action`) dijelaskan AI; saya menerapkan `form.getAttribute('action')` dan memverifikasi bahwa form berhasil terkirim.
- Mengelola repository: memperbaiki nama repo dan remote, serta identitas git agar commit terhubung ke akun GitHub saya.
- Riwayat commit bertahap mencerminkan urutan kerja.
