<?php
/**
 * Template single program pelatihan (Design1.2.png).
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$post_id         = get_the_ID();
	$tanggal_tampil  = get_post_meta( $post_id, '_fc_tanggal_tampil', true );
	$info_sertifikat = get_post_meta( $post_id, '_fc_info_sertifikat', true );
	$modul_groups    = fc_parse_modul_kurikulum( get_post_meta( $post_id, '_fc_modul_kurikulum', true ) );
	$persyaratan     = fc_parse_lines( get_post_meta( $post_id, '_fc_persyaratan', true ) );
	$fasilitas       = fc_parse_lines( get_post_meta( $post_id, '_fc_fasilitas', true ) );
	$training_method = fc_parse_lines( get_post_meta( $post_id, '_fc_training_method', true ) );
	$jadwal_rows     = fc_parse_jadwal( get_post_meta( $post_id, '_fc_jadwal_tersedia', true ) );

	$metode_terms      = get_the_terms( $post_id, 'metode_pelatihan' );
	$lokasi_terms      = get_the_terms( $post_id, 'lokasi_pelatihan' );
	$sertifikasi_terms = get_the_terms( $post_id, 'jenis_sertifikasi' );

	$metode_text = ( ! empty( $metode_terms ) && ! is_wp_error( $metode_terms ) ) ? $metode_terms[0]->name : '-';
	$lokasi_text = ( ! empty( $lokasi_terms ) && ! is_wp_error( $lokasi_terms ) ) ? $lokasi_terms[0]->name : '-';

	$fallback_image  = FC_THEME_URI . '/assets/img/card-k3.jpg';
	$pendaftaran_url = fc_get_template_page_url( 'page-pendaftaran.php', '#fc-detail-sidebar-form' );
	if ( '#' !== $pendaftaran_url && '#fc-detail-sidebar-form' !== $pendaftaran_url ) {
		$pendaftaran_url = add_query_arg( 'pelatihan', rawurlencode( get_the_title() ), $pendaftaran_url );
	}
	?>

	<section class="fc-detail-hero">
		<div class="fc-container fc-detail-hero__grid">
			<div class="fc-detail-hero__content">
				<h1 class="fc-detail-hero__title"><?php echo esc_html( get_the_title() ); ?></h1>

				<?php if ( '' !== $info_sertifikat ) : ?>
					<div class="fc-detail-hero__cert-banner">
						<svg width="18" height="18" viewBox="0 0 20 20" fill="none" aria-hidden="true">
							<circle cx="10" cy="10" r="8.2" stroke="currentColor" stroke-width="1.6"/>
							<path d="M6.5 10.2L8.9 12.5L13.7 7.6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
						<span><?php echo esc_html( $info_sertifikat ); ?></span>
					</div>
				<?php endif; ?>

				<div class="fc-detail-hero__actions">
					<a class="fc-btn-pill fc-btn-pill--primary" href="#fc-detail-sidebar-form">
						<?php esc_html_e( 'Daftar Pelatihan Sekarang', 'fresh-consultant' ); ?>
					</a>
				</div>
			</div>

			<div class="fc-detail-hero__media">
				<?php if ( has_post_thumbnail() ) : ?>
					<?php the_post_thumbnail( 'large', array( 'alt' => esc_attr( get_the_title() ) ) ); ?>
				<?php else : ?>
					<img src="<?php echo esc_url( $fallback_image ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>">
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="fc-detail-infobar" aria-label="<?php esc_attr_e( 'Ringkasan Pelatihan', 'fresh-consultant' ); ?>">
		<div class="fc-container fc-detail-infobar__grid">
			<div class="fc-detail-infobar__item">
				<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true">
					<rect x="2.5" y="4" width="15" height="13.5" rx="2.5" stroke="currentColor" stroke-width="1.5"/>
					<path d="M6.5 2.2V5M13.5 2.2V5M2.5 8H17.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
				</svg>
				<span><?php echo esc_html( $tanggal_tampil ? $tanggal_tampil : '-' ); ?></span>
			</div>

			<div class="fc-detail-infobar__item">
				<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true">
					<rect x="2.5" y="3.5" width="15" height="10.5" rx="1.8" stroke="currentColor" stroke-width="1.5"/>
					<path d="M7 17H13M10 14V17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
				</svg>
				<span><?php echo esc_html( $metode_text ); ?></span>
			</div>

			<div class="fc-detail-infobar__item">
				<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true">
					<path d="M10 17.5C10 17.5 15.5 13 15.5 8.5C15.5 5.46243 13.0376 3 10 3C6.96243 3 4.5 5.46243 4.5 8.5C4.5 13 10 17.5 10 17.5Z" stroke="currentColor" stroke-width="1.5"/>
					<circle cx="10" cy="8.5" r="2" stroke="currentColor" stroke-width="1.5"/>
				</svg>
				<span><?php echo esc_html( $lokasi_text ); ?></span>
			</div>
		</div>
	</section>

	<nav class="fc-detail-tabs" aria-label="<?php esc_attr_e( 'Navigasi Bagian Pelatihan', 'fresh-consultant' ); ?>">
		<div class="fc-container">
			<ul class="fc-detail-tabs__list">
				<li><a class="fc-detail-tabs__link is-active" href="#overview"><?php esc_html_e( 'Overview', 'fresh-consultant' ); ?></a></li>
				<li><a class="fc-detail-tabs__link" href="#kurikulum"><?php esc_html_e( 'Kurikulum', 'fresh-consultant' ); ?></a></li>
				<li><a class="fc-detail-tabs__link" href="#persyaratan"><?php esc_html_e( 'Persyaratan', 'fresh-consultant' ); ?></a></li>
				<li><a class="fc-detail-tabs__link" href="#fasilitas"><?php esc_html_e( 'Fasilitas', 'fresh-consultant' ); ?></a></li>
				<li><a class="fc-detail-tabs__link" href="#training-method"><?php esc_html_e( 'Training Method', 'fresh-consultant' ); ?></a></li>
				<li><a class="fc-detail-tabs__link" href="#jadwal"><?php esc_html_e( 'Jadwal', 'fresh-consultant' ); ?></a></li>
			</ul>
		</div>
	</nav>

	<section class="fc-detail-main">
		<div class="fc-container fc-detail-main__grid">
			<div class="fc-detail-body">
				<div id="overview" class="fc-detail-section">
					<h2 class="fc-detail-section__title"><?php esc_html_e( 'Tentang Pelatihan', 'fresh-consultant' ); ?></h2>
					<div class="fc-detail-prose">
						<?php the_content(); ?>
					</div>
				</div>

				<?php if ( ! empty( $modul_groups ) ) : ?>
					<div id="kurikulum" class="fc-detail-section">
						<h2 class="fc-detail-section__title"><?php esc_html_e( 'Modul yang Dipelajari', 'fresh-consultant' ); ?></h2>
						<div class="fc-accordion-list">
							<?php foreach ( $modul_groups as $group_idx => $group ) : ?>
								<div class="fc-accordion-card is-open">
									<button
										type="button"
										class="fc-accordion-card__header"
										aria-expanded="true"
										aria-controls="fc-modul-<?php echo esc_attr( (string) $group_idx ); ?>"
									>
										<span><?php echo esc_html( $group['title'] ); ?></span>
										<svg class="fc-accordion-card__chevron" width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
											<path d="M4 10L8 6L12 10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
										</svg>
									</button>
									<ul id="fc-modul-<?php echo esc_attr( (string) $group_idx ); ?>" class="fc-accordion-card__body">
										<?php foreach ( $group['items'] as $modul_item ) : ?>
											<li class="fc-check-row">
												<svg width="16" height="16" viewBox="0 0 20 20" fill="none" aria-hidden="true">
													<circle cx="10" cy="10" r="8.2" stroke="currentColor" stroke-width="1.5"/>
													<path d="M6.5 10.2L8.9 12.5L13.7 7.6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
												</svg>
												<span><?php echo esc_html( $modul_item ); ?></span>
											</li>
										<?php endforeach; ?>
									</ul>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $persyaratan ) ) : ?>
					<div id="persyaratan" class="fc-detail-section">
						<h2 class="fc-detail-section__title"><?php esc_html_e( 'Persyaratan Peserta', 'fresh-consultant' ); ?></h2>
						<ul class="fc-checklist-box">
							<?php foreach ( $persyaratan as $item ) : ?>
								<li class="fc-check-row">
									<svg width="16" height="16" viewBox="0 0 20 20" fill="none" aria-hidden="true">
										<circle cx="10" cy="10" r="8.2" stroke="currentColor" stroke-width="1.5"/>
										<path d="M6.5 10.2L8.9 12.5L13.7 7.6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
									</svg>
									<span><?php echo esc_html( $item ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $fasilitas ) ) : ?>
					<div id="fasilitas" class="fc-detail-section">
						<h2 class="fc-detail-section__title"><?php esc_html_e( 'Fasilitas', 'fresh-consultant' ); ?></h2>
						<ul class="fc-checklist-box">
							<?php foreach ( $fasilitas as $item ) : ?>
								<li class="fc-check-row">
									<svg width="16" height="16" viewBox="0 0 20 20" fill="none" aria-hidden="true">
										<circle cx="10" cy="10" r="8.2" stroke="currentColor" stroke-width="1.5"/>
										<path d="M6.5 10.2L8.9 12.5L13.7 7.6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
									</svg>
									<span><?php echo esc_html( $item ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $training_method ) ) : ?>
					<div id="training-method" class="fc-detail-section">
						<h2 class="fc-detail-section__title"><?php esc_html_e( 'Training Method', 'fresh-consultant' ); ?></h2>
						<ul class="fc-checklist-box">
							<?php foreach ( $training_method as $item ) : ?>
								<li class="fc-check-row">
									<svg width="16" height="16" viewBox="0 0 20 20" fill="none" aria-hidden="true">
										<circle cx="10" cy="10" r="8.2" stroke="currentColor" stroke-width="1.5"/>
										<path d="M6.5 10.2L8.9 12.5L13.7 7.6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
									</svg>
									<span><?php echo esc_html( $item ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $jadwal_rows ) ) : ?>
					<div id="jadwal" class="fc-detail-section">
						<h2 class="fc-detail-section__title"><?php esc_html_e( 'Jadwal Pelatihan Tersedia', 'fresh-consultant' ); ?></h2>
						<div class="fc-schedule-table-wrap">
							<table class="fc-schedule-table">
								<thead>
									<tr>
										<th scope="col"><?php esc_html_e( 'Tanggal', 'fresh-consultant' ); ?></th>
										<th scope="col"><?php esc_html_e( 'Tempat', 'fresh-consultant' ); ?></th>
										<th scope="col"><?php esc_html_e( 'Kota', 'fresh-consultant' ); ?></th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ( $jadwal_rows as $row ) : ?>
										<tr>
											<td><strong><?php echo esc_html( $row['tanggal'] ); ?></strong></td>
											<td><?php echo esc_html( $row['tempat'] ); ?></td>
											<td><?php echo esc_html( $row['kota'] ); ?></td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					</div>
				<?php endif; ?>
			</div>

			<aside id="fc-detail-sidebar-form" class="fc-detail-sidebar">
				<div class="fc-sidebar-form-card">
					<form class="fc-quick-form" data-fc-form="detail" novalidate>
						<input type="hidden" name="sumber_form" value="Form Detail Pelatihan">
						<input type="hidden" name="metode" value="<?php echo esc_attr( $metode_text ); ?>">
						<input type="hidden" name="lokasi" value="<?php echo esc_attr( $lokasi_text ); ?>">
						<input type="hidden" name="rencana_tanggal" value="<?php echo esc_attr( $tanggal_tampil ); ?>">

						<div class="fc-form-group">
							<label for="fc-detail-nama"><?php esc_html_e( 'Nama Lengkap', 'fresh-consultant' ); ?> <span class="fc-required">*</span></label>
							<input id="fc-detail-nama" type="text" name="nama_pic" placeholder="<?php esc_attr_e( 'Masukkan nama lengkap Anda', 'fresh-consultant' ); ?>" required>
							<span class="fc-field-error" aria-live="polite"></span>
						</div>

						<div class="fc-form-group">
							<label for="fc-detail-perusahaan"><?php esc_html_e( 'Nama Perusahaan', 'fresh-consultant' ); ?> <span class="fc-required">*</span></label>
							<input id="fc-detail-perusahaan" type="text" name="nama_perusahaan" placeholder="<?php esc_attr_e( 'Masukkan nama perusahaan', 'fresh-consultant' ); ?>" required>
							<span class="fc-field-error" aria-live="polite"></span>
						</div>

						<div class="fc-form-group">
							<label for="fc-detail-email"><?php esc_html_e( 'Email', 'fresh-consultant' ); ?> <span class="fc-required">*</span></label>
							<input id="fc-detail-email" type="email" name="email" placeholder="<?php esc_attr_e( 'Masukkan email Anda', 'fresh-consultant' ); ?>" required>
							<span class="fc-field-error" aria-live="polite"></span>
						</div>

						<div class="fc-form-group">
							<label for="fc-detail-hp"><?php esc_html_e( 'No Hp', 'fresh-consultant' ); ?> <span class="fc-required">*</span></label>
							<input id="fc-detail-hp" type="tel" name="telepon" placeholder="<?php esc_attr_e( 'Masukkan nomor HP Anda', 'fresh-consultant' ); ?>" required>
							<span class="fc-field-error" aria-live="polite"></span>
						</div>

						<div class="fc-form-group">
							<label for="fc-detail-judul"><?php esc_html_e( 'Judul Pelatihan', 'fresh-consultant' ); ?> <span class="fc-required">*</span></label>
							<input id="fc-detail-judul" type="text" name="judul_pelatihan" value="<?php echo esc_attr( get_the_title() ); ?>" placeholder="<?php esc_attr_e( 'Masukkan judul pelatihan', 'fresh-consultant' ); ?>" required>
							<span class="fc-field-error" aria-live="polite"></span>
						</div>

						<div class="fc-form-group">
							<label for="fc-detail-pesan"><?php esc_html_e( 'Pesan', 'fresh-consultant' ); ?> <span class="fc-required">*</span></label>
							<input id="fc-detail-pesan" type="text" name="catatan" placeholder="<?php esc_attr_e( 'Tulis pesan Anda', 'fresh-consultant' ); ?>" required>
							<span class="fc-field-error" aria-live="polite"></span>
						</div>

						<div class="fc-form-feedback" role="status" aria-live="polite" hidden></div>

						<button type="submit" class="fc-btn-pill fc-btn-pill--primary fc-sidebar-form-card__submit">
							<?php esc_html_e( 'Daftar Pelatihan Sekarang', 'fresh-consultant' ); ?>
						</button>

						<?php if ( '#fc-detail-sidebar-form' !== $pendaftaran_url ) : ?>
							<p class="fc-sidebar-form-card__alt">
								<a href="<?php echo esc_url( $pendaftaran_url ); ?>">
									<?php esc_html_e( 'Atau isi form pendaftaran lengkap (3 langkah)', 'fresh-consultant' ); ?>
								</a>
							</p>
						<?php endif; ?>
					</form>
				</div>
			</aside>
		</div>
	</section>

	<?php
	$related_args = array(
		'post_type'      => 'pelatihan',
		'post_status'    => 'publish',
		'posts_per_page' => 3,
		'post__not_in'   => array( $post_id ),
		'orderby'        => 'date',
		'order'          => 'DESC',
	);

	if ( ! empty( $sertifikasi_terms ) && ! is_wp_error( $sertifikasi_terms ) ) {
		$related_args['tax_query'] = array(
			array(
				'taxonomy' => 'jenis_sertifikasi',
				'field'    => 'term_id',
				'terms'    => wp_list_pluck( $sertifikasi_terms, 'term_id' ),
			),
		);
	}

	$related_query = new WP_Query( $related_args );
	if ( $related_query->have_posts() ) :
		?>
		<section class="fc-related-section">
			<div class="fc-container">
				<h2 class="fc-catalog-heading"><?php esc_html_e( 'Pelatihan yang Mungkin Anda Butuhkan', 'fresh-consultant' ); ?></h2>
				<div class="fc-training-grid">
					<?php
					while ( $related_query->have_posts() ) :
						$related_query->the_post();
						get_template_part( 'template-parts/card-pelatihan' );
					endwhile;
					?>
				</div>
			</div>
		</section>
		<?php
	endif;
	wp_reset_postdata();

endwhile;

get_footer();
