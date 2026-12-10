# Fresh Consultant — Tema WordPress

Tema WordPress custom (murni tema tanpa plugin tambahan) untuk website pelatihan K3 **Fresh Consultant** (PT Fresh Galang Mandiri), dibangun dengan PHP, CSS (Grid/Flexbox), dan JavaScript vanilla di lingkungan Docker Compose.

Diuji pada **WordPress 7.2**, **PHP 8.3.37**, **MySQL 8.0.46**, **Docker 29.8.0**, dan **Docker Compose v5.5.1**.

---

## Tampilan

| Program Pelatihan (Desktop) | Detail Pelatihan (Desktop) |
| --- | --- |
| ![Program Pelatihan Desktop](docs/screenshots/program.png) | ![Detail Pelatihan Desktop](docs/screenshots/detail.png) |

| Pendaftaran 3 Langkah (Desktop) | Program Pelatihan (Mobile 375px) |
| --- | --- |
| ![Pendaftaran Pelatihan Desktop](docs/screenshots/pendaftaran.png) | ![Tampilan Mobile 375px](docs/screenshots/mobile.png) |

---

## Struktur Folder

```text
fresh-consultant-test-wp/
├── docker-compose.yml              # WordPress, MySQL 8, phpMyAdmin, Mailpit
├── .env.example                    # Contoh variabel environment database
├── .gitignore                      # Mengabaikan .env, log, file sementara
├── README.md
├── docs/
│   ├── PLAN.md                     # Pedoman & checklist pengerjaan
│   ├── FASE-PENGERJAAN.md          # Rincian fase 0 sampai 7
│   ├── AI-LOG.md                   # Log penggunaan AI per fase
│   ├── Design1.1.png               # Mockup Program Pelatihan
│   ├── Design1.2.png               # Mockup Detail Pelatihan
│   ├── Design1.3.png               # Mockup Pendaftaran Pelatihan
│   └── screenshots/                # Hasil tangkapan layar implementasi
└── fresh-consultant/               # Folder tema (di-mount ke wp-content/themes/)
    ├── style.css                   # Header tema + variabel CSS :root
    ├── functions.php               # Setup tema, enqueue aset, loader modul
    ├── header.php / footer.php     # Header 2 mode & footer global
    ├── page-pelatihan.php          # Template Program Pelatihan
    ├── single-pelatihan.php        # Template Detail Pelatihan
    ├── page-pendaftaran.php        # Template Form Pendaftaran 3 Langkah
    ├── inc/                        # CPT pelatihan, CPT pendaftaran, handler AJAX
    ├── template-parts/             # card-pelatihan.php & pagination.php
    └── assets/                     # css/, js/, img/ (.webp & .svg)
```

---

## Cara Install (Docker)

### Prasyarat
- Docker dan Docker Compose (diuji pada Docker `29.8.0` / Compose `v5.5.1`)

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
3. Jalankan seluruh layanan Docker:
   ```bash
   docker compose up -d
   ```
4. Buka `http://localhost:8080` dan selesaikan wizard instalasi WordPress.
5. Di wp-admin, ubah struktur permalink ke **Post name** pada **Settings > Permalinks**, lalu klik **Save Changes**.
6. Buka **Appearance > Themes**, lalu aktifkan tema **Fresh Consultant**.
7. Buat 2 halaman baru di **Pages > Add New**:
   - **Program Pelatihan** → pilih Template **Program Pelatihan** *(opsional: atur sebagai Homepage di **Settings > Reading > A static page**)*.
   - **Pendaftaran** → pilih Template **Pendaftaran**.
8. Tambahkan data di menu **Pelatihan**, atau klik tombol **"Isi 16 Data Dummy Pelatihan"** pada banner notifikasi di halaman **Pelatihan** wp-admin untuk langsung mengisi 16 data uji.
9. Layanan pendukung:
   - **phpMyAdmin:** `http://localhost:8081`
   - **Mailpit (penangkap email uji):** `http://localhost:8025`

---

## Cara Install Manual (Tanpa Docker)

- **Persyaratan minimum:** **WordPress 6.0+** dan **PHP 8.0+** (sesuai header `style.css`; diuji pada WordPress 7.2 dan PHP 8.3.37).
- Salin folder `fresh-consultant/` ke `wp-content/themes/` pada instalasi WordPress Anda.
- Aktifkan tema **Fresh Consultant**, atur **Settings > Permalinks > Post name**, buat halaman dengan template **Program Pelatihan** dan **Pendaftaran**, lalu isi data di menu **Pelatihan**.
- Data pendaftaran tetap tersimpan aman di menu **Pendaftaran** wp-admin; pengiriman email `wp_mail()` hanya aktif bila server lokal/hosting memiliki layanan SMTP.

---

## Cara Menguji

1. **Program Pelatihan:** Cari kata kunci `"K3"`, pilih dropdown filter (`Kategori`, `Metode`, `Sertifikasi`, `Lokasi`, `Urutkan`), cek pill filter aktif berwarna biru, uji pagination independen di seksi **Sertifikasi** dan **Non Sertifikasi**, lalu klik **Reset**.
2. **Detail Pelatihan:** Klik salah satu kartu pelatihan, uji tab anchor sticky (`Overview` s/d `Jadwal`), buka-tutup accordion `Modul yang Dipelajari`, periksa tabel jadwal & 3 kartu rekomendasi di bawah, lalu coba kirim lewat form sticky di sidebar.
3. **Form 3 Langkah:** Buka halaman **Pendaftaran**, klik **Selanjutnya** saat field wajib kosong untuk memicu validasi per field, lalu lengkapi Langkah 1–3 dan kirim hingga muncul notifikasi sukses.
4. **Hasil Form:** Cek **wp-admin > Pendaftaran** (data dari form 3 langkah maupun form cepat sidebar sama-sama tersimpan sebagai CPT `pendaftaran`) dan buka `http://localhost:8025` untuk melihat email notifikasi yang tertangkap Mailpit.
5. **Tampilan Mobile (`375px`):** Buka DevTools lebar `375px` — cek header drawer mobile + search bar saling menutup, search 1 baris + tombol ikon `44×44px`, filter pill geser horizontal dengan fade kanan, dan tabel jadwal berubah menjadi kartu berlabel.

---

## Fitur

- **Header 2 Mode & Footer Global:** Header transparan di atas hero pada template **Program Pelatihan** dan header putih solid pada halaman lainnya; mendukung `wp_nav_menu` dengan fallback menu otomatis dan footer perusahaan lengkap.
- **CPT `pelatihan` & 4 Taxonomy:** `jenis_sertifikasi`, `kategori_pelatihan`, `metode_pelatihan`, dan `lokasi_pelatihan`, disertai meta box informasi kartu, sertifikat, kurikulum, persyaratan, fasilitas, metode, jadwal, serta seeder 16 data dummy.
- **Katalog Program Pelatihan:** Pencarian kata kunci, 5 filter dropdown, ringkasan jumlah hasil, dan 2 `WP_Query` terpisah dengan pagination independen (`pg_sertif` & `pg_non_sertif`).
- **Detail Pelatihan (`single-pelatihan.php`):** Tab navigasi sticky dengan scroll-spy, accordion kurikulum, tabel jadwal responsif, 3 kartu pelatihan terkait (`post__not_in`), serta form cepat sidebar.
- **Pendaftaran 3 Langkah & Form Sidebar Terintegrasi:** Keduanya mengirim payload melalui handler AJAX yang sama (`fc_handle_ajax_pendaftaran` di `inc/ajax-form.php`), dibedakan lewat field `sumber_form` (`Form 3 Langkah` atau `Form Detail Pelatihan`), lalu disimpan ke CPT internal `pendaftaran` dan diteruskan secara opsional ke Mailpit via `phpmailer_init`.

---

## Keamanan

- **Proteksi Nonce:** Endpoint AJAX dilindungi `wp_create_nonce( 'fc_pendaftaran_nonce' )` + `check_ajax_referer()`, meta box memakai `wp_nonce_field()` + `wp_verify_nonce()`, dan seeder dummy admin memakai `wp_nonce_url()` + `check_admin_referer()`.
- **Sanitasi Input:** Seluruh masukan `$_POST` dan `$_GET` dibersihkan memakai `wp_unslash()`, `sanitize_text_field()`, `sanitize_email()`, `sanitize_textarea_field()`, `absint()`, `sanitize_title()`, dan `sanitize_key()`.
- **Validasi Ulang Server-Side:** Validasi client-side di JS tetap diverifikasi ulang di `inc/ajax-form.php` (field wajib, format `is_email()`, dan jumlah peserta `>= 1`), mengembalikan respons JSON HTTP `403` atau `422` bila tidak valid.
- **Escaping Output & Hak Akses:** Seluruh keluaran template di-escape memakai `esc_html()`, `esc_attr()`, `esc_url()`, dan `esc_textarea()`, serta aksi admin diperiksa dengan `current_user_can()`.

---

## Optimasi Gambar & Performa

- **Format Modern:** Foto hero, kartu, dan pendaftaran dikonversi ke `.webp`, sedangkan logo dan badge footer memakai `.svg` ringan (~1–10 KB) agar ukuran aset kecil dan tetap tajam di layar kepadatan tinggi.
- **Stabilisasi Tata Letak & Lazy Loading:** Gambar kartu, badge footer, dan logo memakai dimensi eksplisit (`width`/`height` atau ukuran CSS tetap) serta `loading="lazy"` pada gambar di luar viewport awal.
- **Tanpa Beban Eksternal:** Tidak memakai plugin WordPress, framework CSS, atau library JS pihak ketiga; hanya Google Fonts (`Plus Jakarta Sans`) dengan *cache-busting* lewat konstanta `FC_THEME_VERSION`.
- **Skor Lighthouse:** Belum diukur secara formal pada rilis ini.

---

## Troubleshooting

- **Port `8080`, `8081`, atau `8025` sudah terpakai:** Ubah pemetaan port sisi host di [docker-compose.yml](docker-compose.yml) (misalnya `"8090:80"`), lalu jalankan ulang `docker compose up -d`.
- **Halaman detail pelatihan error `404`:** Masuk ke **wp-admin > Settings > Permalinks**, pilih **Post name**, lalu klik **Save Changes** untuk me-refresh aturan rewrite.
- **Ingin mengulang instalasi dari nol:** Jalankan `docker compose down -v` (menghapus volume database & WordPress) lalu `docker compose up -d`.

---

## Batasan dan yang Belum Dikerjakan

- Halaman menu di luar 3 mockup desain (*Beranda*, *Tentang Kami*, *Artikel*, *Aktivitas*, *Kontak*) belum dibuat dan bertaut ke `#`, halaman awal, atau bagian kontak footer.
- Pengiriman email notifikasi dikonfigurasi khusus untuk uji coba lokal melalui **Mailpit** (`mailpit:1025`), belum terhubung ke SMTP server produksi.
- Belum tersedia automated test suite (PHPUnit/Playwright) dan belum dilakukan pengukuran skor Lighthouse; verifikasi dilakukan via `php -l`, uji endpoint HTTP/AJAX, pengecekan horizontal overflow headless Chrome (`1280px`, `768px`, `375px`), dan review manual di browser.

---

## Kredit Aset

- Foto hero, foto kartu pelatihan, foto pekerja K3 pada halaman pendaftaran, logo **Fresh Consultant**, serta badge **ALPK3 INDONESIA**, **ISO 9001:2015**, dan **ISO 45001:2018** bersumber dari file aset desain tes yang diberikan (`docs/Design1.1.png`, `docs/Design1.2.png`, `docs/Design1.3.png`).
- Seluruh ikon antarmuka (ikon cari, kalender, lokasi, centang, panah, dan media sosial footer) ditulis sebagai SVG inline kustom di dalam tema tanpa library ikon pihak ketiga.

---

## Penggunaan AI

Proses pengerjaan menggunakan **Antigravity (model Gemini)** secara bertahap mengikuti rencana pada [docs/PLAN.md](docs/PLAN.md) dan [docs/FASE-PENGERJAAN.md](docs/FASE-PENGERJAAN.md): setiap fase diminta terpisah, hasilnya dibaca, dijalankan di Docker, dan diperiksa langsung di browser sebelum di-commit. Catatan lengkap tiap fase tersedia di [docs/AI-LOG.md](docs/AI-LOG.md).

### Dibantu AI (per komponen)
- **Lingkungan & repo:** Draft `docker-compose.yml` (termasuk `healthcheck` MySQL), `.env.example`, `.gitignore`, dan struktur awal tema (`style.css`, `functions.php`, `index.php`).
- **Header & footer global:** Struktur `header.php` 2 mode, `footer.php` 3 kolom, fallback menu WordPress, serta toggle mobile drawer dan search bar di `main.js`.
- **Data & backend:** Registrasi CPT `pelatihan`, 4 taxonomy, meta box ber-nonce, seeder 16 data dummy (`inc/cpt-pelatihan.php`), CPT `pendaftaran` (`inc/cpt-pendaftaran.php`), dan handler AJAX + integrasi Mailpit (`inc/ajax-form.php`).
- **Template halaman & responsivitas:** `page-pelatihan.php` (`WP_Query` 2 seksi + pagination independen), `single-pelatihan.php` (accordion, scroll-spy, form sidebar), `page-pendaftaran.php` + `form-stepper.js` (form 3 langkah), serta aturan responsif `1280px`/`768px`/`375px`.

### Saya Kerjakan / Temukan Sendiri
- Meninjau langsung file desain dan mengoreksi rencana di `docs/PLAN.md` bahwa `Design1.2.png` adalah halaman **Detail Pelatihan** (bukan duplikat form pendaftaran).
- Menghapus kondisi `is_post_type_archive( 'pelatihan' )` pada `fc_is_transparent_header()` di `functions.php` agar halaman arsip `/pelatihan/` tidak memakai header transparan berteks putih di atas latar putih.
- Menyiapkan dan mengonversi aset logo SVG (`logo-fresh-consultant-dark.svg`, `logo-fresh-consultant-white.svg`), badge SVG footer, serta gambar `.webp` agar sesuai dengan ketiga desain.

### Ditemukan oleh Saya, Diperbaiki dengan Bantuan AI
- **Tombol desktop kosong (`Cari Pelatihan`):** Ditemukan di screenshot desktop karena `screen-reader-text` menempel permanen di HTML; diperbaiki menjadi `<span class="btn-label">` yang hanya disembunyikan di `@media (max-width: 767px)`.
- **UX filter mobile & drawer menu:** Ditemukan di preview `375px` bahwa filter bertumpuk terlalu tinggi, menu mobile tampil mendatar karena `fc_primary_nav_fallback()` meng-hardcode `fc-nav-list`, serta search bar & menu drawer terbuka bertumpuk; diperbaiki menjadi bar geser horizontal (`mask-image`), menu vertikal yang saling menutup, dan tombol cari `44×44px`.
- **Detail halaman & pendaftaran:** Ditemukan tautan tambahan di luar desain pada sidebar `single-pelatihan.php`, tabel jadwal mobile yang terhimpit, alignment ikon centang, panah spinner input `Jumlah Peserta`, notifikasi submit tampil ganda (banner inline + toast) yang kemudian disatukan menjadi pop-up modal tunggal untuk sukses/gagal, sudut kotak badge ISO terpotong `scale(1.45)`, serta warna monokrom `badge-alpk3-indonesia.svg`; seluruhnya disesuaikan ke desain target.
- **Email uji di Docker:** Ditemukan saat pengujian AJAX bahwa `wp_mail()` gagal karena alamat `From` bawaan `wordpress@localhost` ditolak PHPMailer; diperbaiki dengan filter `wp_mail_from` & `wp_mail_from_name`.

### Yang Saya Pahami dan Bisa Jelaskan
- **Alur AJAX pendaftaran:** Baik form 3 langkah (`form-stepper.js`) maupun form cepat sidebar (`main.js`) mengirim `FormData` dengan `action=fc_submit_pendaftaran` dan `nonce` ke `admin-ajax.php`. Di `inc/ajax-form.php`, `check_ajax_referer()` memvalidasi nonce (`403` jika gagal), seluruh field disanitasi dan divalidasi ulang (`422` jika tidak valid), data utama disimpan sebagai post CPT `pendaftaran` beserta post meta-nya, notifikasi email dikirim ke Mailpit lewat `phpmailer_init`, lalu server mengembalikan JSON sukses/gagal ke UI.
- **Query katalog & pagination terpisah:** `page-pelatihan.php` membangun argumen `WP_Query` secara dinamis dengan `tax_query` (`AND`) untuk taxonomy `jenis_sertifikasi`, `kategori_pelatihan`, `metode_pelatihan`, dan `lokasi_pelatihan`, ditambah parameter `s` untuk pencarian dan `orderby` (termasuk `meta_value` pada `_fc_tanggal_mulai`). Seksi *Sertifikasi* dan *Non Sertifikasi* memakai parameter URL halaman terpisah (`pg_sertif` dan `pg_non_sertif`) melalui `add_query_arg()` sehingga pindah halaman di satu seksi tidak menggeser seksi lainnya.
- **Keterhubungan halaman Detail Pelatihan:** Kartu di `card-pelatihan.php` menaut ke `get_permalink()` yang ditangani `single-pelatihan.php`. Data kurikulum (`## Judul Kelompok`), checklist, dan jadwal (`Tanggal | Tempat | Kota`) dipecah dari meta field oleh helper di `inc/cpt-pelatihan.php`, sedangkan kartu rekomendasi di bawah memakai `WP_Query` dengan `'post__not_in' => array( $post_id )` agar pelatihan yang sedang dibuka tidak muncul kembali.
- **Header 2 mode & sanitasi/escaping:** `fc_is_transparent_header()` menentukan class header (`site-header--transparent` hanya di `page-pelatihan.php`, sisanya `site-header--solid`), dan seluruh data dinamis yang dicetak ke HTML dilindungi `esc_html()`, `esc_attr()`, atau `esc_url()`.
