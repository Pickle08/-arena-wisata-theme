# Arena Wisata Theme

Theme WordPress custom untuk katalog, detail, dan pendaftaran pelatihan. Dibuat untuk tes tahap pertama Fullstack Website Developer di PT Arena Wisata Mandiri, berdasarkan tiga desain (Design 1.1, 1.2, 1.3).

## Fitur

- **Katalog:** hero, pencarian, filter (kategori, metode, jenis, lokasi, urutan), section Sertifikasi dan Non Sertifikasi dengan pagination masing-masing.
- **Detail pelatihan:** ringkasan, sticky anchor nav, accordion modul, persyaratan, fasilitas, training method, tabel jadwal, rekomendasi, dan form di sidebar.
- **Pendaftaran 3 tahap:** progress bar, validasi di browser dan di server, data tersimpan ke database dan bisa dilihat di WP Admin.
- **Animasi:** scroll reveal, hover card, accordion, transisi antar tahap form, dan efek shake saat validasi gagal. Semuanya CSS dan JavaScript biasa, tanpa library, dan mengikuti `prefers-reduced-motion`.
- Tidak butuh plugin. Konten detail pelatihan diisi lewat meta box dari theme ini.

## Versi

|                            |                                                      |
| -------------------------- | ---------------------------------------------------- |
| WordPress (diuji)          | 7.1.5                                                |
| PHP (diuji, di web server) | 8.3.26                                               |
| Minimum di metadata theme  | WordPress 6.3, PHP 8.0 (belum saya uji di versi ini) |
| Lingkungan                 | Laragon, Apache 2.4, MySQL 8.4                       |

## Instalasi

1. Siapkan WordPress yang bersih.
2. Clone repo ini ke folder theme:
    ```bash
    cd wp-content/themes
    git clone https://github.com/Pickle08/arena-wisata-theme.git
    ```
3. Aktifkan di **Appearance > Themes > Arena Wisata Theme**.
   Saat diaktifkan, theme membuat data demo: 30 pelatihan (15 Sertifikasi, 15 Non Sertifikasi), term taxonomy, halaman Pendaftaran (slug `pendaftaran`), serta Menu Utama dan Menu Footer.
4. **Settings > Permalinks**: pilih **Post name**, lalu Save. Tanpa ini URL `/pelatihan/...` dan `/pendaftaran/` bisa 404.
5. Opsional: upload logo di **Appearance > Customize > Site Identity**. Tanpa logo, nama situs dipakai sebagai teks.

### Gambar

- Hero memakai `assets/images/bg.webp`.
- Gambar pelatihan demo ada di `assets/images/pelatihan/` (1.webp sampai 33.webp). Pencocokan judul ke nomor gambar ada di `arena_training_images()` di `inc/helpers.php`. Pelatihan dengan judul di luar daftar itu memakai gambar umum sesuai jenisnya.
- Kalau sebuah pelatihan punya Featured Image, itu yang dipakai.

### Menjalankan ulang seeder

Seeder hanya jalan sekali (ditandai option `arena_seeded_v1`). Untuk mengulang: hapus semua Pelatihan yang ada supaya tidak dobel, hapus option itu (`wp option delete arena_seeded_v1` atau lewat tabel `wp_options`), lalu pindah ke theme lain dan aktifkan kembali theme ini.

## Mengisi konten

**Pelatihan > Tambah Pelatihan**:

- Taxonomy: Jenis Pelatihan (menentukan masuk section mana), Kategori, Metode, Lokasi.
- Meta box **Detail Pelatihan**:
    - Modul: baris yang diawali `#` adalah judul kelompok, baris lain adalah materi.
    - Persyaratan, Fasilitas, Training Method: satu item per baris.
    - Jadwal: satu baris per jadwal, formatnya `Tanggal | Tempat | Kota`.

Pendaftaran yang masuk ada di **WP Admin > Pendaftaran**.

## Struktur

```
Katalog (front-page.php) -> Detail (single-pelatihan.php) -> Pendaftaran (page-registration.php)
```

| File                                | Fungsi                                                         |
| ----------------------------------- | -------------------------------------------------------------- |
| `inc/post-types.php`                | CPT `pelatihan` dan 4 taxonomy                                 |
| `inc/catalog.php`                   | Parsing filter, dua query terpisah, link pagination            |
| `inc/meta-boxes.php`                | Meta box detail pelatihan                                      |
| `inc/registration.php`              | CPT `pendaftaran`, handler form, validasi, tampilan di admin   |
| `inc/seeder.php`                    | Data demo saat aktivasi                                        |
| `inc/helpers.php`                   | Fungsi bantu (format tanggal, parser meta, field form, gambar) |
| `template-parts/card-pelatihan.php` | Card pelatihan (dipakai di katalog dan rekomendasi)            |

## Keputusan yang saya ambil sendiri

- Mockup pendaftaran hanya menampilkan Tahap 1. Tahap 2 (Data PIC: nama, jabatan, email, WhatsApp) dan Tahap 3 (preferensi tanggal dan metode, catatan, ringkasan data) saya rancang sendiri.
- Perbedaan dari mockup:
    - "Lengkapi date" saya betulkan jadi "Lengkapi data".
    - Judul Pelatihan dan Jumlah Peserta saya jadikan wajib.
    - Label filter "Sertifikasi" saya ganti "Semua Jenis". Memilih salah satu jenis menyembunyikan section yang lain.
    - Panel kiri halaman pendaftaran hanya gradient, tanpa foto seperti di mockup.
    - Teks identitas di footer (PT Fresh Galang Mandiri) saya ambil dari mockup apa adanya.
- Form di sidebar halaman detail memakai GET ke halaman pendaftaran, hanya untuk mengisi form otomatis. Tidak ada data yang disimpan di situ.
- Parameter filter memakai prefix `f_*` dan `paged_sert` / `paged_non`, dan taxonomy diset `query_var => false`, supaya WordPress tidak menganggap URL filter sebagai archive.

## Keamanan form pendaftaran

Nonce, honeypot, pembatasan 10 pengiriman sukses per 10 menit per IP, sanitasi (`sanitize_text_field`, `sanitize_email`, `sanitize_textarea_field`, `absint`), dan validasi ulang di server. Nilai metode dicek ke term yang ada. Output di admin selalu di-escape. Validasi JavaScript hanya untuk kenyamanan pengguna.

## Pengujian

Alur yang saya coba: katalog (cari, filter, pagination dua section) -> detail (anchor, accordion, form sidebar) -> pendaftaran sampai muncul notifikasi sukses. Tampilan saya cek di lebar desktop, tablet, dan mobile lewat DevTools.

Cara mengujinya:

1. Jalankan alur di atas lalu cek **WP Admin > Pendaftaran**.
2. POST ke `admin-post.php` tanpa nonce harus ditolak.
3. Isi field honeypot (`website`) lewat DevTools: form tampak sukses tapi tidak ada entri baru.
4. Ubah tipe input email di DevTools lalu isi nilai ngawur: server harus menolak.
5. `WP_DEBUG` dan `WP_DEBUG_LOG` aktif, pastikan `debug.log` dan Console kosong.

## Keterbatasan

- Menu Tentang Kami, Artikel, dan Aktivitas masih `#`. Halamannya di luar tiga desain yang diminta.
- Tidak ada email ke admin saat ada pendaftaran baru, dan belum ada status pendaftaran.
- Pencocokan gambar demo memakai judul pelatihan. Kalau judulnya diubah, gambar jatuh ke gambar umum sesuai jenis.
- Logo di navbar dan footer memakai teks nama situs sampai logo diupload. Ikon telepon dan email di footer masih simbol teks.
- Scroll-spy di anchor nav belum menandai tab terakhir kalau section-nya pendek.
- Pagination menampilkan semua nomor halaman. Cukup untuk data demo, belum untuk data besar.

## Penggunaan AI

**Gemini** saya pakai untuk menyusun struktur pengerjaan: pembagian halaman dan komponen, serta urutan kerjanya. **Claude** saya pakai untuk membantu menulis kode: template PHP, CPT dan taxonomy, query filter dan pagination, handler form, CSS, JavaScript, dan draft README ini. Sebagian besar kode awalnya datang dari Claude, lalu saya jalankan, uji, dan minta diperbaiki. Gambar badge pelatihan dibuat dengan AI image generator (Gemini).

Yang saya kerjakan sendiri:

- Setup lingkungan: Laragon, instalasi WordPress manual karena Quick app gagal mengunduh, dan pembuatan database lewat MySQL CLI. PHP di terminal (8.2.12) ternyata beda dengan PHP di web server (8.3.26), jadi yang saya catat di sini versi web server.
- Menjalankan dan menguji hasilnya di browser, lalu melaporkan masalahnya untuk diperbaiki. Contohnya form yang gagal dengan 404: dari tab Network saya lihat URL request-nya `.../[object HTMLInputElement]`. Penyebabnya (`<input name="action">` menimpa `form.action`) dijelaskan Claude, perbaikannya `form.getAttribute('action')`.
- Menyiapkan dan memasang aset: logo ALPK3 dan ISO, ikon sosial, gambar hero, dan gambar badge pelatihan, termasuk konversi ke WebP dan pencocokan ke tiap judul.
- Mengatur tampilan hero (gradient dan gambar latar) dan memutuskan membuang gambar panel di halaman pendaftaran karena hasilnya tidak cocok.
- Mengelola repository: nama repo, remote, identitas git, dan commit bertahap.
