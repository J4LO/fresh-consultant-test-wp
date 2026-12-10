<?php
/**
 * Footer template global tema Fresh Consultant.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
	</main><!-- #main-content -->

	<footer id="footer-contact" class="site-footer" role="contentinfo">
		<div class="fc-container">
			<div class="fc-footer-grid">
				<div class="fc-footer-company">
					<a class="fc-footer-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
						<?php fc_the_logo_svg(); ?>
					</a>

					<h2 class="fc-footer-company-name">
						<?php esc_html_e( 'PT FRESH GALANG MANDIRI', 'fresh-consultant' ); ?>
					</h2>

					<hr class="fc-footer-divider">

					<p class="fc-footer-address">
						<?php esc_html_e( 'No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162', 'fresh-consultant' ); ?>
					</p>

					<hr class="fc-footer-divider">

					<div class="fc-footer-badges">
						<div class="fc-badge-group">
							<span class="fc-badge-label"><?php esc_html_e( 'Terdaftar di', 'fresh-consultant' ); ?></span>
							<div class="fc-badge-items">
								<span class="fc-badge-pill" aria-label="<?php esc_attr_e( 'ALPK3 INDONESIA', 'fresh-consultant' ); ?>">
									<svg viewBox="0 0 132 36" width="124" height="34" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
										<rect width="132" height="36" rx="18" fill="#FFFFFF"/>
										<circle cx="24" cy="18" r="9" fill="#16A34A"/>
										<circle cx="24" cy="18" r="4" fill="#FFFFFF"/>
										<text x="39" y="16" fill="#0F172A" font-family="Arial, sans-serif" font-size="8.5" font-weight="800">ALPK3</text>
										<text x="39" y="26" fill="#0F172A" font-family="Arial, sans-serif" font-size="8.5" font-weight="800">INDONESIA</text>
									</svg>
								</span>
							</div>
						</div>

						<div class="fc-badge-group">
							<span class="fc-badge-label"><?php esc_html_e( 'Tersertifikasi', 'fresh-consultant' ); ?></span>
							<div class="fc-badge-items">
								<span class="fc-badge-iso" aria-label="<?php esc_attr_e( 'Sertifikasi ISO 9001:2015', 'fresh-consultant' ); ?>">
									<svg viewBox="0 0 42 42" width="40" height="40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
										<rect width="42" height="42" rx="6" fill="#FFFFFF"/>
										<circle cx="21" cy="21" r="15" stroke="#0F172A" stroke-width="1.5"/>
										<text x="21" y="20" text-anchor="middle" fill="#0F172A" font-family="Arial, sans-serif" font-size="7.5" font-weight="800">ISO</text>
										<text x="21" y="28" text-anchor="middle" fill="#15479C" font-family="Arial, sans-serif" font-size="5" font-weight="700">9001:2015</text>
									</svg>
								</span>
								<span class="fc-badge-iso" aria-label="<?php esc_attr_e( 'Sertifikasi ISO 45001:2018', 'fresh-consultant' ); ?>">
									<svg viewBox="0 0 42 42" width="40" height="40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
										<rect width="42" height="42" rx="6" fill="#FFFFFF"/>
										<circle cx="21" cy="21" r="15" stroke="#0F172A" stroke-width="1.5"/>
										<text x="21" y="20" text-anchor="middle" fill="#0F172A" font-family="Arial, sans-serif" font-size="7.5" font-weight="800">ISO</text>
										<text x="21" y="28" text-anchor="middle" fill="#15479C" font-family="Arial, sans-serif" font-size="5" font-weight="700">45001:2018</text>
									</svg>
								</span>
							</div>
						</div>
					</div>
				</div>

				<div class="fc-footer-nav-col">
					<h3 class="fc-footer-heading"><?php esc_html_e( 'Navigasi', 'fresh-consultant' ); ?></h3>
					<nav aria-label="<?php esc_attr_e( 'Navigasi Footer', 'fresh-consultant' ); ?>">
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'footer',
								'container'      => false,
								'menu_class'     => 'fc-footer-links',
								'fallback_cb'    => 'fc_footer_nav_fallback',
							)
						);
						?>
					</nav>
				</div>

				<div class="fc-footer-help-col">
					<h3 class="fc-footer-heading"><?php esc_html_e( 'Butuh bantuan?', 'fresh-consultant' ); ?></h3>
					<ul class="fc-footer-contact-list">
						<li>
							<a class="fc-footer-contact-item" href="tel:+622744221986">
								<span class="fc-social-circle" aria-hidden="true">
									<svg width="18" height="18" viewBox="0 0 24 24" fill="none">
										<path d="M22 16.92V19.92C22.0011 20.1985 21.9441 20.4742 21.8325 20.7294C21.7209 20.9845 21.5573 21.2136 21.3521 21.4019C21.1469 21.5901 20.9046 21.7335 20.6407 21.8227C20.3769 21.9119 20.0974 21.9451 19.82 21.92C16.7428 21.5856 13.787 20.5341 11.19 18.85C8.77383 17.3147 6.72534 15.2662 5.19 12.85C3.49998 10.2412 2.44824 7.27099 2.12 4.18C2.09501 3.90347 2.12788 3.62476 2.2165 3.36162C2.30513 3.09849 2.44757 2.85669 2.63477 2.65162C2.82196 2.44655 3.04981 2.28271 3.30379 2.17052C3.55778 2.05833 3.83234 2.00026 4.11 2H7.11C7.59531 1.99522 8.06579 2.16708 8.43376 2.48353C8.80173 2.79999 9.04208 3.23945 9.11 3.72C9.23662 4.68007 9.47145 5.62273 9.81 6.53C9.94455 6.88792 9.97366 7.27691 9.89391 7.65088C9.81415 8.02485 9.62886 8.36811 9.36 8.64L8.09 9.91C9.51356 12.4135 11.5865 14.4864 14.09 15.91L15.36 14.64C15.6319 14.3711 15.9752 14.1858 16.3491 14.1061C16.7231 14.0263 17.1121 14.0554 17.47 14.19C18.3773 14.5286 19.3199 14.7634 20.28 14.89C20.7658 14.9585 21.2094 15.2032 21.5265 15.5775C21.8437 15.9518 22.0122 16.4296 22 16.92Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
									</svg>
								</span>
								<span class="fc-footer-contact-text">
									<span class="fc-footer-contact-label"><?php esc_html_e( 'Kontak', 'fresh-consultant' ); ?></span>
									<span class="fc-footer-contact-value"><?php esc_html_e( '(0274) 422-1986', 'fresh-consultant' ); ?></span>
								</span>
							</a>
						</li>
						<li>
							<a class="fc-footer-contact-item" href="mailto:fresh_consultant@yahoo.com">
								<span class="fc-social-circle" aria-hidden="true">
									<svg width="18" height="18" viewBox="0 0 24 24" fill="none">
										<rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.8"/>
										<path d="M3 7L12 13L21 7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
									</svg>
								</span>
								<span class="fc-footer-contact-text">
									<span class="fc-footer-contact-label"><?php esc_html_e( 'Email', 'fresh-consultant' ); ?></span>
									<span class="fc-footer-contact-value">fresh_consultant@yahoo.com</span>
								</span>
							</a>
						</li>
					</ul>
				</div>
			</div>

			<div class="fc-footer-bottom">
				<p class="fc-footer-copyright">
					<?php
					echo esc_html(
						sprintf(
							'Copyright %s. PT FRESH GALANG MANDIRI',
							wp_date( 'Y' )
						)
					);
					?>
				</p>

				<ul class="fc-footer-socials" aria-label="<?php esc_attr_e( 'Media Sosial', 'fresh-consultant' ); ?>">
					<li>
						<a class="fc-social-circle fc-social-circle--sm" href="#" aria-label="LinkedIn">
							<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
								<path d="M6.94 8.5H3.56V19.5H6.94V8.5ZM5.25 3.5C4.14 3.5 3.25 4.39 3.25 5.5C3.25 6.6 4.14 7.5 5.25 7.5C6.35 7.5 7.25 6.6 7.25 5.5C7.25 4.39 6.35 3.5 5.25 3.5ZM20.44 13.02C20.44 9.88 18.76 8.22 16.16 8.22C14.37 8.22 13.48 9.2 13.02 9.93V8.5H9.65C9.7 9.48 9.65 19.5 9.65 19.5H13.02V13.36C13.02 13.02 13.05 12.69 13.15 12.45C13.42 11.78 14.03 11.09 15.07 11.09C16.41 11.09 17.06 12.11 17.06 13.6V19.5H20.44V13.02Z"/>
							</svg>
						</a>
					</li>
					<li>
						<a class="fc-social-circle fc-social-circle--sm" href="#" aria-label="Instagram">
							<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
								<rect x="3" y="3" width="18" height="18" rx="5"/>
								<circle cx="12" cy="12" r="4"/>
								<circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>
							</svg>
						</a>
					</li>
					<li>
						<a class="fc-social-circle fc-social-circle--sm" href="#" aria-label="Facebook">
							<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
								<path d="M14 13.5H16.5L17.5 9.5H14V7.5C14 6.47 14 5.5 16 5.5H17.5V2.14C17.174 2.097 15.943 2 14.643 2C11.928 2 10 3.657 10 6.7V9.5H7V13.5H10V22H14V13.5Z"/>
							</svg>
						</a>
					</li>
					<li>
						<a class="fc-social-circle fc-social-circle--sm" href="#" aria-label="YouTube">
							<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
								<path d="M21.58 7.19C21.35 6.33 20.67 5.65 19.81 5.42C18.25 5 12 5 12 5C12 5 5.75 5 4.19 5.42C3.33 5.65 2.65 6.33 2.42 7.19C2 8.75 2 12 2 12C2 12 2 15.25 2.42 16.81C2.65 17.67 3.33 18.35 4.19 18.58C5.75 19 12 19 12 19C12 19 18.25 19 19.81 18.58C20.67 18.35 21.35 17.67 21.58 16.81C22 15.25 22 12 22 12C22 12 22 8.75 21.58 7.19ZM10 15V9L15.2 12L10 15Z"/>
							</svg>
						</a>
					</li>
					<li>
						<a class="fc-social-circle fc-social-circle--sm" href="#" aria-label="TikTok">
							<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
								<path d="M16.6 5.82C15.92 5.04 15.54 4.04 15.54 3H12.45V15.4C12.42 16.79 11.29 17.91 9.9 17.91C8.49 17.91 7.35 16.77 7.35 15.36C7.35 13.68 8.98 12.42 10.65 12.95V9.8C7.2 9.34 4.25 12.02 4.25 15.36C4.25 18.49 6.79 21 9.9 21C13.02 21 15.54 18.48 15.54 15.36V9.01C16.79 9.91 18.32 10.44 19.95 10.44V7.35C19.95 7.35 18.07 7.44 16.6 5.82Z"/>
							</svg>
						</a>
					</li>
				</ul>
			</div>
		</div>
	</footer>
</div><!-- #page -->
<?php wp_footer(); ?>
</body>
</html>
