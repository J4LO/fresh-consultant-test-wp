<?php
/**
 * Template fallback utama tema Fresh Consultant.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section class="fc-section">
	<div class="fc-container">
		<?php if ( have_posts() ) : ?>
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'fc-entry' ); ?>>
					<header class="fc-entry-header">
						<?php if ( is_singular() ) : ?>
							<h1 class="fc-entry-title"><?php echo esc_html( get_the_title() ); ?></h1>
						<?php else : ?>
							<h2 class="fc-entry-title">
								<a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( get_the_title() ); ?></a>
							</h2>
						<?php endif; ?>
					</header>
					<div class="fc-entry-content">
						<?php the_content(); ?>
					</div>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<p><?php esc_html_e( 'Belum ada konten yang tersedia.', 'fresh-consultant' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
