<?php
/**
 * Setup tema, enqueue aset, dan registrasi modul Fresh Consultant.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FC_THEME_VERSION', '1.0.0' );
define( 'FC_THEME_DIR', get_template_directory() );
define( 'FC_THEME_URI', get_template_directory_uri() );

/**
 * Konfigurasi fitur dasar tema.
 */
function fc_theme_setup() {
	load_theme_textdomain( 'fresh-consultant', FC_THEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 200,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Navigasi Utama', 'fresh-consultant' ),
			'footer'  => __( 'Navigasi Footer', 'fresh-consultant' ),
		)
	);
}
add_action( 'after_setup_theme', 'fc_theme_setup' );

/**
 * Enqueue font, stylesheet, dan script tema.
 */
function fc_enqueue_assets() {
	wp_enqueue_style(
		'fc-google-fonts',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'fc-theme-style',
		get_stylesheet_uri(),
		array( 'fc-google-fonts' ),
		FC_THEME_VERSION
	);

	wp_enqueue_style(
		'fc-main-style',
		FC_THEME_URI . '/assets/css/main.css',
		array( 'fc-theme-style' ),
		FC_THEME_VERSION
	);

	wp_enqueue_style(
		'fc-responsive-style',
		FC_THEME_URI . '/assets/css/responsive.css',
		array( 'fc-main-style' ),
		FC_THEME_VERSION
	);

	wp_enqueue_script(
		'fc-main-script',
		FC_THEME_URI . '/assets/js/main.js',
		array(),
		FC_THEME_VERSION,
		true
	);

	wp_localize_script(
		'fc-main-script',
		'fcAjax',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'fc_pendaftaran_nonce' ),
		)
	);

	if ( is_page_template( 'page-pendaftaran.php' ) ) {
		wp_enqueue_script(
			'fc-form-stepper',
			FC_THEME_URI . '/assets/js/form-stepper.js',
			array( 'fc-main-script' ),
			FC_THEME_VERSION,
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'fc_enqueue_assets' );

/**
 * Menentukan apakah halaman aktif menggunakan header transparan di atas hero.
 *
 * @return bool
 */
function fc_is_transparent_header() {
	$is_transparent = is_page_template( 'page-pelatihan.php' ) || is_post_type_archive( 'pelatihan' );
	return (bool) apply_filters( 'fc_is_transparent_header', $is_transparent );
}

/**
 * Mengambil URL halaman berdasarkan nama template jika sudah dibuat di wp-admin.
 *
 * @param string $template_file Nama file template (mis. 'page-pelatihan.php').
 * @param string $fallback_url  URL fallback jika halaman belum dibuat.
 * @return string
 */
function fc_get_template_page_url( $template_file, $fallback_url = '#' ) {
	$pages = get_pages(
		array(
			'meta_key'   => '_wp_page_template',
			'meta_value' => $template_file,
			'number'     => 1,
		)
	);

	if ( ! empty( $pages ) ) {
		return get_permalink( $pages[0]->ID );
	}

	return $fallback_url;
}

/**
 * Menampilkan logo SVG Fresh Consultant yang mengikuti warna teks parent.
 */
function fc_the_logo_svg() {
	?>
	<span class="fc-logo-mark" aria-hidden="true">
		<svg viewBox="0 0 184 48" width="168" height="44" fill="none" xmlns="http://www.w3.org/2000/svg">
			<circle cx="40" cy="24" r="20" stroke="currentColor" stroke-opacity="0.22" stroke-width="1.2"/>
			<circle cx="48" cy="24" r="16" stroke="currentColor" stroke-opacity="0.18" stroke-width="1.2"/>
			<path d="M10 15C28 8 52 9 68 18" stroke="currentColor" stroke-opacity="0.3" stroke-width="1.2" stroke-linecap="round"/>
			<path d="M6 34C24 41 48 40 66 30" stroke="currentColor" stroke-opacity="0.25" stroke-width="1.2" stroke-linecap="round"/>
			<text x="16" y="22" fill="currentColor" font-family="Georgia, 'Times New Roman', serif" font-size="18" font-weight="700" letter-spacing="1.2">FRESH</text>
			<text x="20" y="38" fill="currentColor" font-family="Georgia, 'Times New Roman', serif" font-size="14" font-weight="700" letter-spacing="0.8">Consultant</text>
		</svg>
	</span>
	<span class="screen-reader-text"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
	<?php
}

/**
 * Menambahkan ikon panah dropdown pada item menu utama yang memiliki submenu.
 *
 * @param string   $title Judul item menu.
 * @param WP_Post  $item  Objek post menu item.
 * @param stdClass $args  Argumen wp_nav_menu.
 * @param int      $depth Kedalaman level menu.
 * @return string
 */
function fc_nav_menu_chevron( $title, $item, $args, $depth ) {
	if ( isset( $args->theme_location ) && 'primary' === $args->theme_location && 0 === $depth ) {
		if ( in_array( 'menu-item-has-children', (array) $item->classes, true ) ) {
			$chevron = '<svg class="fc-nav-chevron" width="12" height="12" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M3 4.5L6 7.5L9 4.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>';
			return $title . $chevron;
		}
	}
	return $title;
}
add_filter( 'nav_menu_item_title', 'fc_nav_menu_chevron', 10, 4 );

/**
 * Fallback menu utama sesuai desain ketika menu wp-admin belum diatur.
 */
function fc_primary_nav_fallback() {
	$pelatihan_url   = fc_get_template_page_url( 'page-pelatihan.php', home_url( '/' ) );
	$pendaftaran_url = fc_get_template_page_url( 'page-pendaftaran.php', '#footer-contact' );
	?>
	<ul id="primary-menu" class="fc-nav-list">
		<li class="menu-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Beranda', 'fresh-consultant' ); ?></a></li>
		<li class="menu-item"><a href="#"><?php esc_html_e( 'Tentang Kami', 'fresh-consultant' ); ?></a></li>
		<li class="menu-item menu-item-has-children">
			<a href="<?php echo esc_url( $pelatihan_url ); ?>">
				<?php esc_html_e( 'Pelatihan', 'fresh-consultant' ); ?>
				<svg class="fc-nav-chevron" width="12" height="12" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M3 4.5L6 7.5L9 4.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
			</a>
			<ul class="sub-menu">
				<li><a href="<?php echo esc_url( $pelatihan_url ); ?>"><?php esc_html_e( 'Program Pelatihan', 'fresh-consultant' ); ?></a></li>
				<li><a href="<?php echo esc_url( $pendaftaran_url ); ?>"><?php esc_html_e( 'Pendaftaran Pelatihan', 'fresh-consultant' ); ?></a></li>
			</ul>
		</li>
		<li class="menu-item"><a href="#"><?php esc_html_e( 'Artikel', 'fresh-consultant' ); ?></a></li>
		<li class="menu-item"><a href="#"><?php esc_html_e( 'Aktivitas', 'fresh-consultant' ); ?></a></li>
		<li class="menu-item"><a href="#footer-contact"><?php esc_html_e( 'Kontak', 'fresh-consultant' ); ?></a></li>
	</ul>
	<?php
}

/**
 * Fallback menu footer sesuai urutan pada desain.
 */
function fc_footer_nav_fallback() {
	?>
	<ul class="fc-footer-links">
		<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Beranda', 'fresh-consultant' ); ?></a></li>
		<li><a href="#"><?php esc_html_e( 'Tentang Kami', 'fresh-consultant' ); ?></a></li>
		<li><a href="#footer-contact"><?php esc_html_e( 'Kontak', 'fresh-consultant' ); ?></a></li>
		<li><a href="#"><?php esc_html_e( 'Artikel', 'fresh-consultant' ); ?></a></li>
		<li><a href="#"><?php esc_html_e( 'Aktivitas', 'fresh-consultant' ); ?></a></li>
	</ul>
	<?php
}

/**
 * Memuat modul tema dari folder inc/ jika sudah tersedia.
 */
$fc_includes = array(
	'/inc/cpt-pelatihan.php',
	'/inc/cpt-pendaftaran.php',
	'/inc/ajax-form.php',
);

foreach ( $fc_includes as $fc_file ) {
	$fc_filepath = FC_THEME_DIR . $fc_file;
	if ( file_exists( $fc_filepath ) ) {
		require_once $fc_filepath;
	}
}
