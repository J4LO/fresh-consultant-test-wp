<?php
/**
 * Template part pagination bulat untuk masing-masing seksi Program Pelatihan.
 *
 * Variabel yang diharapkan lewat $args:
 * - current_page (int)
 * - max_pages    (int)
 * - query_var    (string) mis. 'pg_sertif' atau 'pg_non_sertif'
 * - section_id   (string) anchor tujuan (opsional)
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$current_page = isset( $args['current_page'] ) ? max( 1, (int) $args['current_page'] ) : 1;
$max_pages    = isset( $args['max_pages'] ) ? (int) $args['max_pages'] : 1;
$query_var    = isset( $args['query_var'] ) ? sanitize_key( $args['query_var'] ) : 'paged';
$section_id   = isset( $args['section_id'] ) ? sanitize_html_class( $args['section_id'] ) : '';

if ( $max_pages <= 1 ) {
	return;
}

$build_page_url = static function ( $page_num ) use ( $query_var, $section_id ) {
	$url = add_query_arg( $query_var, (int) $page_num );
	if ( '' !== $section_id ) {
		$url .= '#' . $section_id;
	}
	return $url;
};
?>
<nav class="fc-pagination" aria-label="<?php esc_attr_e( 'Navigasi halaman pelatihan', 'fresh-consultant' ); ?>">
	<ul class="fc-pagination__list">
		<li>
			<?php if ( $current_page > 1 ) : ?>
				<a class="fc-pagination__btn fc-pagination__btn--nav" href="<?php echo esc_url( $build_page_url( $current_page - 1 ) ); ?>" aria-label="<?php esc_attr_e( 'Halaman sebelumnya', 'fresh-consultant' ); ?>">
					<svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M10 3.5L5.5 8L10 12.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</a>
			<?php else : ?>
				<span class="fc-pagination__btn fc-pagination__btn--nav is-disabled" aria-disabled="true">
					<svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M10 3.5L5.5 8L10 12.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</span>
			<?php endif; ?>
		</li>

		<?php for ( $i = 1; $i <= $max_pages; $i++ ) : ?>
			<li>
				<?php if ( $i === $current_page ) : ?>
					<span class="fc-pagination__btn is-active" aria-current="page"><?php echo esc_html( (string) $i ); ?></span>
				<?php else : ?>
					<a class="fc-pagination__btn" href="<?php echo esc_url( $build_page_url( $i ) ); ?>"><?php echo esc_html( (string) $i ); ?></a>
				<?php endif; ?>
			</li>
		<?php endfor; ?>

		<li>
			<?php if ( $current_page < $max_pages ) : ?>
				<a class="fc-pagination__btn fc-pagination__btn--nav" href="<?php echo esc_url( $build_page_url( $current_page + 1 ) ); ?>" aria-label="<?php esc_attr_e( 'Halaman berikutnya', 'fresh-consultant' ); ?>">
					<svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M6 3.5L10.5 8L6 12.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</a>
			<?php else : ?>
				<span class="fc-pagination__btn fc-pagination__btn--nav is-disabled" aria-disabled="true">
					<svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M6 3.5L10.5 8L6 12.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</span>
			<?php endif; ?>
		</li>
	</ul>
</nav>
