<?php
/**
 * Custom Post Type 'pelatihan', taxonomy terkait, meta box detail pelatihan,
 * serta helper parsing meta untuk template Program Pelatihan & Detail Pelatihan.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registrasi CPT 'pelatihan' dan seluruh taxonomy pendukung filter.
 */
function fc_register_cpt_pelatihan() {
	$labels = array(
		'name'               => __( 'Pelatihan', 'fresh-consultant' ),
		'singular_name'      => __( 'Pelatihan', 'fresh-consultant' ),
		'menu_name'          => __( 'Pelatihan', 'fresh-consultant' ),
		'add_new'            => __( 'Tambah Pelatihan', 'fresh-consultant' ),
		'add_new_item'       => __( 'Tambah Program Pelatihan', 'fresh-consultant' ),
		'edit_item'          => __( 'Edit Program Pelatihan', 'fresh-consultant' ),
		'new_item'           => __( 'Pelatihan Baru', 'fresh-consultant' ),
		'view_item'          => __( 'Lihat Pelatihan', 'fresh-consultant' ),
		'search_items'       => __( 'Cari Pelatihan', 'fresh-consultant' ),
		'not_found'          => __( 'Belum ada program pelatihan.', 'fresh-consultant' ),
		'not_found_in_trash' => __( 'Tidak ada pelatihan di sampah.', 'fresh-consultant' ),
	);

	register_post_type(
		'pelatihan',
		array(
			'labels'       => $labels,
			'public'       => true,
			'has_archive'  => true,
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-welcome-learn-more',
			'rewrite'      => array(
				'slug'       => 'pelatihan',
				'with_front' => false,
			),
			'supports'     => array( 'title', 'editor', 'thumbnail' ),
		)
	);

	$taxonomies = array(
		'jenis_sertifikasi'  => array(
			'singular' => __( 'Jenis Sertifikasi', 'fresh-consultant' ),
			'plural'   => __( 'Jenis Sertifikasi', 'fresh-consultant' ),
			'slug'     => 'jenis-sertifikasi',
		),
		'kategori_pelatihan' => array(
			'singular' => __( 'Kategori Pelatihan', 'fresh-consultant' ),
			'plural'   => __( 'Kategori Pelatihan', 'fresh-consultant' ),
			'slug'     => 'kategori-pelatihan',
		),
		'metode_pelatihan'   => array(
			'singular' => __( 'Metode Pelatihan', 'fresh-consultant' ),
			'plural'   => __( 'Metode Pelatihan', 'fresh-consultant' ),
			'slug'     => 'metode-pelatihan',
		),
		'lokasi_pelatihan'   => array(
			'singular' => __( 'Lokasi Pelatihan', 'fresh-consultant' ),
			'plural'   => __( 'Lokasi Pelatihan', 'fresh-consultant' ),
			'slug'     => 'lokasi-pelatihan',
		),
	);

	foreach ( $taxonomies as $tax_key => $tax_cfg ) {
		register_taxonomy(
			$tax_key,
			'pelatihan',
			array(
				'labels'            => array(
					'name'          => $tax_cfg['plural'],
					'singular_name' => $tax_cfg['singular'],
					'search_items'  => sprintf( __( 'Cari %s', 'fresh-consultant' ), $tax_cfg['plural'] ),
					'all_items'     => sprintf( __( 'Semua %s', 'fresh-consultant' ), $tax_cfg['plural'] ),
					'edit_item'     => sprintf( __( 'Edit %s', 'fresh-consultant' ), $tax_cfg['singular'] ),
					'add_new_item'  => sprintf( __( 'Tambah %s', 'fresh-consultant' ), $tax_cfg['singular'] ),
				),
				'hierarchical'      => true,
				'public'            => true,
				'show_ui'           => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => array( 'slug' => $tax_cfg['slug'] ),
			)
		);
	}
}
add_action( 'init', 'fc_register_cpt_pelatihan' );

/**
 * Memastikan term dasar taxonomy tersedia saat tema aktif.
 */
function fc_ensure_default_pelatihan_terms() {
	$defaults = array(
		'jenis_sertifikasi'  => array(
			'sertifikasi'     => 'Sertifikasi',
			'non-sertifikasi' => 'Non Sertifikasi',
		),
		'kategori_pelatihan' => array(
			'k3-safety'         => 'K3 & Safety',
			'lingkungan-k3l'    => 'Lingkungan & K3L',
			'manajemen-mutu'    => 'Manajemen Mutu',
		),
		'metode_pelatihan'   => array(
			'online'  => 'Online',
			'offline' => 'Tatap Muka (Offline)',
		),
		'lokasi_pelatihan'   => array(
			'yogyakarta' => 'Yogyakarta',
			'jakarta'    => 'Jakarta',
			'surabaya'   => 'Surabaya',
		),
	);

	foreach ( $defaults as $taxonomy => $terms ) {
		if ( ! taxonomy_exists( $taxonomy ) ) {
			continue;
		}
		foreach ( $terms as $slug => $name ) {
			if ( ! term_exists( $slug, $taxonomy ) ) {
				wp_insert_term( $name, $taxonomy, array( 'slug' => $slug ) );
			}
		}
	}
}

/**
 * Flush rewrite rules dan buat term default saat tema diaktifkan.
 */
function fc_theme_activation_setup() {
	fc_register_cpt_pelatihan();
	fc_ensure_default_pelatihan_terms();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'fc_theme_activation_setup' );

/**
 * Mendaftarkan Meta Box untuk informasi kartu dan detail pelatihan.
 */
function fc_add_pelatihan_meta_boxes() {
	add_meta_box(
		'fc_pelatihan_meta',
		__( 'Informasi & Detail Program Pelatihan', 'fresh-consultant' ),
		'fc_render_pelatihan_meta_box',
		'pelatihan',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'fc_add_pelatihan_meta_boxes' );

/**
 * Render form Meta Box pada editor CPT 'pelatihan'.
 *
 * @param WP_Post $post Objek post saat ini.
 */
function fc_render_pelatihan_meta_box( $post ) {
	wp_nonce_field( 'fc_save_pelatihan_meta', 'fc_pelatihan_meta_nonce' );

	$tanggal_tampil  = get_post_meta( $post->ID, '_fc_tanggal_tampil', true );
	$tanggal_mulai   = get_post_meta( $post->ID, '_fc_tanggal_mulai', true );
	$info_sertifikat = get_post_meta( $post->ID, '_fc_info_sertifikat', true );
	$modul_kurikulum = get_post_meta( $post->ID, '_fc_modul_kurikulum', true );
	$persyaratan     = get_post_meta( $post->ID, '_fc_persyaratan', true );
	$fasilitas       = get_post_meta( $post->ID, '_fc_fasilitas', true );
	$training_method = get_post_meta( $post->ID, '_fc_training_method', true );
	$jadwal_tersedia = get_post_meta( $post->ID, '_fc_jadwal_tersedia', true );
	?>
	<style>
		.fc-meta-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px; }
		.fc-meta-field { margin-bottom: 16px; }
		.fc-meta-field label { display: block; font-weight: 600; margin-bottom: 6px; }
		.fc-meta-field input[type="text"],
		.fc-meta-field input[type="date"],
		.fc-meta-field textarea { width: 100%; }
		.fc-meta-hint { margin: 4px 0 0; color: #64748b; font-size: 12px; }
	</style>

	<div class="fc-meta-grid">
		<div class="fc-meta-field">
			<label for="fc_tanggal_tampil"><?php esc_html_e( 'Tanggal Tampil (Kartu & Detail)', 'fresh-consultant' ); ?></label>
			<input type="text" id="fc_tanggal_tampil" name="fc_tanggal_tampil" value="<?php echo esc_attr( $tanggal_tampil ); ?>" placeholder="Contoh: 12 September 2026 atau 2 - 4 September 2026">
		</div>
		<div class="fc-meta-field">
			<label for="fc_tanggal_mulai"><?php esc_html_e( 'Tanggal Mulai (Untuk Urutkan)', 'fresh-consultant' ); ?></label>
			<input type="date" id="fc_tanggal_mulai" name="fc_tanggal_mulai" value="<?php echo esc_attr( $tanggal_mulai ); ?>">
		</div>
	</div>

	<div class="fc-meta-field">
		<label for="fc_info_sertifikat"><?php esc_html_e( 'Banner Info Sertifikat', 'fresh-consultant' ); ?></label>
		<input type="text" id="fc_info_sertifikat" name="fc_info_sertifikat" value="<?php echo esc_attr( $info_sertifikat ); ?>" placeholder="Contoh: Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)">
	</div>

	<div class="fc-meta-field">
		<label for="fc_modul_kurikulum"><?php esc_html_e( 'Modul yang Dipelajari (Kurikulum)', 'fresh-consultant' ); ?></label>
		<textarea id="fc_modul_kurikulum" name="fc_modul_kurikulum" rows="7" placeholder="## Kelompok Dasar&#10;Peraturan Perundang-Undangan K3 (2JP)&#10;&#10;## Kelompok Penunjang&#10;Teori dan Praktek Penyelamatan (2JP)"><?php echo esc_textarea( $modul_kurikulum ); ?></textarea>
		<p class="fc-meta-hint"><?php esc_html_e( 'Awali judul kelompok dengan "## " lalu tulis daftar materi per baris di bawahnya.', 'fresh-consultant' ); ?></p>
	</div>

	<div class="fc-meta-grid">
		<div class="fc-meta-field">
			<label for="fc_persyaratan"><?php esc_html_e( 'Persyaratan Peserta (1 poin per baris)', 'fresh-consultant' ); ?></label>
			<textarea id="fc_persyaratan" name="fc_persyaratan" rows="5"><?php echo esc_textarea( $persyaratan ); ?></textarea>
		</div>
		<div class="fc-meta-field">
			<label for="fc_fasilitas"><?php esc_html_e( 'Fasilitas (1 poin per baris)', 'fresh-consultant' ); ?></label>
			<textarea id="fc_fasilitas" name="fc_fasilitas" rows="5"><?php echo esc_textarea( $fasilitas ); ?></textarea>
		</div>
	</div>

	<div class="fc-meta-grid">
		<div class="fc-meta-field">
			<label for="fc_training_method"><?php esc_html_e( 'Training Method (1 poin per baris)', 'fresh-consultant' ); ?></label>
			<textarea id="fc_training_method" name="fc_training_method" rows="5"><?php echo esc_textarea( $training_method ); ?></textarea>
		</div>
		<div class="fc-meta-field">
			<label for="fc_jadwal_tersedia"><?php esc_html_e( 'Jadwal Pelatihan Tersedia (Tanggal | Tempat | Kota)', 'fresh-consultant' ); ?></label>
			<textarea id="fc_jadwal_tersedia" name="fc_jadwal_tersedia" rows="5" placeholder="12 - 16 Agustus 2026 | - | Yogyakarta"><?php echo esc_textarea( $jadwal_tersedia ); ?></textarea>
			<p class="fc-meta-hint"><?php esc_html_e( 'Pisahkan kolom dengan tanda "|" per baris.', 'fresh-consultant' ); ?></p>
		</div>
	</div>
	<?php
}

/**
 * Menyimpan data Meta Box CPT 'pelatihan' dengan validasi nonce dan sanitasi.
 *
 * @param int $post_id ID post yang disimpan.
 */
function fc_save_pelatihan_meta( $post_id ) {
	if ( ! isset( $_POST['fc_pelatihan_meta_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['fc_pelatihan_meta_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'fc_save_pelatihan_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$text_fields = array(
		'fc_tanggal_tampil'  => '_fc_tanggal_tampil',
		'fc_tanggal_mulai'   => '_fc_tanggal_mulai',
		'fc_info_sertifikat' => '_fc_info_sertifikat',
	);

	foreach ( $text_fields as $input_key => $meta_key ) {
		if ( isset( $_POST[ $input_key ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_text_field( wp_unslash( $_POST[ $input_key ] ) ) );
		}
	}

	$textarea_fields = array(
		'fc_modul_kurikulum' => '_fc_modul_kurikulum',
		'fc_persyaratan'     => '_fc_persyaratan',
		'fc_fasilitas'       => '_fc_fasilitas',
		'fc_training_method' => '_fc_training_method',
		'fc_jadwal_tersedia' => '_fc_jadwal_tersedia',
	);

	foreach ( $textarea_fields as $input_key => $meta_key ) {
		if ( isset( $_POST[ $input_key ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_textarea_field( wp_unslash( $_POST[ $input_key ] ) ) );
		}
	}
}
add_action( 'save_post_pelatihan', 'fc_save_pelatihan_meta' );

/**
 * Mengubah teks modul kurikulum (format "## Judul Kelompok") menjadi array terstruktur.
 *
 * @param string $raw Nilai meta _fc_modul_kurikulum.
 * @return array
 */
function fc_parse_modul_kurikulum( $raw ) {
	if ( empty( $raw ) ) {
		return array();
	}

	$lines  = preg_split( '/\r\n|\r|\n/', (string) $raw );
	$groups = array();
	$index  = -1;

	foreach ( $lines as $line ) {
		$trimmed = trim( $line );
		if ( '' === $trimmed ) {
			continue;
		}

		if ( 0 === strpos( $trimmed, '##' ) ) {
			$group_title = trim( substr( $trimmed, 2 ) );
			if ( '' !== $group_title ) {
				$groups[] = array(
					'title' => $group_title,
					'items' => array(),
				);
				$index    = count( $groups ) - 1;
			}
			continue;
		}

		if ( $index < 0 ) {
			$groups[] = array(
				'title' => __( 'Materi Pelatihan', 'fresh-consultant' ),
				'items' => array(),
			);
			$index    = 0;
		}

		$groups[ $index ]['items'][] = $trimmed;
	}

	return $groups;
}

/**
 * Memecah textarea per baris menjadi array string bersih.
 *
 * @param string $raw Nilai textarea.
 * @return array
 */
function fc_parse_lines( $raw ) {
	if ( empty( $raw ) ) {
		return array();
	}

	$lines = preg_split( '/\r\n|\r|\n/', (string) $raw );
	$items = array();

	foreach ( $lines as $line ) {
		$trimmed = trim( $line );
		if ( '' !== $trimmed ) {
			$items[] = $trimmed;
		}
	}

	return $items;
}

/**
 * Memecah teks jadwal format "Tanggal | Tempat | Kota" menjadi array tabel.
 *
 * @param string $raw Nilai meta _fc_jadwal_tersedia.
 * @return array
 */
function fc_parse_jadwal( $raw ) {
	$lines = fc_parse_lines( $raw );
	$rows  = array();

	foreach ( $lines as $line ) {
		$parts = array_map( 'trim', explode( '|', $line ) );
		$rows[] = array(
			'tanggal' => isset( $parts[0] ) ? $parts[0] : '-',
			'tempat'  => isset( $parts[1] ) && '' !== $parts[1] ? $parts[1] : '-',
			'kota'    => isset( $parts[2] ) && '' !== $parts[2] ? $parts[2] : '-',
		);
	}

	return $rows;
}

/**
 * Mengembalikan daftar 16 data dummy program pelatihan K3 untuk pengujian.
 *
 * @return array
 */
function fc_get_dummy_pelatihan_dataset() {
	$default_modul = "## Kelompok Dasar\n"
		. "Peraturan Perundang-Undangan K3 dalam Pekerjaan Pada Ketinggian (2JP)\n\n"
		. "## Kelompok Inti\n"
		. "Karakteristik Lantai Kerja Tetap dan Lantai Kerja Sementara (1JP)\n"
		. "Alat Pencegah dan Penahan Jatuh Kolektif serta Alat Pembatas Gerak (1JP)\n"
		. "Prinsip Penerapan Faktor Jatuh (1JP)\n"
		. "Teori dan Praktek Bergerak Horizontal atau Vertikal Menggunakan Struktur Bangunan (4JP)\n"
		. "Teori dan Praktek Teknik Bekerja Aman pada Struktur Bangunan dan Posisi Miring (1JP)\n"
		. "Teori dan Praktek Teknik Menaikkan dan Menurunkan Barang dengan Sistem Katrol (1JP)\n\n"
		. "## Kelompok Penunjang\n"
		. "Teori dan Praktek Upaya Penyelamatan dalam Keadaan Darurat (2JP)";

	$default_syarat = "Berpendidikan sekurang-kurangnya SLTP/sederajat atau sesuai ketentuan standar kompetensi\n"
		. "Berbadan sehat jasmani dan rohani\n"
		. "Berkelakuan baik\n"
		. "Bekerja penuh atau ditugaskan oleh instansi/perusahaan yang bersangkutan";

	$default_fasilitas = "Training Kit\nHandout Materi\nSertifikat Pelatihan\n1x Makan Siang & 2x Coffee Break\nSouvenir";

	$default_method = "Pre Test\nPresentation\nDiscussion\nCase Study\nPost Test\nEvaluation";

	return array(
		// 9 Program Sertifikasi.
		array(
			'title'           => 'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI',
			'content'         => 'Terjatuh dari ketinggian adalah salah satu penyebab kematian paling umum di lokasi konstruksi, tetapi dalam setiap jenis usaha, bekerja di ketinggian adalah kegiatan berisiko tinggi. Pelatihan ini dirancang untuk membekali pekerja dengan pengetahuan dan keterampilan bekerja aman dalam setiap situasi ketinggian sesuai regulasi KEMNAKER RI.',
			'sertifikasi'     => 'sertifikasi',
			'kategori'        => 'k3-safety',
			'metode'          => 'offline',
			'lokasi'          => 'yogyakarta',
			'tanggal_tampil'  => '2 - 4 September 2026',
			'tanggal_mulai'   => '2026-09-02',
			'info_sertifikat' => 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)',
			'modul'           => $default_modul,
			'syarat'          => $default_syarat,
			'fasilitas'       => $default_fasilitas,
			'method'          => $default_method,
			'jadwal'          => "12 - 16 Agustus 2026 | - | Yogyakarta\n2 - 4 September 2026 | Hotel Grand Mercure | Yogyakarta",
		),
		array(
			'title'           => 'Pelatihan Ahli K3 Umum Sertifikasi KEMNAKER RI',
			'content'         => 'Program pembinaan calon Ahli Keselamatan dan Kesehatan Kerja (K3) Umum untuk membantu perusahaan menerapkan sistem manajemen K3 sesuai peraturan perundang-undangan yang berlaku.',
			'sertifikasi'     => 'sertifikasi',
			'kategori'        => 'k3-safety',
			'metode'          => 'online',
			'lokasi'          => 'yogyakarta',
			'tanggal_tampil'  => '12 September 2026',
			'tanggal_mulai'   => '2026-09-12',
			'info_sertifikat' => 'Termasuk Sertifikat & SKP Ahli K3 Umum KEMNAKER RI',
			'modul'           => "## Kelompok Dasar\nKebijakan dan Undang-Undang K3 Nasional (4JP)\n## Kelompok Inti\nPengawasan Norma Kelembagaan dan Keahlian K3 (6JP)\nManajemen Risiko dan Inspeksi K3 (6JP)\n## Kelompok Penunjang\nPraktek Kerja Lapangan & Seminar (8JP)",
			'syarat'          => "Pendidikan minimal D3/S1 semua jurusan\nSurat keterangan bekerja dari perusahaan (opsional)\nPas foto dan fotokopi KTP",
			'fasilitas'       => $default_fasilitas,
			'method'          => $default_method,
			'jadwal'          => "12 - 24 September 2026 | Zoom Meeting | Online",
		),
		array(
			'title'           => 'Sertifikasi Petugas P3K di Tempat Kerja',
			'content'         => 'Pembinaan petugas Pertolongan Pertama Pada Kecelakaan (P3K) agar mampu memberikan penanganan darurat awal secara cepat dan tepat di lingkungan kerja.',
			'sertifikasi'     => 'sertifikasi',
			'kategori'        => 'k3-safety',
			'metode'          => 'offline',
			'lokasi'          => 'jakarta',
			'tanggal_tampil'  => '18 September 2026',
			'tanggal_mulai'   => '2026-09-18',
			'info_sertifikat' => 'Termasuk Lisensi & Sertifikat Petugas P3K KEMNAKER RI',
			'modul'           => "## Kelompok Dasar\nDasar-Dasar P3K di Tempat Kerja (2JP)\n## Kelompok Inti\nResusitasi Jantung Paru (RJP) dan Penanganan Luka (6JP)",
			'syarat'          => $default_syarat,
			'fasilitas'       => $default_fasilitas,
			'method'          => $default_method,
			'jadwal'          => "18 - 20 September 2026 | Pusat Pelatihan K3 | Jakarta",
		),
		array(
			'title'           => 'Pembinaan dan Sertifikasi Operator Forklift Kelas II',
			'content'         => 'Membekali operator forklift dengan kompetensi pengoperasian aman, pemeriksaan harian unit, dan pencegahan kecelakaan material handling.',
			'sertifikasi'     => 'sertifikasi',
			'kategori'        => 'k3-safety',
			'metode'          => 'offline',
			'lokasi'          => 'surabaya',
			'tanggal_tampil'  => '22 September 2026',
			'tanggal_mulai'   => '2026-09-22',
			'info_sertifikat' => 'Termasuk SIO & Sertifikat Operator KEMNAKER RI',
			'modul'           => "## Kelompok Dasar\nRegulasi Pesawat Angkat dan Angkut (2JP)\n## Kelompok Inti\nStabilitas Beban dan Praktek Manuver Forklift (6JP)",
			'syarat'          => $default_syarat,
			'fasilitas'       => $default_fasilitas,
			'method'          => $default_method,
			'jadwal'          => "22 - 25 September 2026 | Workshop K3 | Surabaya",
		),
		array(
			'title'           => 'Sertifikasi Auditor Internal SMK3 PP No. 50 Tahun 2012',
			'content'         => 'Mempersiapkan auditor internal perusahaan agar mampu melakukan evaluasi dan verifikasi penerapan Sistem Manajemen Keselamatan dan Kesehatan Kerja.',
			'sertifikasi'     => 'sertifikasi',
			'kategori'        => 'manajemen-mutu',
			'metode'          => 'online',
			'lokasi'          => 'yogyakarta',
			'tanggal_tampil'  => '28 September 2026',
			'tanggal_mulai'   => '2026-09-28',
			'info_sertifikat' => 'Termasuk Sertifikat Auditor SMK3 KEMNAKER RI',
			'modul'           => "## Kelompok Dasar\nPP No. 50 Tahun 2012 tentang SMK3 (4JP)\n## Kelompok Inti\nTeknik Audit, Checklist, dan Pelaporan Temuan (8JP)",
			'syarat'          => "Berpengalaman di bidang K3 atau manajemen mutu\nMemahami proses operasional perusahaan",
			'fasilitas'       => $default_fasilitas,
			'method'          => $default_method,
			'jadwal'          => "28 - 30 September 2026 | Zoom Meeting | Online",
		),
		array(
			'title'           => 'Pembinaan Petugas K3 Ruang Terbatas (Confined Space)',
			'content'         => 'Pelatihan khusus untuk pekerjaan di ruang terbatas guna mengidentifikasi bahaya atmosfer, gas beracun, serta prosedur izin kerja aman.',
			'sertifikasi'     => 'sertifikasi',
			'kategori'        => 'k3-safety',
			'metode'          => 'offline',
			'lokasi'          => 'jakarta',
			'tanggal_tampil'  => '5 Oktober 2026',
			'tanggal_mulai'   => '2026-10-05',
			'info_sertifikat' => 'Termasuk Sertifikat & Lisensi Petugas Confined Space KEMNAKER RI',
			'modul'           => "## Kelompok Dasar\nIdentifikasi Bahaya Ruang Terbatas (3JP)\n## Kelompok Inti\nPengukuran Gas dan Teknik Penyelamatan (6JP)",
			'syarat'          => $default_syarat,
			'fasilitas'       => $default_fasilitas,
			'method'          => $default_method,
			'jadwal'          => "5 - 8 Oktober 2026 | Training Center | Jakarta",
		),
		array(
			'title'           => 'Sertifikasi Ahli K3 Muda Konstruksi BNSP',
			'content'         => 'Program sertifikasi kompetensi kerja bidang konstruksi untuk pengawasan keselamatan kerja di proyek bangunan gedung dan infrastruktur.',
			'sertifikasi'     => 'sertifikasi',
			'kategori'        => 'k3-safety',
			'metode'          => 'online',
			'lokasi'          => 'yogyakarta',
			'tanggal_tampil'  => '10 Oktober 2026',
			'tanggal_mulai'   => '2026-10-10',
			'info_sertifikat' => 'Termasuk Sertifikat Kompetensi Resmi BNSP',
			'modul'           => "## Kelompok Inti\nRencana Keselamatan Konstruksi (RKK) dan HIRARC Proyek (8JP)",
			'syarat'          => "Minimal D3/S1 Teknik Sipil/Arsitektur/K3\nSurat pengalaman kerja proyek",
			'fasilitas'       => $default_fasilitas,
			'method'          => $default_method,
			'jadwal'          => "10 - 13 Oktober 2026 | Zoom Meeting | Online",
		),
		array(
			'title'           => 'Sertifikasi Petugas Penanggulangan Kebakaran Kelas D',
			'content'         => 'Pelatihan dasar pencegahan dan pemadaman api awal menggunakan APAR dan hidran sesuai standar keselamatan kebakaran tempat kerja.',
			'sertifikasi'     => 'sertifikasi',
			'kategori'        => 'k3-safety',
			'metode'          => 'offline',
			'lokasi'          => 'yogyakarta',
			'tanggal_tampil'  => '15 Oktober 2026',
			'tanggal_mulai'   => '2026-10-15',
			'info_sertifikat' => 'Termasuk Sertifikat & Lisensi Kelas D KEMNAKER RI',
			'modul'           => "## Kelompok Dasar\nTeori Api dan Segitiga Pembakaran (2JP)\n## Kelompok Inti\nPraktek Pemadaman APAR dan Fire Blanket (4JP)",
			'syarat'          => $default_syarat,
			'fasilitas'       => $default_fasilitas,
			'method'          => $default_method,
			'jadwal'          => "15 - 17 Oktober 2026 | Lapangan Praktek K3 | Yogyakarta",
		),
		array(
			'title'           => 'Sertifikasi Penanggung Jawab Pengendalian Pencemaran Air (PPPA)',
			'content'         => 'Pembinaan kompetensi pengelolaan limbah cair industri dan pemenuhan baku mutu lingkungan sesuai regulasi KLHK.',
			'sertifikasi'     => 'sertifikasi',
			'kategori'        => 'lingkungan-k3l',
			'metode'          => 'online',
			'lokasi'          => 'surabaya',
			'tanggal_tampil'  => '21 Oktober 2026',
			'tanggal_mulai'   => '2026-10-21',
			'info_sertifikat' => 'Termasuk Sertifikat Kompetensi Lingkungan BNSP',
			'modul'           => "## Kelompok Inti\nOperasional IPAL dan Pemantauan Kualitas Air Limbah (8JP)",
			'syarat'          => "Memiliki tugas terkait pengelolaan lingkungan perusahaan",
			'fasilitas'       => $default_fasilitas,
			'method'          => $default_method,
			'jadwal'          => "21 - 24 Oktober 2026 | Zoom Meeting | Online",
		),

		// 7 Program Non Sertifikasi.
		array(
			'title'           => 'Pelatihan Penyusunan HIRARC & Manajemen Risiko K3',
			'content'         => 'Workshop praktis menyusun Hazard Identification, Risk Assessment, and Risk Control (HIRARC) untuk meminimalkan potensi kecelakaan di area kerja.',
			'sertifikasi'     => 'non-sertifikasi',
			'kategori'        => 'k3-safety',
			'metode'          => 'online',
			'lokasi'          => 'yogyakarta',
			'tanggal_tampil'  => '14 September 2026',
			'tanggal_mulai'   => '2026-09-14',
			'info_sertifikat' => 'Termasuk E-Certificate Kehadiran & Template HIRARC',
			'modul'           => "## Kelompok Dasar\nKonsep Bahaya vs Risiko di Tempat Kerja (2JP)\n## Kelompok Inti\nWorkshop Penyusunan Matriks Risiko & Pengendalian (4JP)",
			'syarat'          => "Terbuka untuk staf HSE, supervisor, dan tim operasional",
			'fasilitas'       => "E-Module Materi\nTemplate Excel HIRARC\nE-Certificate",
			'method'          => $default_method,
			'jadwal'          => "14 September 2026 | Zoom Meeting | Online",
		),
		array(
			'title'           => 'Workshop Implementasi ISO 45001:2018 & ISO 9001:2015',
			'content'         => 'Membahas integrasi sistem manajemen mutu dan K3 berbasis standar internasional ISO 45001:2018 dan ISO 9001:2015 secara efektif.',
			'sertifikasi'     => 'non-sertifikasi',
			'kategori'        => 'manajemen-mutu',
			'metode'          => 'online',
			'lokasi'          => 'jakarta',
			'tanggal_tampil'  => '19 September 2026',
			'tanggal_mulai'   => '2026-09-19',
			'info_sertifikat' => 'Termasuk Sertifikat Pelatihan Internal Fresh Consultant',
			'modul'           => "## Kelompok Inti\nPemahaman Klausul Inti ISO 45001 & ISO 9001 (6JP)",
			'syarat'          => "Terbuka untuk manajemen representative dan staf QA/HSE",
			'fasilitas'       => "Handout Digital\nContoh SOP Terintegrasi\nSertifikat Pelatihan",
			'method'          => $default_method,
			'jadwal'          => "19 - 20 September 2026 | Zoom Meeting | Online",
		),
		array(
			'title'           => 'Pelatihan Investigasi Kecelakaan Kerja & Root Cause Analysis',
			'content'         => 'Teknik investigasi insiden menggunakan metode 5-Why dan Fishbone Analysis untuk mencegah kejadian berulang.',
			'sertifikasi'     => 'non-sertifikasi',
			'kategori'        => 'k3-safety',
			'metode'          => 'offline',
			'lokasi'          => 'yogyakarta',
			'tanggal_tampil'  => '25 September 2026',
			'tanggal_mulai'   => '2026-09-25',
			'info_sertifikat' => 'Termasuk Sertifikat Pelatihan & Studi Kasus Nyata',
			'modul'           => "## Kelompok Inti\nPengumpulan Bukti Lapangan & Analisis Akar Masalah (6JP)",
			'syarat'          => "Terbuka untuk anggota P2K3 dan pimpinan unit kerja",
			'fasilitas'       => $default_fasilitas,
			'method'          => $default_method,
			'jadwal'          => "25 September 2026 | Kantor Fresh Consultant | Yogyakarta",
		),
		array(
			'title'           => 'Pelatihan Ergonomi Kerja Perkantoran & Industri',
			'content'         => 'Pencegahan gangguan muskuloskeletal dan kelelahan kerja melalui penataan stasiun kerja yang ergonomis.',
			'sertifikasi'     => 'non-sertifikasi',
			'kategori'        => 'k3-safety',
			'metode'          => 'online',
			'lokasi'          => 'yogyakarta',
			'tanggal_tampil'  => '2 Oktober 2026',
			'tanggal_mulai'   => '2026-10-02',
			'info_sertifikat' => 'Termasuk E-Certificate & Checklist Penilaian Ergonomi',
			'modul'           => "## Kelompok Inti\nMetode Penilaian RULA/REBA dan Postur Kerja Aman (4JP)",
			'syarat'          => "Terbuka untuk HR, HSE, dan karyawan umum",
			'fasilitas'       => "E-Module Materi\nChecklist Ergonomi\nE-Certificate",
			'method'          => $default_method,
			'jadwal'          => "2 Oktober 2026 | Zoom Meeting | Online",
		),
		array(
			'title'           => 'Training Pengelolaan Limbah B3 & Kepatuhan Lingkungan',
			'content'         => 'Panduan praktis identifikasi, penyimpanan sementara, pelabelan, serta pelaporan manifes limbah B3 di perusahaan.',
			'sertifikasi'     => 'non-sertifikasi',
			'kategori'        => 'lingkungan-k3l',
			'metode'          => 'offline',
			'lokasi'          => 'surabaya',
			'tanggal_tampil'  => '8 Oktober 2026',
			'tanggal_mulai'   => '2026-10-08',
			'info_sertifikat' => 'Termasuk Sertifikat Pelatihan Fresh Consultant',
			'modul'           => "## Kelompok Inti\nKlasifikasi TPS Limbah B3 dan Simulasi Pelaporan (6JP)",
			'syarat'          => "Terbuka untuk staf K3L dan penanggung jawab operasional",
			'fasilitas'       => $default_fasilitas,
			'method'          => $default_method,
			'jadwal'          => "8 Oktober 2026 | Hotel Santika | Surabaya",
		),
		array(
			'title'           => 'Pelatihan Safety Leadership & Budaya K3 Perusahaan',
			'content'         => 'Membangun kepemimpinan K3 bagi pengawas dan manajer agar keselamatan menjadi budaya kerja sehari-hari.',
			'sertifikasi'     => 'non-sertifikasi',
			'kategori'        => 'k3-safety',
			'metode'          => 'online',
			'lokasi'          => 'jakarta',
			'tanggal_tampil'  => '14 Oktober 2026',
			'tanggal_mulai'   => '2026-10-14',
			'info_sertifikat' => 'Termasuk E-Certificate Pelatihan',
			'modul'           => "## Kelompok Inti\nKomunikasi Safety Briefing Efektif dan Observasi Perilaku Aman (4JP)",
			'syarat'          => "Terbuka untuk supervisor, manajer, dan tim P2K3",
			'fasilitas'       => "E-Module Materi\nE-Certificate",
			'method'          => $default_method,
			'jadwal'          => "14 Oktober 2026 | Zoom Meeting | Online",
		),
		array(
			'title'           => 'Pelatihan Lock Out Tag Out (LOTO) & Keselamatan Kelistrikan',
			'content'         => 'Prosedur pengisolasian sumber energi berbahaya saat pemeliharaan mesin dan instalasi listrik agar terhindar dari kecelakaan fatal.',
			'sertifikasi'     => 'non-sertifikasi',
			'kategori'        => 'k3-safety',
			'metode'          => 'offline',
			'lokasi'          => 'yogyakarta',
			'tanggal_tampil'  => '20 Oktober 2026',
			'tanggal_mulai'   => '2026-10-20',
			'info_sertifikat' => 'Termasuk Sertifikat Pelatihan & Panduan SOP LOTO',
			'modul'           => "## Kelompok Inti\nProsedur 6 Langkah LOTO dan Identifikasi Bahaya Listrik (6JP)",
			'syarat'          => "Terbuka untuk teknisi pemeliharaan, operator, dan staf HSE",
			'fasilitas'       => $default_fasilitas,
			'method'          => $default_method,
			'jadwal'          => "20 Oktober 2026 | Training Center | Yogyakarta",
		),
	);
}

/**
 * Mengisi data dummy pelatihan jika belum ada program yang dipublikasikan.
 *
 * @return int Jumlah post baru yang dibuat.
 */
function fc_seed_dummy_pelatihan_data() {
	fc_ensure_default_pelatihan_terms();

	$dataset = fc_get_dummy_pelatihan_dataset();
	$created = 0;

	foreach ( $dataset as $item ) {
		$existing = get_posts(
			array(
				'post_type'      => 'pelatihan',
				'title'          => $item['title'],
				'post_status'    => array( 'publish', 'draft' ),
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);

		if ( ! empty( $existing ) ) {
			continue;
		}

		$post_id = wp_insert_post(
			array(
				'post_type'    => 'pelatihan',
				'post_title'   => $item['title'],
				'post_content' => $item['content'],
				'post_status'  => 'publish',
			)
		);

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			continue;
		}

		wp_set_object_terms( $post_id, $item['sertifikasi'], 'jenis_sertifikasi' );
		wp_set_object_terms( $post_id, $item['kategori'], 'kategori_pelatihan' );
		wp_set_object_terms( $post_id, $item['metode'], 'metode_pelatihan' );
		wp_set_object_terms( $post_id, $item['lokasi'], 'lokasi_pelatihan' );

		update_post_meta( $post_id, '_fc_tanggal_tampil', $item['tanggal_tampil'] );
		update_post_meta( $post_id, '_fc_tanggal_mulai', $item['tanggal_mulai'] );
		update_post_meta( $post_id, '_fc_info_sertifikat', $item['info_sertifikat'] );
		update_post_meta( $post_id, '_fc_modul_kurikulum', $item['modul'] );
		update_post_meta( $post_id, '_fc_persyaratan', $item['syarat'] );
		update_post_meta( $post_id, '_fc_fasilitas', $item['fasilitas'] );
		update_post_meta( $post_id, '_fc_training_method', $item['method'] );
		update_post_meta( $post_id, '_fc_jadwal_tersedia', $item['jadwal'] );

		++$created;
	}

	return $created;
}

/**
 * Menampilkan tombol bantu isi 16 data dummy pada halaman admin Pelatihan jika masih kosong.
 */
function fc_pelatihan_seed_admin_notice() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'edit-pelatihan' !== $screen->id || ! current_user_can( 'manage_options' ) ) {
		return;
	}

	if ( isset( $_GET['fc_seeded'] ) ) {
		$count = absint( $_GET['fc_seeded'] );
		?>
		<div class="notice notice-success is-dismissible">
			<p>
				<?php
				echo esc_html(
					sprintf(
						/* translators: %d: jumlah data dummy */
						__( 'Berhasil menambahkan %d data dummy program pelatihan.', 'fresh-consultant' ),
						$count
					)
				);
				?>
			</p>
		</div>
		<?php
		return;
	}

	$counts = wp_count_posts( 'pelatihan' );
	if ( ! empty( $counts->publish ) && (int) $counts->publish > 0 ) {
		return;
	}

	$seed_url = wp_nonce_url(
		admin_url( 'admin-post.php?action=fc_seed_dummy_pelatihan' ),
		'fc_seed_pelatihan_nonce'
	);
	?>
	<div class="notice notice-info">
		<p>
			<?php esc_html_e( 'Belum ada program pelatihan. Klik tombol berikut untuk mengisi 16 data dummy siap uji:', 'fresh-consultant' ); ?>
			<a class="button button-primary" style="margin-left:8px;" href="<?php echo esc_url( $seed_url ); ?>">
				<?php esc_html_e( 'Isi 16 Data Dummy Pelatihan', 'fresh-consultant' ); ?>
			</a>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'fc_pelatihan_seed_admin_notice' );

/**
 * Handler admin-post untuk mengisi data dummy pelatihan secara aman.
 */
function fc_handle_seed_dummy_pelatihan() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Akses ditolak.', 'fresh-consultant' ) );
	}

	check_admin_referer( 'fc_seed_pelatihan_nonce' );

	$created = fc_seed_dummy_pelatihan_data();
	flush_rewrite_rules();

	wp_safe_redirect(
		add_query_arg(
			array(
				'post_type' => 'pelatihan',
				'fc_seeded' => $created,
			),
			admin_url( 'edit.php' )
		)
	);
	exit;
}
add_action( 'admin_post_fc_seed_dummy_pelatihan', 'fc_handle_seed_dummy_pelatihan' );
