<?php
/**
 * Template Name: Pendaftaran
 *
 * Halaman pendaftaran pelatihan bertahap 3 langkah (Design1.3.png).
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$prefill_judul = isset( $_GET['pelatihan'] ) ? sanitize_text_field( wp_unslash( $_GET['pelatihan'] ) ) : '';
$worker_image  = FC_THEME_URI . '/assets/img/pendaftaran-worker.jpg';
?>

<section class="fc-reg-section">
	<div class="fc-container">
		<div class="fc-reg-card">
			<aside class="fc-reg-card__aside">
				<div class="fc-reg-card__aside-bg" aria-hidden="true">
					<svg viewBox="0 0 360 520" width="360" height="520" fill="none">
						<circle cx="290" cy="300" r="165" stroke="#FFFFFF" stroke-opacity="0.08" stroke-width="26"/>
						<circle cx="140" cy="410" r="155" stroke="#FFFFFF" stroke-opacity="0.06" stroke-width="24"/>
					</svg>
				</div>

				<div class="fc-reg-card__aside-copy">
					<h1 class="fc-reg-card__title"><?php esc_html_e( 'Pendaftaran Pelatihan', 'fresh-consultant' ); ?></h1>
					<p class="fc-reg-card__subtitle"><?php esc_html_e( 'Lengkapi data secara bertahap', 'fresh-consultant' ); ?></p>
				</div>

				<div class="fc-reg-card__aside-media">
					<img src="<?php echo esc_url( $worker_image ); ?>" alt="<?php esc_attr_e( 'Peserta pelatihan K3 Fresh Consultant', 'fresh-consultant' ); ?>">
				</div>
			</aside>

			<div class="fc-reg-card__main">
				<h2 class="fc-reg-card__heading"><?php esc_html_e( 'Daftarkan kebutuhan pelatihan Anda', 'fresh-consultant' ); ?></h2>

				<div class="fc-stepper-progress" aria-label="<?php esc_attr_e( 'Progres pendaftaran', 'fresh-consultant' ); ?>">
					<div class="fc-stepper-progress__bars" aria-hidden="true">
						<span class="fc-stepper-progress__bar is-active" data-step-bar="1"></span>
						<span class="fc-stepper-progress__bar" data-step-bar="2"></span>
						<span class="fc-stepper-progress__bar" data-step-bar="3"></span>
					</div>
					<div class="fc-stepper-progress__meta">
						<span id="fc-step-counter"><?php esc_html_e( 'Langkah 1 dari 3', 'fresh-consultant' ); ?></span>
						<span id="fc-step-next-label"><?php esc_html_e( 'Kebutuhan Pelatihan', 'fresh-consultant' ); ?></span>
					</div>
				</div>

				<form id="fc-stepper-form" class="fc-stepper-form" novalidate>
					<input type="hidden" name="sumber_form" value="Form 3 Langkah">

					<div id="fc-stepper-feedback" class="fc-form-feedback" role="status" aria-live="polite" hidden></div>

					<!-- Langkah 1: Informasi Pelatihan -->
					<div class="fc-step-panel is-active" data-step="1">
						<h3 class="fc-step-panel__title"><?php esc_html_e( 'Informasi Pelatihan', 'fresh-consultant' ); ?></h3>

						<div class="fc-step-grid-2">
							<div class="fc-form-group">
								<label for="fc-reg-judul"><?php esc_html_e( 'Judul Pelatihan', 'fresh-consultant' ); ?></label>
								<input
									id="fc-reg-judul"
									type="text"
									name="judul_pelatihan"
									value="<?php echo esc_attr( $prefill_judul ); ?>"
									placeholder="<?php esc_attr_e( 'Masukkan judul pelatihan', 'fresh-consultant' ); ?>"
								>
								<span class="fc-field-error" aria-live="polite"></span>
							</div>

							<div class="fc-form-group">
								<label for="fc-reg-peserta"><?php esc_html_e( 'Jumlah Peserta', 'fresh-consultant' ); ?></label>
								<input
									id="fc-reg-peserta"
									type="number"
									min="1"
									step="1"
									name="jumlah_peserta"
									placeholder="<?php esc_attr_e( 'Contoh : 10 Peserta', 'fresh-consultant' ); ?>"
								>
								<span class="fc-field-error" aria-live="polite"></span>
							</div>
						</div>

						<div class="fc-form-group">
							<label for="fc-reg-perusahaan"><?php esc_html_e( 'Nama Perusahaan', 'fresh-consultant' ); ?> <span class="fc-required">*</span></label>
							<input
								id="fc-reg-perusahaan"
								type="text"
								name="nama_perusahaan"
								placeholder="<?php esc_attr_e( 'Masukkan nama perusahaan', 'fresh-consultant' ); ?>"
								required
							>
							<span class="fc-field-error" aria-live="polite"></span>
						</div>

						<div class="fc-step-actions fc-step-actions--end">
							<button type="button" class="fc-btn-pill fc-btn-pill--primary" data-step-next="2">
								<span><?php esc_html_e( 'Selanjutnya', 'fresh-consultant' ); ?></span>
								<svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
									<path d="M6 3.5L10.5 8L6 12.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
								</svg>
							</button>
						</div>
					</div>

					<!-- Langkah 2: Kebutuhan Pelatihan -->
					<div class="fc-step-panel" data-step="2" hidden>
						<h3 class="fc-step-panel__title"><?php esc_html_e( 'Kebutuhan Pelatihan', 'fresh-consultant' ); ?></h3>

						<div class="fc-step-grid-2">
							<div class="fc-form-group">
								<label for="fc-reg-metode"><?php esc_html_e( 'Metode Pelatihan', 'fresh-consultant' ); ?> <span class="fc-required">*</span></label>
								<select id="fc-reg-metode" name="metode" required>
									<option value=""><?php esc_html_e( 'Pilih metode pelatihan', 'fresh-consultant' ); ?></option>
									<option value="Online"><?php esc_html_e( 'Online', 'fresh-consultant' ); ?></option>
									<option value="Tatap Muka (Offline)"><?php esc_html_e( 'Tatap Muka (Offline)', 'fresh-consultant' ); ?></option>
								</select>
								<span class="fc-field-error" aria-live="polite"></span>
							</div>

							<div class="fc-form-group">
								<label for="fc-reg-lokasi"><?php esc_html_e( 'Lokasi Pelatihan', 'fresh-consultant' ); ?></label>
								<input
									id="fc-reg-lokasi"
									type="text"
									name="lokasi"
									placeholder="<?php esc_attr_e( 'Contoh : Yogyakarta', 'fresh-consultant' ); ?>"
								>
								<span class="fc-field-error" aria-live="polite"></span>
							</div>
						</div>

						<div class="fc-form-group">
							<label for="fc-reg-tanggal"><?php esc_html_e( 'Rencana Tanggal', 'fresh-consultant' ); ?></label>
							<input
								id="fc-reg-tanggal"
								type="date"
								name="rencana_tanggal"
							>
							<span class="fc-field-error" aria-live="polite"></span>
						</div>

						<div class="fc-form-group">
							<label for="fc-reg-catatan"><?php esc_html_e( 'Catatan Kebutuhan', 'fresh-consultant' ); ?></label>
							<textarea
								id="fc-reg-catatan"
								name="catatan"
								rows="3"
								placeholder="<?php esc_attr_e( 'Tuliskan kebutuhan pelatihan atau catatan tambahan', 'fresh-consultant' ); ?>"
							></textarea>
							<span class="fc-field-error" aria-live="polite"></span>
						</div>

						<div class="fc-step-actions">
							<button type="button" class="fc-btn-pill fc-btn-pill--outline" data-step-prev="1">
								<svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
									<path d="M10 3.5L5.5 8L10 12.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
								</svg>
								<span><?php esc_html_e( 'Kembali', 'fresh-consultant' ); ?></span>
							</button>
							<button type="button" class="fc-btn-pill fc-btn-pill--primary" data-step-next="3">
								<span><?php esc_html_e( 'Selanjutnya', 'fresh-consultant' ); ?></span>
								<svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
									<path d="M6 3.5L10.5 8L6 12.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
								</svg>
							</button>
						</div>
					</div>

					<!-- Langkah 3: Data Kontak -->
					<div class="fc-step-panel" data-step="3" hidden>
						<h3 class="fc-step-panel__title"><?php esc_html_e( 'Data Kontak', 'fresh-consultant' ); ?></h3>

						<div class="fc-form-group">
							<label for="fc-reg-pic"><?php esc_html_e( 'Nama PIC', 'fresh-consultant' ); ?> <span class="fc-required">*</span></label>
							<input
								id="fc-reg-pic"
								type="text"
								name="nama_pic"
								placeholder="<?php esc_attr_e( 'Masukkan nama penanggung jawab', 'fresh-consultant' ); ?>"
								required
							>
							<span class="fc-field-error" aria-live="polite"></span>
						</div>

						<div class="fc-step-grid-2">
							<div class="fc-form-group">
								<label for="fc-reg-email"><?php esc_html_e( 'Email', 'fresh-consultant' ); ?> <span class="fc-required">*</span></label>
								<input
									id="fc-reg-email"
									type="email"
									name="email"
									placeholder="<?php esc_attr_e( 'Masukkan email aktif', 'fresh-consultant' ); ?>"
									required
								>
								<span class="fc-field-error" aria-live="polite"></span>
							</div>

							<div class="fc-form-group">
								<label for="fc-reg-telepon"><?php esc_html_e( 'Telepon', 'fresh-consultant' ); ?> <span class="fc-required">*</span></label>
								<input
									id="fc-reg-telepon"
									type="tel"
									name="telepon"
									placeholder="<?php esc_attr_e( 'Contoh : 081234567890', 'fresh-consultant' ); ?>"
									required
								>
								<span class="fc-field-error" aria-live="polite"></span>
							</div>
						</div>

						<div class="fc-step-actions">
							<button type="button" class="fc-btn-pill fc-btn-pill--outline" data-step-prev="2">
								<svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
									<path d="M10 3.5L5.5 8L10 12.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
								</svg>
								<span><?php esc_html_e( 'Kembali', 'fresh-consultant' ); ?></span>
							</button>
							<button type="submit" class="fc-btn-pill fc-btn-pill--primary" id="fc-stepper-submit">
								<?php esc_html_e( 'Kirim Pendaftaran', 'fresh-consultant' ); ?>
							</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
