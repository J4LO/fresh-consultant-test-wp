<?php
/**
 * Template Name: Program Pelatihan
 *
 * Halaman katalog program pelatihan dengan hero, pencarian, 5 filter,
 * seksi Sertifikasi & Non Sertifikasi, serta pagination via WP_Query.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$search_q    = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';
$filter_kat  = isset( $_GET['kategori'] ) ? sanitize_title( wp_unslash( $_GET['kategori'] ) ) : '';
$filter_met  = isset( $_GET['metode'] ) ? sanitize_title( wp_unslash( $_GET['metode'] ) ) : '';
$filter_sert = isset( $_GET['sertifikasi'] ) ? sanitize_title( wp_unslash( $_GET['sertifikasi'] ) ) : '';
$filter_lok  = isset( $_GET['lokasi'] ) ? sanitize_title( wp_unslash( $_GET['lokasi'] ) ) : '';
$filter_sort = isset( $_GET['urutkan'] ) ? sanitize_key( wp_unslash( $_GET['urutkan'] ) ) : 'terbaru';

$pg_sertif     = isset( $_GET['pg_sertif'] ) ? max( 1, absint( $_GET['pg_sertif'] ) ) : 1;
$pg_non_sertif = isset( $_GET['pg_non_sertif'] ) ? max( 1, absint( $_GET['pg_non_sertif'] ) ) : 1;

$kategori_terms    = get_terms( array( 'taxonomy' => 'kategori_pelatihan', 'hide_empty' => false ) );
$metode_terms      = get_terms( array( 'taxonomy' => 'metode_pelatihan', 'hide_empty' => false ) );
$sertifikasi_terms = get_terms( array( 'taxonomy' => 'jenis_sertifikasi', 'hide_empty' => false ) );
$lokasi_terms      = get_terms( array( 'taxonomy' => 'lokasi_pelatihan', 'hide_empty' => false ) );

/**
 * Membangun argumen WP_Query untuk satu seksi jenis sertifikasi.
 *
 * @param string $sertifikasi_slug Slug term jenis_sertifikasi ('sertifikasi' / 'non-sertifikasi').
 * @param int    $paged            Nomor halaman seksi.
 * @return array
 */
$build_section_args = static function ( $sertifikasi_slug, $paged ) use ( $search_q, $filter_kat, $filter_met, $filter_lok, $filter_sort ) {
	$tax_query = array(
		'relation' => 'AND',
		array(
			'taxonomy' => 'jenis_sertifikasi',
			'field'    => 'slug',
			'terms'    => $sertifikasi_slug,
		),
	);

	if ( '' !== $filter_kat ) {
		$tax_query[] = array(
			'taxonomy' => 'kategori_pelatihan',
			'field'    => 'slug',
			'terms'    => $filter_kat,
		);
	}

	if ( '' !== $filter_met ) {
		$tax_query[] = array(
			'taxonomy' => 'metode_pelatihan',
			'field'    => 'slug',
			'terms'    => $filter_met,
		);
	}

	if ( '' !== $filter_lok ) {
		$tax_query[] = array(
			'taxonomy' => 'lokasi_pelatihan',
			'field'    => 'slug',
			'terms'    => $filter_lok,
		);
	}

	$args = array(
		'post_type'      => 'pelatihan',
		'post_status'    => 'publish',
		'posts_per_page' => 6,
		'paged'          => $paged,
		'tax_query'      => $tax_query,
	);

	if ( '' !== $search_q ) {
		$args['s'] = $search_q;
	}

	switch ( $filter_sort ) {
		case 'tanggal':
			$args['meta_key'] = '_fc_tanggal_mulai';
			$args['orderby']  = 'meta_value';
			$args['order']    = 'ASC';
			break;

		case 'judul_az':
			$args['orderby'] = 'title';
			$args['order']   = 'ASC';
			break;

		default:
			$args['orderby'] = 'date';
			$args['order']   = 'DESC';
			break;
	}

	return $args;
};

$show_sertifikasi     = ( '' === $filter_sert || 'sertifikasi' === $filter_sert );
$show_non_sertifikasi = ( '' === $filter_sert || 'non-sertifikasi' === $filter_sert );
$has_active_filters   = ( '' !== $search_q || '' !== $filter_kat || '' !== $filter_met || '' !== $filter_sert || '' !== $filter_lok || 'terbaru' !== $filter_sort );

$query_sertifikasi     = $show_sertifikasi ? new WP_Query( $build_section_args( 'sertifikasi', $pg_sertif ) ) : null;
$query_non_sertifikasi = $show_non_sertifikasi ? new WP_Query( $build_section_args( 'non-sertifikasi', $pg_non_sertif ) ) : null;

$total_results = 0;
if ( $query_sertifikasi ) {
	$total_results += (int) $query_sertifikasi->found_posts;
}
if ( $query_non_sertifikasi ) {
	$total_results += (int) $query_non_sertifikasi->found_posts;
}

$hero_image = FC_THEME_URI . '/assets/img/hero-pelatihan.webp';
?>

<section class="fc-hero" style="background-image: url('<?php echo esc_url( $hero_image ); ?>');">
	<div class="fc-hero__overlay" aria-hidden="true"></div>
	<div class="fc-container fc-hero__content">
		<div class="fc-hero__text-wrap">
			<p class="fc-hero__eyebrow"><?php esc_html_e( 'Program Pelatihan', 'fresh-consultant' ); ?></p>
			<h1 class="fc-hero__title">
				<?php esc_html_e( 'Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional', 'fresh-consultant' ); ?>
			</h1>
		</div>
	</div>
</section>

<section class="fc-filter-section">
	<div class="fc-container">
		<form class="fc-filter-form" method="get" action="<?php echo esc_url( get_permalink() ); ?>">
			<div class="fc-search-row">
				<div class="fc-search-input-wrap">
					<svg class="fc-search-input-icon" width="18" height="18" viewBox="0 0 20 20" fill="none" aria-hidden="true">
						<circle cx="9" cy="9" r="6" stroke="currentColor" stroke-width="1.7"/>
						<path d="M13.5 13.5L17 17" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
					</svg>
					<label for="fc-search-q" class="screen-reader-text"><?php esc_html_e( 'Cari pelatihan atau kompetensi', 'fresh-consultant' ); ?></label>
					<input
						id="fc-search-q"
						type="search"
						name="q"
						value="<?php echo esc_attr( $search_q ); ?>"
						placeholder="<?php esc_attr_e( 'Cari pelatihan atau kompetensi...', 'fresh-consultant' ); ?>"
					>
				</div>
				<button type="submit" class="fc-btn-pill fc-btn-pill--primary fc-search-submit">
					<svg class="fc-search-submit__icon" width="18" height="18" viewBox="0 0 20 20" fill="none" aria-hidden="true">
						<circle cx="9" cy="9" r="6" stroke="currentColor" stroke-width="1.9"/>
						<path d="M13.5 13.5L17 17" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
					</svg>
					<span class="btn-label"><?php esc_html_e( 'Cari Pelatihan', 'fresh-consultant' ); ?></span>
				</button>
			</div>

			<div class="fc-filter-pills">
				<div class="fc-select-pill<?php echo '' !== $filter_kat ? ' is-active' : ''; ?>">
					<select name="kategori" aria-label="<?php esc_attr_e( 'Filter Kategori', 'fresh-consultant' ); ?>" data-auto-submit="true">
						<option value=""><?php esc_html_e( 'Kategori', 'fresh-consultant' ); ?></option>
						<?php if ( ! empty( $kategori_terms ) && ! is_wp_error( $kategori_terms ) ) : ?>
							<?php foreach ( $kategori_terms as $term ) : ?>
								<option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $filter_kat, $term->slug ); ?>>
									<?php echo esc_html( $term->name ); ?>
								</option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>
				</div>

				<div class="fc-select-pill<?php echo '' !== $filter_met ? ' is-active' : ''; ?>">
					<select name="metode" aria-label="<?php esc_attr_e( 'Filter Metode', 'fresh-consultant' ); ?>" data-auto-submit="true">
						<option value=""><?php esc_html_e( 'Metode', 'fresh-consultant' ); ?></option>
						<?php if ( ! empty( $metode_terms ) && ! is_wp_error( $metode_terms ) ) : ?>
							<?php foreach ( $metode_terms as $term ) : ?>
								<option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $filter_met, $term->slug ); ?>>
									<?php echo esc_html( $term->name ); ?>
								</option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>
				</div>

				<div class="fc-select-pill<?php echo '' !== $filter_sert ? ' is-active' : ''; ?>">
					<select name="sertifikasi" aria-label="<?php esc_attr_e( 'Filter Sertifikasi', 'fresh-consultant' ); ?>" data-auto-submit="true">
						<option value=""><?php esc_html_e( 'Sertifikasi', 'fresh-consultant' ); ?></option>
						<?php if ( ! empty( $sertifikasi_terms ) && ! is_wp_error( $sertifikasi_terms ) ) : ?>
							<?php foreach ( $sertifikasi_terms as $term ) : ?>
								<option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $filter_sert, $term->slug ); ?>>
									<?php echo esc_html( $term->name ); ?>
								</option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>
				</div>

				<div class="fc-select-pill<?php echo '' !== $filter_lok ? ' is-active' : ''; ?>">
					<select name="lokasi" aria-label="<?php esc_attr_e( 'Filter Lokasi', 'fresh-consultant' ); ?>" data-auto-submit="true">
						<option value=""><?php esc_html_e( 'Lokasi', 'fresh-consultant' ); ?></option>
						<?php if ( ! empty( $lokasi_terms ) && ! is_wp_error( $lokasi_terms ) ) : ?>
							<?php foreach ( $lokasi_terms as $term ) : ?>
								<option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $filter_lok, $term->slug ); ?>>
									<?php echo esc_html( $term->name ); ?>
								</option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>
				</div>

				<div class="fc-select-pill<?php echo 'terbaru' !== $filter_sort ? ' is-active' : ''; ?>">
					<select name="urutkan" aria-label="<?php esc_attr_e( 'Urutkan pelatihan', 'fresh-consultant' ); ?>" data-auto-submit="true">
						<option value="terbaru" <?php selected( $filter_sort, 'terbaru' ); ?>><?php esc_html_e( 'Urutkan', 'fresh-consultant' ); ?></option>
						<option value="tanggal" <?php selected( $filter_sort, 'tanggal' ); ?>><?php esc_html_e( 'Tanggal Terdekat', 'fresh-consultant' ); ?></option>
						<option value="judul_az" <?php selected( $filter_sort, 'judul_az' ); ?>><?php esc_html_e( 'Judul A–Z', 'fresh-consultant' ); ?></option>
					</select>
				</div>
			</div>

			<div class="fc-filter-summary">
				<span class="fc-filter-summary__count">
					<?php
					echo esc_html(
						sprintf(
							/* translators: %d: jumlah pelatihan */
							__( '%d pelatihan', 'fresh-consultant' ),
							$total_results
						)
					);
					?>
				</span>
				<?php if ( $has_active_filters ) : ?>
					<span class="fc-filter-summary__sep" aria-hidden="true">&middot;</span>
					<a class="fc-filter-reset" href="<?php echo esc_url( get_permalink() ); ?>">
						<?php esc_html_e( 'Reset', 'fresh-consultant' ); ?>
					</a>
				<?php endif; ?>
			</div>
		</form>
	</div>
</section>

<?php if ( $show_sertifikasi && $query_sertifikasi ) : ?>
	<section id="seksi-sertifikasi" class="fc-catalog-section fc-catalog-section--light">
		<div class="fc-container">
			<h2 class="fc-catalog-heading"><?php esc_html_e( 'Sertifikasi', 'fresh-consultant' ); ?></h2>

			<?php if ( $query_sertifikasi->have_posts() ) : ?>
				<div class="fc-training-grid">
					<?php
					while ( $query_sertifikasi->have_posts() ) :
						$query_sertifikasi->the_post();
						get_template_part( 'template-parts/card-pelatihan' );
					endwhile;
					?>
				</div>

				<?php
				get_template_part(
					'template-parts/pagination',
					null,
					array(
						'current_page' => $pg_sertif,
						'max_pages'    => (int) $query_sertifikasi->max_num_pages,
						'query_var'    => 'pg_sertif',
						'section_id'   => 'seksi-sertifikasi',
					)
				);
				?>
			<?php else : ?>
				<p class="fc-empty-state"><?php esc_html_e( 'Tidak ada program sertifikasi yang sesuai dengan filter Anda.', 'fresh-consultant' ); ?></p>
			<?php endif; ?>
			<?php wp_reset_postdata(); ?>
		</div>
	</section>
<?php endif; ?>

<?php if ( $show_non_sertifikasi && $query_non_sertifikasi ) : ?>
	<section id="seksi-non-sertifikasi" class="fc-catalog-section fc-catalog-section--tinted">
		<div class="fc-container fc-catalog-section__inner">
			<h2 class="fc-catalog-heading"><?php esc_html_e( 'Non Sertifikasi', 'fresh-consultant' ); ?></h2>

			<?php if ( $query_non_sertifikasi->have_posts() ) : ?>
				<div class="fc-training-grid">
					<?php
					while ( $query_non_sertifikasi->have_posts() ) :
						$query_non_sertifikasi->the_post();
						get_template_part( 'template-parts/card-pelatihan' );
					endwhile;
					?>
				</div>

				<?php
				get_template_part(
					'template-parts/pagination',
					null,
					array(
						'current_page' => $pg_non_sertif,
						'max_pages'    => (int) $query_non_sertifikasi->max_num_pages,
						'query_var'    => 'pg_non_sertif',
						'section_id'   => 'seksi-non-sertifikasi',
					)
				);
				?>
			<?php else : ?>
				<p class="fc-empty-state"><?php esc_html_e( 'Tidak ada program non sertifikasi yang sesuai dengan filter Anda.', 'fresh-consultant' ); ?></p>
			<?php endif; ?>
			<?php wp_reset_postdata(); ?>
		</div>

		<div class="fc-section-watermark" aria-hidden="true">
			<svg viewBox="0 0 260 220" width="260" height="220" fill="none">
				<circle cx="195" cy="185" r="115" stroke="#15479C" stroke-opacity="0.06" stroke-width="18"/>
				<circle cx="220" cy="200" r="155" stroke="#15479C" stroke-opacity="0.045" stroke-width="18"/>
			</svg>
		</div>
	</section>
<?php endif; ?>

<?php
get_footer();
