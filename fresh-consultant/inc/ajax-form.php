<?php
/**
 * Handler AJAX pendaftaran pelatihan (form 3 langkah & form sidebar detail),
 * penyimpanan ke CPT 'pendaftaran', serta konfigurasi opsional Mailpit.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Mengarahkan PHPMailer ke container Mailpit pada lingkungan Docker jika host tersedia.
 *
 * @param PHPMailer\PHPMailer\PHPMailer $phpmailer Instance PHPMailer WordPress.
 */
function fc_configure_mailpit_phpmailer( $phpmailer ) {
	$resolved = gethostbyname( 'mailpit' );
	if ( $resolved && 'mailpit' !== $resolved ) {
		$phpmailer->isSMTP();
		$phpmailer->Host       = 'mailpit';
		$phpmailer->Port       = 1025;
		$phpmailer->SMTPAuth   = false;
		$phpmailer->SMTPSecure = '';
	}
}
add_action( 'phpmailer_init', 'fc_configure_mailpit_phpmailer' );

/**
 * Mengganti alamat From bawaan WordPress (wordpress@localhost) yang ditolak PHPMailer.
 *
 * @param string $email Alamat pengirim bawaan.
 * @return string
 */
function fc_default_mail_from( $email ) {
	if ( empty( $email ) || false !== strpos( $email, '@localhost' ) ) {
		return 'noreply@freshconsultant.local';
	}
	return $email;
}
add_filter( 'wp_mail_from', 'fc_default_mail_from' );

/**
 * Mengatur nama pengirim email notifikasi tema.
 *
 * @return string
 */
function fc_default_mail_from_name() {
	return 'Fresh Consultant';
}
add_filter( 'wp_mail_from_name', 'fc_default_mail_from_name' );

/**
 * Memproses pengiriman form pendaftaran via AJAX dengan validasi nonce & sanitasi lengkap.
 */
function fc_handle_ajax_pendaftaran() {
	if ( ! check_ajax_referer( 'fc_pendaftaran_nonce', 'nonce', false ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Sesi formulir tidak valid atau kedaluwarsa. Silakan muat ulang halaman.', 'fresh-consultant' ),
			),
			403
		);
	}

	$sumber_form     = isset( $_POST['sumber_form'] ) ? sanitize_text_field( wp_unslash( $_POST['sumber_form'] ) ) : 'Form 3 Langkah';
	$judul_pelatihan = isset( $_POST['judul_pelatihan'] ) ? sanitize_text_field( wp_unslash( $_POST['judul_pelatihan'] ) ) : '';
	$jumlah_raw      = isset( $_POST['jumlah_peserta'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['jumlah_peserta'] ) ) ) : '';
	$jumlah_peserta  = ( '' !== $jumlah_raw ) ? absint( $jumlah_raw ) : 0;
	$nama_perusahaan = isset( $_POST['nama_perusahaan'] ) ? sanitize_text_field( wp_unslash( $_POST['nama_perusahaan'] ) ) : '';
	$metode          = isset( $_POST['metode'] ) ? sanitize_text_field( wp_unslash( $_POST['metode'] ) ) : '';
	$lokasi          = isset( $_POST['lokasi'] ) ? sanitize_text_field( wp_unslash( $_POST['lokasi'] ) ) : '';
	$rencana_tanggal = isset( $_POST['rencana_tanggal'] ) ? sanitize_text_field( wp_unslash( $_POST['rencana_tanggal'] ) ) : '';
	$catatan         = isset( $_POST['catatan'] ) ? sanitize_textarea_field( wp_unslash( $_POST['catatan'] ) ) : '';
	$nama_pic        = isset( $_POST['nama_pic'] ) ? sanitize_text_field( wp_unslash( $_POST['nama_pic'] ) ) : '';
	$email           = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$telepon         = isset( $_POST['telepon'] ) ? sanitize_text_field( wp_unslash( $_POST['telepon'] ) ) : '';

	$errors = array();

	if ( '' === $nama_perusahaan ) {
		$errors['nama_perusahaan'] = __( 'Nama perusahaan wajib diisi.', 'fresh-consultant' );
	}

	if ( '' !== $jumlah_raw && $jumlah_peserta < 1 ) {
		$errors['jumlah_peserta'] = __( 'Jumlah peserta minimal 1 orang.', 'fresh-consultant' );
	}

	if ( '' === $nama_pic ) {
		$errors['nama_pic'] = __( 'Nama lengkap / PIC wajib diisi.', 'fresh-consultant' );
	}

	if ( '' === $email || ! is_email( $email ) ) {
		$errors['email'] = __( 'Masukkan alamat email yang valid.', 'fresh-consultant' );
	}

	if ( '' === $telepon ) {
		$errors['telepon'] = __( 'Nomor telepon / HP wajib diisi.', 'fresh-consultant' );
	}

	if ( 'Form Detail Pelatihan' === $sumber_form ) {
		if ( '' === $judul_pelatihan ) {
			$errors['judul_pelatihan'] = __( 'Judul pelatihan wajib diisi.', 'fresh-consultant' );
		}
		if ( '' === $catatan ) {
			$errors['catatan'] = __( 'Pesan wajib diisi.', 'fresh-consultant' );
		}
	}

	if ( ! empty( $errors ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Mohon periksa kembali isian yang ditandai merah.', 'fresh-consultant' ),
				'errors'  => $errors,
			),
			422
		);
	}

	$post_title = sprintf( '%s — %s', $nama_perusahaan, $nama_pic );
	$post_id    = wp_insert_post(
		array(
			'post_type'   => 'pendaftaran',
			'post_title'  => $post_title,
			'post_status' => 'publish',
		)
	);

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		wp_send_json_error(
			array(
				'message' => __( 'Gagal menyimpan data pendaftaran. Silakan coba lagi.', 'fresh-consultant' ),
			),
			500
		);
	}

	update_post_meta( $post_id, '_fc_pendaftaran_sumber', $sumber_form );
	update_post_meta( $post_id, '_fc_pendaftaran_judul', $judul_pelatihan );
	update_post_meta( $post_id, '_fc_pendaftaran_peserta', $jumlah_peserta > 0 ? $jumlah_peserta : '' );
	update_post_meta( $post_id, '_fc_pendaftaran_perusahaan', $nama_perusahaan );
	update_post_meta( $post_id, '_fc_pendaftaran_metode', $metode );
	update_post_meta( $post_id, '_fc_pendaftaran_lokasi', $lokasi );
	update_post_meta( $post_id, '_fc_pendaftaran_tanggal', $rencana_tanggal );
	update_post_meta( $post_id, '_fc_pendaftaran_catatan', $catatan );
	update_post_meta( $post_id, '_fc_pendaftaran_nama_pic', $nama_pic );
	update_post_meta( $post_id, '_fc_pendaftaran_email', $email );
	update_post_meta( $post_id, '_fc_pendaftaran_telepon', $telepon );

	// Kirim notifikasi email opsional (ditangkap Mailpit di Docker).
	$admin_email = get_option( 'admin_email' );
	$subject     = sprintf( '[Fresh Consultant] Pendaftaran Pelatihan Baru: %s', $nama_perusahaan );
	$body        = sprintf(
		"Sumber Form: %s\nJudul Pelatihan: %s\nJumlah Peserta: %s\nNama Perusahaan: %s\nMetode: %s\nLokasi: %s\nRencana Tanggal: %s\nNama PIC: %s\nEmail: %s\nTelepon: %s\nCatatan:\n%s\n",
		$sumber_form,
		$judul_pelatihan ? $judul_pelatihan : '-',
		$jumlah_peserta > 0 ? (string) $jumlah_peserta : '-',
		$nama_perusahaan,
		$metode ? $metode : '-',
		$lokasi ? $lokasi : '-',
		$rencana_tanggal ? $rencana_tanggal : '-',
		$nama_pic,
		$email,
		$telepon,
		$catatan ? $catatan : '-'
	);

	$mail_sent = false;
	if ( is_email( $admin_email ) ) {
		$headers   = array( 'Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $nama_pic . ' <' . $email . '>' );
		$mail_sent = (bool) wp_mail( $admin_email, $subject, $body, $headers );
	}

	wp_send_json_success(
		array(
			'message'   => __( 'Pendaftaran berhasil dikirim! Tim Fresh Consultant akan segera menghubungi Anda.', 'fresh-consultant' ),
			'post_id'   => $post_id,
			'mail_sent' => $mail_sent,
		)
	);
}
add_action( 'wp_ajax_fc_submit_pendaftaran', 'fc_handle_ajax_pendaftaran' );
add_action( 'wp_ajax_nopriv_fc_submit_pendaftaran', 'fc_handle_ajax_pendaftaran' );
