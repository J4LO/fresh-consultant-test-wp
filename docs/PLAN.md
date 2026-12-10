# PLAN.md — Tema WordPress "Fresh Consultant"

Pedoman pengerjaan tes take home Fullstack Website Developer (PT Arena Wisata Mandiri).
Deadline: **12 Desember 2026**. Estimasi: 4–6 jam.

---

## 1. Ruang lingkup

Mengubah desain (mockup PNG) menjadi **tema WordPress custom** yang berfungsi dan responsif.

**Halaman di desain (3 halaman + header/footer bersama):**

1. **Program Pelatihan** (`Design1_1.png`): hero, pencarian, filter, kartu pelatihan (seksi Sertifikasi dan Non Sertifikasi), pagination.
2. **Detail Pelatihan** (`Design1_2.png`): _isi detail perlu dicek langsung dari file asli sebelum dikerjakan (lihat catatan di bawah)._
3. **Pendaftaran Pelatihan** (`Design1_3.png`): form bertahap, langkah 1 dari 3.
4. **Header dan footer** dipakai di semua halaman.

> **Catatan koreksi:** versi awal dokumen ini menyebut `Design1_2.png` dan `Design1_3.png` identik. Itu keliru: `Design1_2.png` adalah halaman Detail Pelatihan. Halaman Detail **dikerjakan** (`single-pelatihan.php`) agar ketiga desain tercakup. Rincian elemennya diisi setelah file `Design1_2.png` dilihat langsung, jangan ditebak oleh AI.

**Di luar desain (tidak dibuat):** Beranda, Tentang Kami, Artikel, Aktivitas, Kontak. Menu hanya menjadi link biasa (`#` atau halaman kosong).

## 2. Asumsi (catat juga di README)

- Desain hanya menyediakan langkah 1 form. **Langkah 2 dan 3 dirancang sendiri** dengan gaya konsisten.
- Salah ketik di desain diperbaiki di tema: "Lengkapi date" → "Lengkapi data", "Masukan" → "Masukkan", "peruhaaan" → "perusahaan".
- Gambar, logo, dan ikon diambil dari desain atau diganti placeholder bila tidak tersedia.
- Halaman Detail Pelatihan memakai template `single-pelatihan.php` (CPT `pelatihan`). Elemen dan field tambahannya mengikuti `Design1_2.png` (diisi saat eksekusi).
- Kartu di halaman Program Pelatihan menaut ke halaman detail masing-masing.
- Data pelatihan adalah data dummy yang dibuat lewat admin WordPress.

## 3. Stack dan batasan

- WordPress terbaru, PHP, CSS (Grid/Flexbox), JavaScript vanilla.
- **Tanpa plugin** (semua murni tema).
- Font: Inter atau Plus Jakarta Sans (cek di desain, sesuaikan).
- Lingkungan pengembangan: **Docker Compose** (WordPress + MySQL + phpMyAdmin + Mailpit), `WP_DEBUG` aktif. Lihat bagian 4.

## 4. Lingkungan Docker

Repo berisi konfigurasi Docker **dan** tema, sehingga penguji cukup menjalankan satu perintah.

**Layanan:**

| Service      | Fungsi                                   | Port     |
| ------------ | ---------------------------------------- | -------- |
| `wordpress`  | WordPress + Apache, folder tema di-mount | 8080     |
| `db`         | MySQL 8                                  | internal |
| `phpmyadmin` | Cek database (opsional)                  | 8081     |
| `mailpit`    | Menangkap email uji coba (opsional)      | 8025     |

**`docker-compose.yml` (acuan, verifikasi sendiri sebelum dipakai):**

```yaml
services:
  db:
    image: mysql:8.0
    restart: unless-stopped
    environment:
      MYSQL_DATABASE: ${DB_NAME}
      MYSQL_USER: ${DB_USER}
      MYSQL_PASSWORD: ${DB_PASSWORD}
      MYSQL_ROOT_PASSWORD: ${DB_ROOT_PASSWORD}
    volumes:
      - db_data:/var/lib/mysql

  wordpress:
    image: wordpress:latest
    restart: unless-stopped
    depends_on:
      - db
    ports:
      - "8080:80"
    environment:
      WORDPRESS_DB_HOST: db:3306
      WORDPRESS_DB_NAME: ${DB_NAME}
      WORDPRESS_DB_USER: ${DB_USER}
      WORDPRESS_DB_PASSWORD: ${DB_PASSWORD}
      WORDPRESS_DEBUG: 1
      WORDPRESS_CONFIG_EXTRA: |
        define('WP_DEBUG_LOG', true);
        define('WP_DEBUG_DISPLAY', true);
    volumes:
      - wp_data:/var/www/html
      - ./fresh-consultant:/var/www/html/wp-content/themes/fresh-consultant

  phpmyadmin:
    image: phpmyadmin:latest
    depends_on:
      - db
    ports:
      - "8081:80"
    environment:
      PMA_HOST: db

  mailpit:
    image: axllent/mailpit:latest
    ports:
      - "8025:8025"

volumes:
  db_data:
  wp_data:
```

**`.env.example`** (salin menjadi `.env`, jangan commit `.env`):

```
DB_NAME=wordpress
DB_USER=wp_user
DB_PASSWORD=wp_pass
DB_ROOT_PASSWORD=root_pass
```

**Perintah penting:**

```
docker compose up -d          # jalankan
docker compose logs -f wordpress   # lihat log
docker compose down           # hentikan (data tetap)
docker compose down -v        # hentikan + hapus data (tes install dari nol)
```

**Catatan Docker:**

- Setelah `up`, buka http://localhost:8080 dan selesaikan wizard install WordPress.
- Tema ada di folder `fresh-consultant/` dan langsung ter-mount, jadi edit file langsung terlihat tanpa copy.
- `wp_mail()` tidak punya mail server bawaan di image WordPress. Jadi **simpan data form ke CPT sebagai penyimpanan utama**. Email bersifat opsional: arahkan PHPMailer ke `mailpit` (host `mailpit`, port 1025) lewat hook `phpmailer_init` di `inc/ajax-form.php`, dan jelaskan di README.
- Jika upload gambar atau permalink bermasalah di Docker, cek izin folder (`www-data`) dan aktifkan permalink "Post name".
- Pastikan penguji tidak perlu plugin atau langkah manual lain selain wizard install dan membuat halaman.

## 5. Struktur folder

```
repo-root/
├── docker-compose.yml
├── .env.example
├── .gitignore               # .env, log, node_modules
├── README.md
├── PLAN.md
├── AI-LOG.md
└── fresh-consultant/        # <- tema (di-mount ke wp-content/themes/)
    ├── style.css            # header tema + variabel CSS
    ├── functions.php        # setup tema, enqueue, include inc/*
    ├── header.php
    ├── footer.php
    ├── index.php
    ├── page-pelatihan.php   # template Program Pelatihan
    ├── single-pelatihan.php # template Detail Pelatihan (Design1_2)
    ├── page-pendaftaran.php # template form pendaftaran
    ├── inc/
    │   ├── cpt-pelatihan.php   # CPT + taxonomy + meta
    │   ├── cpt-pendaftaran.php # penyimpanan data form
    │   └── ajax-form.php       # handler AJAX (+ hook phpmailer_init opsional)
    ├── template-parts/
    │   ├── card-pelatihan.php
    │   └── pagination.php
    └── assets/
        ├── css/  (main.css, responsive.css)
        ├── js/   (main.js, form-stepper.js)
        └── img/
```

## 6. Tahap pengerjaan

| Tahap | Waktu  | Pekerjaan                                                                                                                                                                 | Hasil yang dicek                                     | Siapa                                |
| ----- | ------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------- | ------------------------------------ |
| 0     | 30 mnt | Buat repo GitHub, tulis `docker-compose.yml`, `.env.example`, `.gitignore`, jalankan `docker compose up -d`, selesaikan install WP, catat warna, font, ukuran dari desain | WP jalan di localhost:8080, tema terdeteksi di admin | Saya (AI boleh bantu compose)        |
| 1     | 30 mnt | Kerangka tema: `style.css`, `functions.php`, `header.php`, `footer.php`, `index.php`, enqueue assets                                                                      | Tema bisa diaktifkan tanpa error                     | AI draft, saya cek                   |
| 2     | 45 mnt | Header dan footer sesuai desain (`wp_nav_menu`, logo, kontak, sosmed)                                                                                                     | Mirip desain                                         | AI draft                             |
| 3     | 45 mnt | CPT `pelatihan`, taxonomy `jenis_sertifikasi`, meta (metode, lokasi, tanggal; tambahan menyusul dari desain detail), isi 12+ data dummy                                   | Data tampil di admin                                 | **Saya**                             |
| 4     | 60 mnt | Template Program Pelatihan: hero, pencarian, filter, kartu, 2 seksi, pagination via `WP_Query`                                                                            | Filter, cari, pagination berfungsi                   | CSS dari AI, query **saya**          |
| 4b    | 45 mnt | Template Detail Pelatihan (`single-pelatihan.php`): **buka dulu `Design1_2.png`, catat elemennya**, tambah meta/field yang dibutuhkan di CPT, tautkan kartu ke detail     | Klik kartu membuka detail yang sesuai desain         | CSS dari AI, query dan meta **saya** |
| 5     | 90 mnt | Form 3 langkah: HTML, JS stepper, validasi, AJAX handler PHP (nonce, sanitasi, simpan ke CPT dan/atau `wp_mail`)                                                          | Data masuk ke admin                                  | **Saya**, AI bantu JS                |
| 6     | 45 mnt | Responsif (375, 768, 1280) + efek: animasi scroll, transisi stepper, notifikasi sukses/gagal                                                                              | Tidak ada layout patah                               | Campur                               |
| 7     | 30 mnt | README, tes install dari nol (`docker compose down -v` lalu `up -d`), rapikan `AI-LOG.md`, push final, submit form                                                        | Repo siap dinilai                                    | Saya                                 |

## 7. Rancangan form pendaftaran

| Langkah | Judul               | Field                                                                                     |
| ------- | ------------------- | ----------------------------------------------------------------------------------------- |
| 1       | Informasi Pelatihan | Judul pelatihan, jumlah peserta, nama perusahaan (wajib) — **sesuai desain**              |
| 2       | Kebutuhan Pelatihan | Metode (online/offline), lokasi, rencana tanggal, catatan kebutuhan — _rancangan sendiri_ |
| 3       | Data Kontak         | Nama PIC, email, telepon, tombol Kirim — _rancangan sendiri_                              |

**Validasi:**

- Client-side (JS): field wajib, email valid, jumlah peserta angka ≥ 1, pesan error per field.
- Server-side (PHP): `check_ajax_referer`, `sanitize_text_field`, `sanitize_email`, `absint`, validasi ulang semua field.
- Notifikasi (toast atau banner): sukses dan gagal.

## 8. Aturan untuk AI (tempel di awal setiap chat)

```
Konteks: saya membuat tema WordPress custom dari mockup "Fresh Consultant"
(website pelatihan K3). Stack: PHP, CSS, JS vanilla, tanpa plugin.

Aturan:
1. Hanya gunakan fungsi dan hook WordPress yang benar-benar ada
   (WP_Query, register_post_type, wp_enqueue_scripts, wp_ajax_*, dll).
   Jangan mengarang nama fungsi.
2. Jika tidak yakin, katakan "tidak yakin". Jangan menebak.
3. Jangan menambah plugin, library, halaman, atau teks yang tidak ada di desain.
4. Semua input disanitasi, output di-escape, form AJAX memakai nonce.
5. Kerjakan SATU tahap per permintaan dan jelaskan singkat tiap bagian kode.
6. Ikuti struktur folder dan nama file di PLAN.md. Lingkungan: Docker Compose (WordPress + MySQL), tema ada di folder fresh-consultant/.
7. Jika desain tidak jelas, tanya saya dulu.
8. Berikan kode lengkap yang bisa dijalankan, bukan potongan dengan "..." .
```

## 9. Siklus kerja tiap tahap

1. Tulis target tahap (satu kalimat) dan beri AI potongan desain yang relevan.
2. Minta draft dari AI. **Baca dan pahami** sebelum dipakai.
3. Jalankan di browser, bandingkan dengan desain.
4. Perbaiki sendiri, lalu commit.
5. Catat di `AI-LOG.md`.

**Format commit:**

- `feat: header dan footer (AI draft)`
- `fix: query filter pelatihan (manual)`
- `refactor: rapikan handler AJAX (manual)`

**Format `AI-LOG.md`:**

```
## Tahap X — nama tahap
- Prompt: (ringkasan)
- Dibantu AI: (bagian apa)
- Saya ubah/perbaiki: (apa, kenapa)
- Masalah yang ditemui: (bug, halusinasi, dll)
```

## 10. Cek anti-halusinasi

- Fungsi WordPress yang asing: cek di developer.wordpress.org.
- `WP_DEBUG` dan `WP_DEBUG_LOG` aktif, baca error asli.
- Jika kode tidak jalan, tempel pesan error asli ke AI, jangan minta ulang dari nol.
- Jangan commit kode yang tidak dipahami.

## 11. Checklist akhir

**Fungsional**

- [ ] `docker compose up -d` berjalan dari repo bersih tanpa langkah tambahan
- [ ] Tema terdeteksi dan bisa diaktifkan tanpa error/warning
- [ ] CPT Pelatihan dan taxonomy muncul di admin
- [ ] Halaman Program Pelatihan: pencarian, filter, 2 seksi, pagination jalan
- [ ] Halaman Detail Pelatihan tampil sesuai desain dan terhubung dari kartu
- [ ] Form 3 langkah: next/back, validasi, kirim via AJAX
- [ ] Data pendaftaran tersimpan (dan/atau email terkirim)
- [ ] Notifikasi sukses dan gagal tampil

**Tampilan**

- [ ] Mirip desain di 1280px
- [ ] Rapi di 768px dan 375px (tanpa scroll horizontal)
- [ ] Animasi dan transisi halus, tidak berlebihan

**Keamanan dan kualitas**

- [ ] Semua output di-escape (`esc_html`, `esc_attr`, `esc_url`)
- [ ] Nonce dan sanitasi di handler AJAX
- [ ] Tidak ada kode atau file tidak terpakai

**Pengumpulan**

- [ ] Riwayat commit bertahap dan jelas
- [ ] README: cara install, asumsi, penjelasan penggunaan AI
- [ ] Tes dari nol: `docker compose down -v`, clone ulang, `up -d`, ikuti README
- [ ] `.env` tidak ikut ter-commit (hanya `.env.example`)
- [ ] Repo GitHub dikirim lewat https://forms.gle/hQjmcEhSrxbmmcrC9

## 12. Kerangka README

```
# Fresh Consultant — Tema WordPress
## Cara install (Docker)
1. Persyaratan: Docker dan Docker Compose
2. git clone <repo> && cd <repo>
3. cp .env.example .env
4. docker compose up -d
5. Buka http://localhost:8080, selesaikan wizard install WordPress
6. Appearance > Themes > aktifkan "Fresh Consultant"
7. Buat halaman dengan template "Program Pelatihan" dan "Pendaftaran"
8. Tambahkan data di menu Pelatihan (atau impor data dummy jika disediakan)
9. phpMyAdmin: http://localhost:8081 | Mailpit: http://localhost:8025
## Cara install manual (tanpa Docker)
Salin folder fresh-consultant/ ke wp-content/themes/ lalu aktifkan.
## Fitur
## Asumsi dan keputusan desain
## Penggunaan AI
- Dibantu AI: ...
- Saya kerjakan/perbaiki sendiri: ...
- Masalah dari output AI yang saya temukan dan perbaiki: ...
```
