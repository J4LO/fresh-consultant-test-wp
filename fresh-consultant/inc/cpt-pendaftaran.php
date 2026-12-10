<?php
/**
 * Custom Post Type 'pendaftaran' untuk menyimpan hasil pengisian form
 * dari halaman Pendaftaran Pelatihan maupun form sidebar Detail Pelatihan.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registrasi CPT internal 'pendaftaran' (hanya tampil di wp-admin).
 */
function fc_register_cpt_pendaftaran() {
	$labels = array(
		'name'               => __( 'Pendaftaran', 'fresh-consultant' ),
		'singular_name'      => __( 'Pendaftaran', 'fresh-consultant' ),
		'menu_name'          => __( 'Pendaftaran', 'fresh-consultant' ),
		'edit_item'          => __( 'Detail Pendaftaran', 'fresh-consultant' ),
		'view_item'          => __( 'Lihat Pendaftaran', 'fresh-consultant' ),
		'search_items'       => __( 'Cari Pendaftaran', 'fresh-consultant' ),
		'not_found'          => __( 'Belum ada data pendaftaran.', 'fresh-consultant' ),
		'not_found_in_trash' => __( 'Tidak ada pendaftaran di sampah.', 'fresh-consultant' ),
	);

	register_post_type(
		'pendaftaran',
		array(
			'labels'          => $labels,
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_icon'       => 'dashicons-clipboard',
			'capability_type' => 'post',
			'supports'        => array( 'title' ),
		)
	);
}
add_action( 'init', 'fc_register_cpt_pendaftaran' );

/**
 * Menambahkan Meta Box detail data pendaftar di wp-admin.
 */
function fc_add_pendaftaran_meta_boxes() {
	add_meta_box(
		'fc_pendaftaran_detail',
		__( 'Detail Data Pendaftaran', 'fresh-consultant' ),
		'fc_render_pendaftaran_meta_box',
		'pendaftaran',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'fc_add_pendaftaran_meta_boxes' );

/**
 * Menampilkan seluruh field pendaftaran di editor admin.
 *
 * @param WP_Post $post Objek post pendaftaran.
 */
function fc_render_pendaftaran_meta_box( $post ) {
	$fields = array(
		'_fc_pendaftaran_sumber'     => __( 'Sumber Form', 'fresh-consultant' ),
		'_fc_pendaftaran_judul'      => __( 'Judul Pelatihan', 'fresh-consultant' ),
		'_fc_pendaftaran_peserta'    => __( 'Jumlah Peserta', 'fresh-consultant' ),
		'_fc_pendaftaran_perusahaan' => __( 'Nama Perusahaan', 'fresh-consultant' ),
		'_fc_pendaftaran_metode'     => __( 'Metode', 'fresh-consultant' ),
		'_fc_pendaftaran_lokasi'     => __( 'Lokasi', 'fresh-consultant' ),
		'_fc_pendaftaran_tanggal'    => __( 'Rencana Tanggal', 'fresh-consultant' ),
		'_fc_pendaftaran_nama_pic'   => __( 'Nama PIC / Lengkap', 'fresh-consultant' ),
		'_fc_pendaftaran_email'      => __( 'Email', 'fresh-consultant' ),
		'_fc_pendaftaran_telepon'    => __( 'Telepon / No HP', 'fresh-consultant' ),
		'_fc_pendaftaran_catatan'    => __( 'Catatan / Pesan', 'fresh-consultant' ),
	);
	?>
	<table class="form-table" role="presentation">
		<tbody>
			<?php foreach ( $fields as $meta_key => $label ) : ?>
				<?php $value = get_post_meta( $post->ID, $meta_key, true ); ?>
				<tr>
					<th scope="row"><?php echo esc_html( $label ); ?></th>
					<td>
						<?php
						if ( '' !== $value ) {
							echo nl2br( esc_html( (string) $value ) );
						} else {
							echo '<em>-</em>';
						}
						?>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<?php
}

/**
 * Menyesuaikan kolom daftar CPT 'pendaftaran' di wp-admin.
 *
 * @param array $columns Kolom bawaan WordPress.
 * @return array
 */
function fc_pendaftaran_admin_columns( $columns ) {
	return array(
		'cb'         => $columns['cb'],
		'title'      => __( 'Pendaftar / Perusahaan', 'fresh-consultant' ),
		'pelatihan'  => __( 'Judul Pelatihan', 'fresh-consultant' ),
		'peserta'    => __( 'Peserta', 'fresh-consultant' ),
		'metode'     => __( 'Metode', 'fresh-consultant' ),
		'kontak'     => __( 'Kontak PIC', 'fresh-consultant' ),
		'date'       => $columns['date'],
	);
}
add_filter( 'manage_pendaftaran_posts_columns', 'fc_pendaftaran_admin_columns' );

/**
 * Mengisi nilai kolom kustom pada daftar CPT 'pendaftaran'.
 *
 * @param string $column  Nama kolom.
 * @param int    $post_id ID post pendaftaran.
 */
function fc_pendaftaran_admin_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'pelatihan':
			$judul = get_post_meta( $post_id, '_fc_pendaftaran_judul', true );
			echo esc_html( $judul ? $judul : '-' );
			break;

		case 'peserta':
			$peserta = get_post_meta( $post_id, '_fc_pendaftaran_peserta', true );
			echo esc_html( $peserta ? $peserta . ' orang' : '-' );
			break;

		case 'metode':
			$metode = get_post_meta( $post_id, '_fc_pendaftaran_metode', true );
			echo esc_html( $metode ? $metode : '-' );
			break;

		case 'kontak':
			$pic     = get_post_meta( $post_id, '_fc_pendaftaran_nama_pic', true );
			$email   = get_post_meta( $post_id, '_fc_pendaftaran_email', true );
			$telepon = get_post_meta( $post_id, '_fc_pendaftaran_telepon', true );
			echo esc_html( $pic ? $pic : '-' );
			if ( $email ) {
				echo '<br><small>' . esc_html( $email ) . '</small>';
			}
			if ( $telepon ) {
				echo '<br><small>' . esc_html( $telepon ) . '</small>';
			}
			break;
	}
}
add_action( 'manage_pendaftaran_posts_custom_column', 'fc_pendaftaran_admin_column_content', 10, 2 );
