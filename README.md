# Fresh Consultant — Tema WordPress

Tema WordPress custom (murni tema tanpa plugin tambahan) untuk website pelatihan K3 **Fresh Consultant** (PT Fresh Galang Mandiri), dibuat menggunakan PHP, CSS (Grid/Flexbox), dan JavaScript vanilla dengan lingkungan pengembangan Docker Compose.

---

## Cara Install (Docker)

### Prasyarat
- Docker dan Docker Compose

### Langkah Instalasi
1. Clone repositori ini dan masuk ke direktori proyek:
   ```bash
   git clone https://github.com/J4LO/fresh-consultant-test-wp.git
   cd fresh-consultant-test-wp
   ```
2. Salin `.env.example` menjadi `.env`:
   ```bash
   cp .env.example .env
   ```
   *(Di Windows PowerShell: `Copy-Item .env.example .env`)*
3. Jalankan container Docker:
   ```bash
   docker compose up -d
   ```
4. Buka `http://localhost:8080` dan selesaikan wizard instalasi WordPress.
5. Di wp-admin, aktifkan Permalink **Post name** pada **Settings > Permalinks**.
6. Buka **Appearance > Themes**, lalu aktifkan tema **Fresh Consultant**.
7. Buat 2 halaman baru di **Pages > Add New**:
   - Halaman **Program Pelatihan** → pilih Template **Program Pelatihan** (opsional: jadikan halaman ini sebagai Homepage di **Settings > Reading > A static page**).
   - Halaman **Pendaftaran** → pilih Template **Pendaftaran**.
8. Tambahkan data di menu **Pelatihan**, atau klik tombol **"Isi 16 Data Dummy Pelatihan"** pada banner notifikasi di halaman **Pelatihan** wp-admin untuk langsung mengisi 16 data siap uji.
9. Layanan pendukung (opsional):
   - **phpMyAdmin:** `http://localhost:8081`
   - **Mailpit (penangkap email uji):** `http://localhost:8025`

---

## Cara Install Manual (Tanpa Docker)

1. Salin folder `fresh-consultant/` ke dalam direktori `wp-content/themes/` pada instalasi WordPress Anda.
2. Aktifkan tema **Fresh Consultant** melalui **Appearance > Themes**, atur **Settings > Permalinks > Post name**, lalu buat halaman dengan template **Program Pelatihan** dan **Pendaftaran**.
3. Pastikan penyimpanan utama form pendaftaran tetap menggunakan CPT internal **Pendaftaran** di wp-admin (email lewat `wp_mail()` hanya aktif jika server SMTP tersedia).

---

## Fitur

- **Header 2 Mode & Footer Global (`header.php`, `footer.php`):**
  - Header transparan di atas hero pada template **Program Pelatihan**, serta header putih solid pada template **Detail Pelatihan** dan **Pendaftaran**.
  - Mendukung `wp_nav_menu` (`primary` dan `footer`) dengan fallback menu otomatis, dropdown submenu, toggle pencarian header, menu drawer mobile, dan logo SVG adaptif.
  - Footer navy dengan informasi perusahaan, badge `ALPK3 INDONESIA`, `ISO 9001:2015`, `ISO 45001:2018`, navigasi, kontak, dan media sosial.
- **Custom Post Type & Taxonomy (`inc/cpt-pelatihan.php`):**
  - CPT `pelatihan` dengan 4 taxonomy (`jenis_sertifikasi`, `kategori_pelatihan`, `metode_pelatihan`, `lokasi_pelatihan`), meta box lengkap (tanggal tampil, tanggal mulai untuk pengurutan, banner sertifikat, modul kurikulum, persyaratan, fasilitas, training method, dan jadwal), serta tombol seeder 16 data dummy di wp-admin.
- **Halaman Program Pelatihan (`page-pelatihan.php`):**
  - Hero banner, pencarian kata kunci, 5 filter dropdown (`Kategori`, `Metode`, `Sertifikasi`, `Lokasi`, `Urutkan`), penanda filter aktif, ringkasan jumlah hasil + tombol `Reset`, 2 seksi terpisah (**Sertifikasi** & **Non Sertifikasi**) dengan `WP_Query` dan pagination independen (`pg_sertif`, `pg_non_sertif`).
  - UX mobile khusus (`<= 767px`): search bar 1 baris (input + tombol ikon `44×44px`) dan filter pill horizontal geser (`scroll-snap` + `mask-image`).
- **Halaman Detail Pelatihan (`single-pelatihan.php`):**
  - Hero detail + banner sertifikat, bar info 3 kolom, tab navigasi anchor sticky dengan scroll-spy, accordion `Modul yang Dipelajari`, checklist `Persyaratan Peserta`, `Fasilitas`, `Training Method`, tabel `Jadwal Pelatihan Tersedia` (berubah menjadi kartu berlabel di mobile), form pendaftaran cepat sticky di sidebar, dan 3 kartu rekomendasi `Pelatihan yang Mungkin Anda Butuhkan`.
- **Halaman Pendaftaran 3 Langkah & AJAX (`page-pendaftaran.php`, `assets/js/form-stepper.js`, `inc/ajax-form.php`):**
  - Form 3 langkah (*Informasi Pelatihan*, *Kebutuhan Pelatihan*, *Data Kontak*) dengan progress bar 3 segmen, validasi client-side per langkah, dan notifikasi toast/banner.
  - Handler `admin-ajax.php` (`wp_ajax_` & `wp_ajax_nopriv_`) dengan `check_ajax_referer`, sanitasi & validasi ulang server-side, penyimpanan utama ke CPT internal `pendaftaran`, serta pengiriman email opsional melalui hook `phpmailer_init` menuju **Mailpit** (`mailpit:1025`).

---

## Asumsi dan Keputusan Desain

- **Cakupan 3 halaman desain:** Pada pengecekan file desain asli, `Design1.2.png` merupakan halaman **Detail Pelatihan** (`single-pelatihan.php`), sedangkan `Design1.3.png` merupakan halaman **Pendaftaran Pelatihan** (`page-pendaftaran.php`). Ketiga halaman tersebut diimplementasikan penuh; menu di luar desain (*Beranda*, *Tentang Kami*, *Artikel*, *Aktivitas*, *Kontak*) dibiarkan sebagai tautan navigasi biasa.
- **Langkah 2 & 3 form pendaftaran:** Mockup `Design1.3.png` hanya menampilkan Langkah 1 (*Informasi Pelatihan*), sehingga Langkah 2 (*Kebutuhan Pelatihan*) dan Langkah 3 (*Data Kontak*) dirancang sendiri dengan gaya input pill dan warna yang konsisten.
- **Perbaikan typo desain:** `"Lengkapi date"` → `"Lengkapi data"`, `"Masukan"` → `"Masukkan"`, `"peruhaaan"` → `"perusahaan"`.
- **Jumlah item per halaman (`posts_per_page => 6`):** Dipilih 6 kartu per halaman per seksi agar fitur pagination di seksi *Sertifikasi* dan *Non Sertifikasi* dapat langsung diuji menggunakan 16 data dummy.
- **Penyimpanan utama & Mailpit:** Karena image `wordpress:latest` tidak memiliki mail server bawaan, pengiriman email bersifat opsional dan diarahkan ke `mailpit:1025` lewat `phpmailer_init`, sementara data form utama selalu tersimpan aman di CPT `pendaftaran`.
- **Aset visual:** Menggunakan aset `.webp` dan `.svg` yang sudah dioptimalkan di `fresh-consultant/assets/img/` beserta dukungan Featured Image per post pelatihan.

---

## Penggunaan AI

Catatan rinci per fase tersimpan pada [AI-LOG.md](AI-LOG.md). Ringkasannya:

- **Dibantu AI:**
  - Penyusunan `docker-compose.yml`, `.env.example`, `.gitignore`, serta struktur tema `fresh-consultant/` (template, CPT/taxonomy/meta box, `WP_Query` filter & pagination, stepper JS, handler AJAX, dan CSS responsif).
- **Saya kerjakan/perbaiki sendiri:**
  - Mengoreksi ruang lingkup rencana (`PLAN.md`) setelah mengecek `Design1.2.png` yang merupakan halaman Detail Pelatihan.
  - Menghapus kondisi `is_post_type_archive( 'pelatihan' )` pada `fc_is_transparent_header()` di `functions.php` agar arsip `/pelatihan/` tidak memakai header transparan berteks putih di atas latar putih.
  - Mempersiapkan dan mengonversi aset logo SVG (`logo-fresh-consultant-dark.svg`, `logo-fresh-consultant-white.svg`), badge SVG footer, serta gambar `.webp` (`hero-pelatihan.webp`, `pelatihan.webp`, `daftar-pelatihan.webp`).
  - Meninjau langsung hasil desktop dan mobile (375px) di browser untuk mengidentifikasi ketidaksesuaian desain sebelum merilis versi final.
- **Masalah dari output AI yang saya temukan dan perbaiki:**
  - `wp_mail()` di Docker awalnya gagal karena alamat pengirim bawaan `wordpress@localhost` ditolak PHPMailer; diperbaiki lewat filter `wp_mail_from` & `wp_mail_from_name` di `inc/ajax-form.php`.
  - Tautan teks tambahan *"Atau isi form pendaftaran lengkap (3 langkah)"* pada sidebar detail tidak ada di `Design1.2.png`; sudah dihapus dari `single-pelatihan.php`.
  - Class `screen-reader-text` pada tombol cari sempat menyembunyikan label `Cari Pelatihan` di desktop; diganti menjadi `<span class="btn-label">` yang hanya disembunyikan di `@media (max-width: 767px)`.
  - `fc_primary_nav_fallback()` meng-hardcode class `fc-nav-list` sehingga menu mobile tampil mendatar dan bisa terbuka bertumpuk dengan search bar; diperbaiki dengan membaca `$args['menu_class']` dan saling menutup di `main.js`.
  - Penyesuaian alignment ikon centang `.fc-check-row`, tampilan tabel jadwal mobile menjadi kartu berlabel `data-label`, penghilangan panah spinner pada input `Jumlah Peserta`, penyempurnaan pill filter mobile (`overflow-x: auto` + `mask-image`), serta skala badge ISO & pewarnaan badge ALPK3 di footer.
