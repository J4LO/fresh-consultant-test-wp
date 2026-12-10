<?php
/**
 * Header template global tema Fresh Consultant (2 mode: transparan & solid).
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fc_transparent  = fc_is_transparent_header();
$fc_header_class = $fc_transparent ? 'site-header site-header--transparent' : 'site-header site-header--solid';
$fc_search_url   = fc_get_template_page_url( 'page-pelatihan.php', home_url( '/' ) );
$fc_cta_url      = fc_get_template_page_url( 'page-pendaftaran.php', '#footer-contact' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#main-content">
		<?php esc_html_e( 'Lewati ke konten utama', 'fresh-consultant' ); ?>
	</a>

	<header class="<?php echo esc_attr( $fc_header_class ); ?>" role="banner">
		<div class="fc-container fc-header-inner">
			<div class="fc-header-brand">
				<a class="fc-brand-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<?php
					if ( has_custom_logo() ) {
						the_custom_logo();
					} else {
						$fc_logo_file = $fc_transparent ? 'logo-fresh-consultant-white.svg' : 'logo-fresh-consultant-dark.svg';
						?>
						<img
							class="fc-brand-logo-img"
							src="<?php echo esc_url( FC_THEME_URI . '/assets/img/' . $fc_logo_file ); ?>"
							alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
							width="110"
							height="56"
						>
						<?php
					}
					?>
				</a>
			</div>

			<nav class="fc-nav" aria-label="<?php esc_attr_e( 'Navigasi Utama', 'fresh-consultant' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'fc-nav-list',
						'fallback_cb'    => 'fc_primary_nav_fallback',
					)
				);
				?>
			</nav>

			<div class="fc-header-actions">
				<button
					type="button"
					class="fc-btn-icon-circle fc-search-toggle"
					aria-label="<?php esc_attr_e( 'Buka pencarian', 'fresh-consultant' ); ?>"
					aria-expanded="false"
					aria-controls="fc-header-search"
				>
					<svg width="16" height="16" viewBox="0 0 20 20" fill="none" aria-hidden="true">
						<circle cx="9" cy="9" r="6" stroke="currentColor" stroke-width="1.8"/>
						<path d="M13.5 13.5L17 17" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
					</svg>
				</button>

				<a class="fc-btn-pill fc-btn-pill--primary fc-header-cta" href="<?php echo esc_url( $fc_cta_url ); ?>">
					<?php esc_html_e( 'Hubungi Kami', 'fresh-consultant' ); ?>
				</a>

				<button
					type="button"
					class="fc-mobile-toggle"
					aria-label="<?php esc_attr_e( 'Buka menu navigasi', 'fresh-consultant' ); ?>"
					aria-expanded="false"
					aria-controls="fc-mobile-drawer"
				>
					<span class="fc-hamburger-lines" aria-hidden="true">
						<span></span>
						<span></span>
						<span></span>
					</span>
				</button>
			</div>
		</div>

		<div id="fc-header-search" class="fc-header-search" hidden>
			<div class="fc-container">
				<form class="fc-header-search-form" method="get" action="<?php echo esc_url( $fc_search_url ); ?>">
					<label for="fc-header-search-input" class="screen-reader-text">
						<?php esc_html_e( 'Cari pelatihan atau kompetensi', 'fresh-consultant' ); ?>
					</label>
					<input
						id="fc-header-search-input"
						type="search"
						name="q"
						placeholder="<?php esc_attr_e( 'Cari pelatihan atau kompetensi...', 'fresh-consultant' ); ?>"
						value="<?php echo isset( $_GET['q'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET['q'] ) ) ) : ''; ?>"
					>
					<button type="submit" class="fc-btn-pill fc-btn-pill--primary">
						<?php esc_html_e( 'Cari', 'fresh-consultant' ); ?>
					</button>
				</form>
			</div>
		</div>

		<div id="fc-mobile-drawer" class="fc-mobile-drawer" hidden>
			<div class="fc-container fc-mobile-drawer-inner">
				<nav class="fc-mobile-nav" aria-label="<?php esc_attr_e( 'Navigasi Mobile', 'fresh-consultant' ); ?>">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'     => 'fc-mobile-nav-list',
							'fallback_cb'    => 'fc_primary_nav_fallback',
						)
					);
					?>
				</nav>
				<a class="fc-btn-pill fc-btn-pill--primary fc-mobile-cta" href="<?php echo esc_url( $fc_cta_url ); ?>">
					<?php esc_html_e( 'Hubungi Kami', 'fresh-consultant' ); ?>
				</a>
			</div>
		</div>
	</header>

	<main id="main-content" class="site-main">
