# FASE-PENGERJAAN.md — Panduan Bertahap Tema WordPress "Fresh Consultant"

Dokumen ini menjabarkan fase pengerjaan lengkap secara bertahap berdasarkan [PLAN.md](PLAN.md) serta hasil inspeksi langsung terhadap tiga mockup desain:

- `Design1.1.png` — **Program Pelatihan** (`page-pelatihan.php`)
- `Design1.2.png` — **Detail Pelatihan** (`single-pelatihan.php`)
- `Design1.3.png` — **Pendaftaran Pelatihan** (`page-pendaftaran.php`)

---

## Ringkasan Fase

| Fase | Nama Fase | Target Utama | Estimasi |
| ---- | --------- | ------------ | -------- |
| 0 | Setup Lingkungan Docker, Repo, & Design Tokens | Docker jalan di `localhost:8080`, WP terinstall, token desain tercatat | 30 mnt |
| 1 | Kerangka Dasar Tema WordPress | Tema `Fresh Consultant` aktif tanpa warning/error | 30 mnt |
| 2 | Header & Footer Global | Header 2 mode & footer sesuai desain tampil di semua halaman | 45 mnt |
| 3 | Model Data: CPT, Taxonomy, Meta Box, & Data Dummy | CPT `pelatihan` & `pendaftaran` siap dengan 12+ data dummy | 45 mnt |
| 4 | Halaman Program Pelatihan (`Design1.1.png`) | Hero, pencarian, 5 filter, 2 seksi, kartu & pagination via `WP_Query` | 60 mnt |
| 4b | Halaman Detail Pelatihan (`Design1.2.png`) | Template `single-pelatihan.php` terhubung dari kartu | 45 mnt |
| 5 | Form Pendaftaran 3 Langkah & AJAX (`Design1.3.png`) | Stepper 3 langkah, validasi JS & PHP, simpan ke CPT (+ Mailpit) | 90 mnt |
| 6 | Responsivitas & Polish Interaksi | Rapi di `375px`, `768px`, `1280px` + animasi halus | 45 mnt |
| 7 | Audit Kualitas, Dokumentasi, & Uji Install dari Nol | Kode bersih, `README.md` & `AI-LOG.md` lengkap, uji `down -v` sukses | 30 mnt |

---

## Acuan Visual Desain (Target Kemiripan 80–90%)

- **Palet Warna:**
  - Navy gelap (footer, panel kiri pendaftaran, overlay hero, header tabel jadwal): `#081833` / `#0A1D3D`
  - Biru utama / CTA (`Hubungi Kami`, `Cari Pelatihan`, `Selanjutnya`, badge `Online`, pagination aktif): `#15479C` – `#1D4ED8`
  - Latar seksi sekunder (seksi *Non Sertifikasi*, info bar detail, banner sertifikat): `#EFF4FB` / `#F3F7FC`
  - Hijau progress bar langkah aktif (halaman Pendaftaran): `#16A34A`
  - Teks utama gelap: `#111827` / `#1E293B`
  - Teks sekunder/muted: `#6B7280`
  - Garis batas & input pill: `#E5E7EB`
- **Tipografi:**
  - Font UI: `Plus Jakarta Sans` atau `Inter`
  - Gaya logo: Wordmark serif *FRESH CONSULTANT* (putih untuk header transparan/footer, biru untuk header solid)
- **Perbaikan Typo dari Desain:**
  - `"Lengkapi date"` → `"Lengkapi data"`
  - `"Masukan"` → `"Masukkan"`
  - `"peruhaaan"` → `"perusahaan"`

---

## Fase 0 — Setup Lingkungan Docker, Repo, & Design Tokens

**Target:** WordPress berjalan stabil di Docker Compose dan struktur dasar repositori siap sebelum kode tema ditulis.

### File yang Disiapkan
- `docker-compose.yml` (WordPress, MySQL 8, phpMyAdmin, Mailpit)
- `.env.example` dan `.env` (lokal saja, tidak di-commit)
- `.gitignore` (mengabaikan `.env`, log, `node_modules`, file OS sementara)
- `AI-LOG.md`

### Rincian Pekerjaan
1. Inisialisasi repositori Git dan buat `.gitignore`, `.env.example`, `.env`, dan `docker-compose.yml`.
2. Jalankan `docker compose up -d` dan pantau `docker compose logs -f wordpress`.
3. Buka `http://localhost:8080` dan selesaikan wizard instalasi WordPress.
4. Atur **Settings > Permalinks** ke **Post name**.
5. Siapkan aset gambar/logo/ikon (atau placeholder sesuai kebutuhan) yang akan dipakai di `fresh-consultant/assets/img/`.

### Kriteria Selesai
- [ ] `http://localhost:8080` dapat diakses dan login wp-admin berhasil.
- [ ] `http://localhost:8081` (phpMyAdmin) dan `http://localhost:8025` (Mailpit) berjalan.
- [ ] Folder `fresh-consultant/` ter-mount ke `/var/www/html/wp-content/themes/fresh-consultant`.

**Saran commit:** `chore: setup docker compose, env example, dan gitignore`

---

## Fase 1 — Kerangka Dasar Tema WordPress

**Target:** Tema custom `Fresh Consultant` terdeteksi oleh WordPress dan dapat diaktifkan tanpa PHP warning/notice.

### File yang Dibuat (`fresh-consultant/`)
- `style.css` (header metadata tema + variabel CSS `:root`)
- `functions.php` (setup tema, `register_nav_menus`, enqueue CSS/JS, `require_once` modul `inc/*`)
- `header.php` (struktur `<head>`, `wp_head()`, `wp_body_open()`)
- `footer.php` (`wp_footer()`, penutup HTML)
- `index.php` (template fallback WordPress)
- `assets/css/main.css`
- `assets/css/responsive.css`
- `assets/js/main.js`

### Rincian Pekerjaan
1. Tulis header tema standar WordPress di `style.css` serta CSS custom properties untuk warna, font, radius, dan container (`max-width: 1200px` / `1240px`).
2. Daftarkan `add_theme_support()` (`title-tag`, `post-thumbnails`, `html5`, `custom-logo`) dan menu navigasi di `functions.php`.
3. Enqueue Google Fonts (`Plus Jakarta Sans` / `Inter`), `style.css`, `assets/css/main.css`, `assets/css/responsive.css`, dan `assets/js/main.js`.

### Kriteria Selesai
- [ ] Tema **Fresh Consultant** muncul di **Appearance > Themes** dan aktif tanpa error pada `WP_DEBUG`.
- [ ] Aset CSS dan JS termuat dengan status HTTP 200 di DevTools Network.

**Saran commit:** `feat: kerangka dasar tema fresh-consultant`

---

## Fase 2 — Header & Footer Global

**Target:** Header dan footer tampil konsisten di seluruh halaman sesuai desain.

### File yang Dikerjakan
- `fresh-consultant/header.php`
- `fresh-consultant/footer.php`
- `fresh-consultant/assets/css/main.css`
- `fresh-consultant/assets/js/main.js`

### Rincian Pekerjaan
1. **Header 2 Variasi:**
   - **Mode transparan/overlay** pada template **Program Pelatihan** (`Design1.1.png`) dengan logo dan teks putih di atas hero.
   - **Mode putih solid** pada template **Detail Pelatihan** (`Design1.2.png`) dan **Pendaftaran** (`Design1.3.png`) dengan logo biru dan teks gelap.
   - Komponen: Logo kiri, menu `wp_nav_menu` (`Beranda`, `Tentang Kami`, `Pelatihan` dengan ikon dropdown, `Artikel`, `Aktivitas`, `Kontak`), tombol ikon pencarian bulat, tombol pill `Hubungi Kami`, dan tombol hamburger mobile.
2. **Footer Navy Gelap:**
   - **Kolom Kiri:** Logo putih, judul `PT FRESH GALANG MANDIRI`, garis pemisah tipis, alamat Yogyakarta, bagian `Terdaftar di` (badge `ALPK3 INDONESIA`) dan `Tersertifikasi` (2 badge `ISO`).
   - **Kolom Tengah:** Judul `Navigasi` dan daftar link (`Beranda`, `Tentang Kami`, `Kontak`, `Artikel`, `Aktivitas`).
   - **Kolom Kanan:** Judul `Butuh bantuan?`, kontak telepon `(0274) 422-1986`, email `fresh_consultant@yahoo.com` dengan ikon bulat biru.
   - **Bar Bawah:** Garis pemisah tipis, teks `Copyright 2026. PT FRESH GALANG MANDIRI` di kiri, dan 5 ikon bulat biru sosial media (LinkedIn, Instagram, Facebook, YouTube, TikTok) di kanan.

### Kriteria Selesai
- [ ] Header transparan aktif hanya di halaman Program Pelatihan; halaman lain memakai header putih solid.
- [ ] Dropdown menu dan toggle navigasi mobile berjalan lancar.
- [ ] Seluruh link dan teks di footer rapi dan ter-escape dengan benar.

**Saran commit:** `feat: header dua mode dan footer global sesuai desain`

---

## Fase 3 — Model Data: CPT, Taxonomy, Meta Box, & Data Dummy

**Target:** Semua data pelatihan dan pendaftaran tersimpan terstruktur di WordPress admin tanpa plugin tambahan.

### File yang Dibuat
- `fresh-consultant/inc/cpt-pelatihan.php`
- `fresh-consultant/inc/cpt-pendaftaran.php`
- Hubungkan keduanya di `fresh-consultant/functions.php`

### Rincian Pekerjaan
1. **CPT `pelatihan`:**
   - `public => true`, `has_archive => true`, `rewrite => ['slug' => 'pelatihan']`, `supports => ['title', 'editor', 'thumbnail']`.
   - **Taxonomies:**
     - `jenis_sertifikasi` (*Sertifikasi*, *Non Sertifikasi*)
     - `kategori_pelatihan` (mis. *K3 & Safety*)
     - `metode_pelatihan` (*Online*, *Tatap Muka (Offline)*)
     - `lokasi_pelatihan` (mis. *Yogyakarta*, *Jakarta*, *Online*)
   - **Meta Box Pelatihan** (dengan nonce & sanitasi):
     - `tanggal_pelatihan` (teks tampilan, mis. `12 September 2026` / `2 - 4 September 2026`) + `tanggal_mulai` (`YYYY-MM-DD` untuk sorting)
     - `info_sertifikat` (teks banner info sertifikat di halaman detail)
     - `modul_kurikulum` (grup modul + daftar item pelajaran untuk accordion `Modul yang Dipelajari`)
     - `persyaratan_peserta` (daftar poin per baris)
     - `fasilitas_pelatihan` (daftar poin per baris)
     - `training_method` (daftar poin per baris)
     - `jadwal_tersedia` (daftar jadwal: `Tanggal`, `Tempat`, `Kota`)
2. **CPT `pendaftaran`:**
   - `public => false`, `show_ui => true` (hanya tampil di wp-admin) untuk menyimpan data pengirim form pendaftaran 3 langkah maupun form sidebar detail.
   - Tambah custom admin columns agar penguji mudah melihat Nama Perusahaan, Judul Pelatihan, Metode, PIC, dan Tanggal Submit di tabel wp-admin.
3. **Isi 12+ Data Dummy:**
   - Buat minimal 6–8 pelatihan *Sertifikasi* dan 6–8 pelatihan *Non Sertifikasi* (atau lebih agar pagination 12 item/halaman atau per-page lebih kecil dapat diuji nyata) lengkap dengan gambar, taxonomy, dan meta detail.

### Kriteria Selesai
- [ ] Menu **Pelatihan** dan **Pendaftaran** muncul di wp-admin.
- [ ] Semua taxonomy dan meta box menyimpan dan menampilkan data dengan aman.
- [ ] Minimal 12 data dummy pelatihan tersedia dan URL single post dapat diakses.

**Saran commit:** `feat: cpt pelatihan, taxonomy, meta box, dan cpt pendaftaran`

---

## Fase 4 — Halaman Program Pelatihan (`page-pelatihan.php` — `Design1.1.png`)

**Target:** Halaman katalog Program Pelatihan berfungsi penuh untuk pencarian, filter, 2 seksi terpisah, dan pagination.

### File yang Dibuat / Diubah
- `fresh-consultant/page-pelatihan.php` *(Template Name: Program Pelatihan)*
- `fresh-consultant/template-parts/card-pelatihan.php`
- `fresh-consultant/template-parts/pagination.php`
- `fresh-consultant/assets/css/main.css`

### Rincian Pekerjaan
1. **Hero Banner:** Foto latar + overlay navy gelap, garis vertikal biru + teks `Program Pelatihan`, judul H1 `Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional`.
2. **Bilah Pencarian & Filter (`GET` form):**
   - Input pill `Cari pelatihan atau kompetensi...` + tombol `Cari Pelatihan`.
   - 5 dropdown pill: `Kategori`, `Metode`, `Sertifikasi`, `Lokasi`, `Urutkan` (Terbaru / Tanggal Terdekat / A–Z).
3. **Seksi `Sertifikasi` (latar putih) & Seksi `Non Sertifikasi` (latar biru muda `#EFF4FB` dengan aksen lengkung):**
   - Gunakan `WP_Query` terpisah per seksi dengan `tax_query` + `s` (search) + `orderby`/`meta_key` sesuai filter aktif.
   - Grid 3 kolom kartu horizontal (`card-pelatihan.php`): thumbnail kotak kiri dengan badge biru di pojok kiri atas, kanan berisi judul (taut ke `get_permalink()`), `Kategori | Lokasi`, ikon kalender + tanggal.
   - Pagination bulat (`< 1 2 3 4 5 >`) menggunakan query arg terpisah per seksi (mis. `pg_sertif` dan `pg_non_sertif`) agar pagination satu seksi tidak mengganggu seksi lainnya.

### Kriteria Selesai
- [ ] Pencarian kata kunci dan 5 filter dropdown memfilter hasil query dengan tepat.
- [ ] Seksi Sertifikasi dan Non Sertifikasi tampil terpisah dengan pagination masing-masing.
- [ ] Klik kartu mengarahkan ke halaman detail pelatihan (`single-pelatihan.php`).

**Saran commit:** `feat: template halaman program pelatihan dengan filter dan pagination`

---

## Fase 4b — Halaman Detail Pelatihan (`single-pelatihan.php` — `Design1.2.png`)

**Target:** Halaman detail menampilkan seluruh informasi pelatihan, modul interaktif, jadwal, dan form pendaftaran cepat sesuai `Design1.2.png`.

### File yang Dibuat / Diubah
- `fresh-consultant/single-pelatihan.php`
- `fresh-consultant/assets/css/main.css`
- `fresh-consultant/assets/js/main.js`

### Rincian Pekerjaan
1. **Header Detail:** Judul H1 pelatihan, banner biru info sertifikat dengan ikon centang, tombol `Daftar Pelatihan Sekarang`, dan foto kanan membulat.
2. **Info Bar 3 Kolom:** Ikon + label `Tanggal`, `Metode`, `Lokasi`.
3. **Tab Navigasi Seksi:** `Overview`, `Kurikulum`, `Persyaratan`, `Fasilitas`, `Training Method`, `Jadwal` (smooth scroll ke anchor + active state biru).
4. **Konten Utama (Kolom Kiri):**
   - `Tentang Pelatihan` (`the_content()`).
   - `Modul yang Dipelajari` (accordion per kelompok modul, bisa buka/tutup dengan item berikon centang).
   - Seksi `Persyaratan Peserta`, `Fasilitas`, dan `Training Method` (daftar kotak ringan berikon centang).
   - Tabel `Jadwal Pelatihan Tersedia` (header navy gelap `Tanggal | Tempat | Kota`).
5. **Sidebar Sticky (Kolom Kanan):**
   - Kartu form pendaftaran cepat (`Nama Lengkap *`, `Nama Perusahaan *`, `Email *`, `No Hp *`, `Judul Pelatihan *` terisi otomatis, `Pesan *`, tombol `Daftar Pelatihan Sekarang`) terhubung via AJAX ke CPT `pendaftaran`.
6. **Rekomendasi Bawah:** Seksi `Pelatihan yang Mungkin Anda Butuhkan` (grid 3 kartu menggunakan `template-parts/card-pelatihan.php`).

### Kriteria Selesai
- [ ] Seluruh seksi dan meta tampil rapi sesuai `Design1.2.png`.
- [ ] Tab navigasi & accordion modul berfungsi interaktif.
- [ ] Form sidebar berhasil menyimpan data ke CPT `pendaftaran` via AJAX dan menampilkan notifikasi.

**Saran commit:** `feat: template single-pelatihan sesuai design 1.2`

---

## Fase 5 — Form Pendaftaran 3 Langkah & AJAX (`page-pendaftaran.php` — `Design1.3.png`)

**Target:** Form pendaftaran bertahap 3 langkah berjalan mulus dengan validasi client-side/server-side dan penyimpanan ke CPT (+ Mailpit opsional).

### File yang Dibuat
- `fresh-consultant/page-pendaftaran.php` *(Template Name: Pendaftaran)*
- `fresh-consultant/assets/js/form-stepper.js`
- `fresh-consultant/inc/ajax-form.php`

### Rincian Pekerjaan
1. **Layout Kartu Split 2 Panel (`Design1.3.png`):**
   - **Panel Kiri (navy gelap + lengkungan dekoratif):** Judul `Pendaftaran Pelatihan`, subjudul `Lengkapi data secara bertahap`, dan foto pekerja K3 berhelm putih.
   - **Panel Kanan (putih):** Judul `Daftarkan kebutuhan pelatihan Anda`, progress bar 3 segmen (segmen aktif hijau `#16A34A`), label `Langkah X dari 3` di kiri dan nama langkah berikutnya di kanan.
2. **3 Langkah Form:**
   - **Langkah 1 — Informasi Pelatihan:** `Judul Pelatihan` *(opsional auto-fill dari query `?pelatihan=`) *, `Jumlah Peserta`, `Nama Perusahaan *`, tombol `Selanjutnya >`.
   - **Langkah 2 — Kebutuhan Pelatihan:** `Metode` (Online / Offline), `Lokasi`, `Rencana Tanggal`, `Catatan Kebutuhan`, tombol `Kembali` & `Selanjutnya >`.
   - **Langkah 3 — Data Kontak:** `Nama PIC *`, `Email *`, `Telepon *`, tombol `Kembali` & `Kirim Pendaftaran`.
3. **Validasi & Handler AJAX (`inc/ajax-form.php`):**
   - Client-side (`form-stepper.js`): validasi wajib isi per langkah, validasi email, jumlah peserta angka ≥ 1, pesan error per field, state loading saat submit.
   - Server-side (`wp_ajax_` & `wp_ajax_nopriv_`): `check_ajax_referer`, `sanitize_text_field`, `sanitize_email`, `sanitize_textarea_field`, `absint`, simpan ke CPT `pendaftaran`, dan opsional arahkan `wp_mail()` ke `mailpit:1025` melalui `phpmailer_init`.
   - Tampilkan notifikasi sukses/gagal (banner atau toast).

### Kriteria Selesai
- [ ] Navigasi `Selanjutnya` / `Kembali` dan validasi tiap langkah berjalan tanpa reload halaman.
- [ ] Data pendaftaran tersimpan sebagai post baru di CPT `pendaftaran` (dan email muncul di Mailpit `http://localhost:8025` bila diaktifkan).
- [ ] Pesan sukses dan error tampil jelas.

**Saran commit:** `feat: form pendaftaran 3 langkah dengan validasi dan ajax`

---

## Fase 6 — Responsivitas (`375px`, `768px`, `1280px`) & Polish Interaksi

**Target:** Seluruh halaman nyaman digunakan di desktop, tablet, dan mobile tanpa overflow horizontal, disertai transisi yang halus.

### File yang Disempurnakan
- `fresh-consultant/assets/css/responsive.css`
- `fresh-consultant/assets/css/main.css`
- `fresh-consultant/assets/js/main.js`
- `fresh-consultant/assets/js/form-stepper.js`

### Rincian Pekerjaan
1. **Uji dan perbaiki breakpoint:**
   - `1280px` (Desktop): jarak, ukuran font, proporsi grid 3 kolom, dan sticky sidebar sejajar desain.
   - `768px` (Tablet): grid kartu menjadi 2 kolom, layout detail pelatihan 1 kolom rapi, kartu form pendaftaran tetap proporsional.
   - `375px` (Mobile): grid kartu 1 kolom, bar filter dropdown wrap/scrollable rapi, tab detail scrollable horizontal tanpa merusak lebar halaman, tabel jadwal responsif, panel kiri form pendaftaran tersusun vertikal rapi, drawer/menu mobile berfungsi.
2. **Polish Animasi:**
   - Transisi halus saat berpindah langkah stepper, buka-tutup accordion modul, hover kartu, dan reveal elemen ringan saat scroll (`IntersectionObserver`).

### Kriteria Selesai
- [ ] Tidak ada horizontal scroll (`scrollWidth <= clientWidth`) pada viewport `375px`, `768px`, dan `1280px`.
- [ ] Semua animasi dan transisi terasa ringan dan tidak mengganggu aksesibilitas.

**Saran commit:** `style: responsivitas mobile-tablet-desktop dan animasi transisi`

---

## Fase 7 — Audit Kualitas, Dokumentasi, & Uji Install dari Nol

**Target:** Seluruh checklist di `PLAN.md` terpenuhi dan repositori siap dijalankan penguji dengan satu perintah Docker.

### File yang Dilengkapi / Diperiksa
- `README.md`
- `AI-LOG.md`
- Seluruh file di `fresh-consultant/`

### Rincian Pekerjaan
1. **Audit Keamanan & Kebersihan Kode:**
   - Pastikan semua output PHP di-escape (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`).
   - Pastikan semua input disanitasi dan seluruh endpoint AJAX/meta box dilindungi nonce.
   - Hapus file sisa, komentar debug, atau `console.log` yang tidak diperlukan; pastikan `.env` tidak masuk ke Git.
2. **Dokumentasi:**
   - Lengkapi `README.md` sesuai kerangka di `PLAN.md` (prasyarat, cara install Docker & manual, daftar fitur, asumsi & koreksi desain, catatan Mailpit, serta bagian penggunaan AI).
   - Rapikan catatan per tahap di `AI-LOG.md`.
3. **Uji Bersih dari Nol:**
   - Jalankan `docker compose down -v`.
   - Jalankan ulang `docker compose up -d` dan ikuti langkah di `README.md` dari awal hingga semua halaman, filter, detail, dan form 3 langkah terverifikasi berfungsi.

### Kriteria Selesai
- [ ] Seluruh item pada **Checklist akhir** di [PLAN.md](PLAN.md) tercentang.
- [ ] Uji install bersih dari nol berhasil tanpa langkah tersembunyi atau plugin tambahan.

**Saran commit:** `docs: lengkapi README, AI-LOG, dan verifikasi install bersih`
