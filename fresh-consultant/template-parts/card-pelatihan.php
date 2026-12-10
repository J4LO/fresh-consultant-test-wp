<?php
/**
 * Template part untuk menampilkan satu kartu program pelatihan.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id        = get_the_ID();
$tanggal_tampil = get_post_meta( $post_id, '_fc_tanggal_tampil', true );

$metode_terms   = get_the_terms( $post_id, 'metode_pelatihan' );
$kategori_terms = get_the_terms( $post_id, 'kategori_pelatihan' );
$lokasi_terms   = get_the_terms( $post_id, 'lokasi_pelatihan' );

$metode_label = '';
if ( ! empty( $metode_terms ) && ! is_wp_error( $metode_terms ) ) {
	$metode_slug  = $metode_terms[0]->slug;
	$metode_label = ( 'offline' === $metode_slug ) ? 'Offline' : $metode_terms[0]->name;
}

$kategori_label = ( ! empty( $kategori_terms ) && ! is_wp_error( $kategori_terms ) ) ? $kategori_terms[0]->name : '';
$lokasi_label   = ( ! empty( $lokasi_terms ) && ! is_wp_error( $lokasi_terms ) ) ? $lokasi_terms[0]->name : '';

$meta_parts = array_filter( array( $kategori_label, $lokasi_label ) );
$meta_line  = implode( ' | ', $meta_parts );

$fallback_thumb = FC_THEME_URI . '/assets/img/pelatihan.webp';
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'fc-training-card' ); ?>>
	<a class="fc-training-card__link" href="<?php echo esc_url( get_permalink() ); ?>">
		<div class="fc-training-card__thumb">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'medium', array( 'alt' => esc_attr( get_the_title() ) ) ); ?>
			<?php else : ?>
				<img src="<?php echo esc_url( $fallback_thumb ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy">
			<?php endif; ?>

			<?php if ( '' !== $metode_label ) : ?>
				<span class="fc-training-card__badge"><?php echo esc_html( $metode_label ); ?></span>
			<?php endif; ?>
		</div>

		<div class="fc-training-card__body">
			<h3 class="fc-training-card__title"><?php echo esc_html( get_the_title() ); ?></h3>

			<?php if ( '' !== $meta_line ) : ?>
				<p class="fc-training-card__meta"><?php echo esc_html( $meta_line ); ?></p>
			<?php endif; ?>

			<?php if ( '' !== $tanggal_tampil ) : ?>
				<p class="fc-training-card__date">
					<svg width="13" height="13" viewBox="0 0 16 16" fill="none" aria-hidden="true">
						<rect x="2" y="3" width="12" height="11" rx="2" stroke="currentColor" stroke-width="1.4"/>
						<path d="M5 1.8V4.2M11 1.8V4.2M2 6.5H14" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
					</svg>
					<span><?php echo esc_html( $tanggal_tampil ); ?></span>
				</p>
			<?php endif; ?>
		</div>
	</a>
</article>
