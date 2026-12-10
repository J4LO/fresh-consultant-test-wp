# AI-LOG.md — Catatan Penggunaan AI ("Fresh Consultant")

## Fase 0 — Setup Lingkungan Docker, Repo, & Design Tokens
- Prompt: Menyiapkan konfigurasi Docker Compose, `.env.example`, `.gitignore`, inisialisasi Git, serta menjalankan container WordPress.
- Dibantu AI: Pembuatan `docker-compose.yml` (dengan `healthcheck` MySQL), `.env.example`, `.gitignore`, dan verifikasi layanan.
- Saya ubah/perbaiki: -
- Masalah yang ditemui: -

## Fase 1 — Kerangka Dasar Tema WordPress
- Prompt: Membuat kerangka dasar tema `fresh-consultant` (`style.css`, `functions.php`, `header.php`, `footer.php`, `index.php`, serta aset CSS/JS awal) dan memverifikasi aktivasi tema.
- Dibantu AI: Draft seluruh file kerangka tema, variabel CSS `:root`, setup fitur WordPress, dan enqueue aset CSS/JS.
- Saya ubah/perbaiki: -
- Masalah yang ditemui: -

## Fase 2 — Header & Footer Global
- Prompt: Mengimplementasikan header 2 mode (transparan untuk Program Pelatihan & putih solid untuk halaman lain) dan footer navy global sesuai desain.
- Dibantu AI: Implementasi `functions.php` (helper header mode, logo SVG, fallback menu, filter chevron), `header.php`, `footer.php`, styling di `main.css` & `responsive.css`, serta toggle mobile/search di `main.js`.
- Saya ubah/perbaiki: -
- Masalah yang ditemui: -

## Fase 3 — Model Data: CPT, Taxonomy, Meta Box, & Data Dummy
- Prompt: Membuat CPT `pelatihan`, 4 taxonomy pendukung filter, meta box detail pelatihan, CPT internal `pendaftaran`, dan mengisi 16 data dummy.
- Dibantu AI: Pembuatan `inc/cpt-pelatihan.php` (CPT, taxonomy, meta box ber-nonce, helper parsing kurikulum/jadwal, serta seeder 16 data dummy) dan `inc/cpt-pendaftaran.php` (CPT admin-only, meta box detail, custom admin columns).
- Saya ubah/perbaiki: -
- Masalah yang ditemui: -



