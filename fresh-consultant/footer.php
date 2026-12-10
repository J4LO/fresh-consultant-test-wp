<?php
/**
 * Footer template dasar tema Fresh Consultant.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
	</main><!-- #main-content -->
	<footer class="site-footer" role="contentinfo">
		<div class="fc-container">
			<p>
				<?php
				echo esc_html(
					sprintf(
						'Copyright %s. PT FRESH GALANG MANDIRI',
						wp_date( 'Y' )
					)
				);
				?>
			</p>
		</div>
	</footer>
</div><!-- #page -->
<?php wp_footer(); ?>
</body>
</html>
