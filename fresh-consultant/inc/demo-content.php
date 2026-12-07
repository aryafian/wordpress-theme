<?php
/**
 * Optional demo content seeder so the theme renders full listing, detail,
 * and registration pages right after activation. Runs once on theme switch
 * if no trainings exist yet, and can also be triggered from WP Admin.
 *
 * @package FreshConsultant
 */

defined( 'ABSPATH' ) || exit;

function fc_seed_demo_content() {
	if ( get_option( 'fc_demo_seeded' ) ) {
		return;
	}

	// Ensure CPT and taxonomies are registered before inserting terms/posts.
	if ( ! post_type_exists( 'pelatihan' ) ) {
		fc_register_content_types();
	}

	$tax_terms = array(
		'jenis_sertifikasi'  => array(
			'sertifikasi'     => 'Sertifikasi',
			'non-sertifikasi' => 'Non Sertifikasi',
		),
		'kategori_pelatihan' => array(
			'k3-safety'         => 'K3 & Safety',
			'manajemen-sdm'     => 'Manajemen & SDM',
			'lingkungan-kerja'  => 'Lingkungan Kerja',
			'teknik-operasional' => 'Teknik & Operasional',
		),
		'metode_pelatihan'   => array(
			'online'  => 'Online',
			'offline' => 'Offline',
			'hybrid'  => 'Hybrid',
		),
		'lokasi_pelatihan'   => array(
			'yogyakarta' => 'Yogyakarta',
			'jakarta'    => 'Jakarta',
			'surabaya'   => 'Surabaya',
			'bandung'    => 'Bandung',
		),
	);

	foreach ( $tax_terms as $taxonomy => $terms ) {
		foreach ( $terms as $slug => $name ) {
			if ( ! term_exists( $slug, $taxonomy ) ) {
				wp_insert_term( $name, $taxonomy, array( 'slug' => $slug ) );
			}
		}
	}

	// Create core pages if they do not exist.
	$pages = array(
		'pendaftaran'  => array(
			'title'    => 'Pendaftaran Pelatihan',
			'template' => 'page-templates/pendaftaran.php',
			'content'  => '',
		),
		'tentang-kami' => array(
			'title'   => 'Tentang Kami',
			'content' => '<p>PT Fresh Galang Mandiri (Fresh Consultant) adalah lembaga pelatihan dan konsultasi pengembangan SDM serta Keselamatan dan Kesehatan Kerja (K3) yang berbasis di Yogyakarta.</p><p>Halaman ini menggunakan teks ringkas sementara. Silakan lengkapi profil perusahaan, struktur tim, dan legalitas resmi Anda melalui editor halaman WordPress.</p>',
		),
		'artikel'      => array(
			'title'   => 'Artikel',
			'content' => '',
		),
		'kontak'       => array(
			'title'   => 'Kontak',
			'content' => '<p>Hubungi tim PT Fresh Galang Mandiri untuk informasi jadwal, penawaran in-house training, atau konsultasi kebutuhan sertifikasi perusahaan Anda.</p><ul><li><strong>Alamat:</strong> No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, DIY 55162</li><li><strong>Telepon:</strong> (0274) 422-1986</li><li><strong>Email:</strong> fresh_consultant@yahoo.com</li></ul>',
		),
	);

	$page_ids = array();
	foreach ( $pages as $slug => $page ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			$page_ids[ $slug ] = $existing->ID;
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_name'    => $slug,
				'post_title'   => $page['title'],
				'post_content' => $page['content'],
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			$page_ids[ $slug ] = $id;
			if ( ! empty( $page['template'] ) ) {
				update_post_meta( $id, '_wp_page_template', $page['template'] );
			}
		}
	}

	if ( ! empty( $page_ids['artikel'] ) && ! get_option( 'page_for_posts' ) ) {
		// Create a dedicated front page only if no static front page is configured yet.
		$home = get_page_by_path( 'beranda' );
		if ( ! $home ) {
			$home_id = wp_insert_post(
				array(
					'post_type'   => 'page',
					'post_status' => 'publish',
					'post_name'   => 'beranda',
					'post_title'  => 'Beranda',
				)
			);
		} else {
			$home_id = $home->ID;
		}
		if ( $home_id && ! is_wp_error( $home_id ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $home_id );
			update_option( 'page_for_posts', $page_ids['artikel'] );
		}
	}

	if ( ! term_exists( 'aktivitas', 'category' ) ) {
		wp_insert_term( 'Aktivitas', 'category', array( 'slug' => 'aktivitas' ) );
	}

	// Only seed sample trainings when none exist yet.
	$existing_trainings = get_posts(
		array(
			'post_type'      => 'pelatihan',
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);

	if ( ! $existing_trainings ) {
		fc_insert_sample_trainings();
	}

	// Ensure there is at least one sample article in Aktivitas so the nav link is never empty.
	$existing_posts = get_posts(
		array(
			'post_type'      => 'post',
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	if ( ! $existing_posts ) {
		$cat = get_category_by_slug( 'aktivitas' );
		wp_insert_post(
			array(
				'post_type'     => 'post',
				'post_status'   => 'publish',
				'post_title'    => 'Ringkasan Persiapan Sertifikasi K3 untuk Tim Operasional',
				'post_content'  => '<p>Artikel contoh ini dibuat otomatis saat aktivasi tema agar halaman Artikel dan kategori Aktivitas dapat langsung diuji. Ganti atau hapus artikel ini melalui menu Pos di WP Admin.</p>',
				'post_category' => $cat ? array( (int) $cat->term_id ) : array(),
			)
		);
	}

	update_option( 'fc_demo_seeded', 1, false );
}
add_action( 'after_switch_theme', 'fc_seed_demo_content', 20 );

/**
 * Sample training catalog covering both Sertifikasi and Non Sertifikasi,
 * enough items (>12 in Sertifikasi) to exercise pagination and filters.
 */
function fc_insert_sample_trainings() {
	$default_modules = implode(
		"\n",
		array(
			'# Kelompok Dasar',
			'Kebijakan dan Peraturan Perundang-undangan K3 di Tempat Kerja',
			'# Kelompok Inti',
			'Identifikasi Bahaya, Penilaian Risiko, dan Pengendalian (HIRADC)',
			'Prosedur Kerja Aman dan Penggunaan Alat Pelindung Diri (APD)',
			'Sistem Izin Kerja Aman (Permit to Work)',
			'Pencegahan Kecelakaan Kerja dan Inspeksi Lapangan',
			'Tanggap Darurat dan Penyelamatan Awal di Area Kerja',
			'# Kelompok Penunjang',
			'Evaluasi Teori, Studi Kasus, dan Praktik Lapangan',
		)
	);

	$default_req = implode(
		"\n",
		array(
			'Pendidikan minimal SMA/SMK sederajat',
			'Sehat jasmani dan rohani (surat keterangan sehat)',
			'Fotokopi KTP dan ijazah terakhir',
			'Pas foto latar belakang merah ukuran 3x4 dan 4x6',
		)
	);

	$default_fac = implode(
		"\n",
		array(
			'Training Kit dan Modul Materi',
			'Sertifikat Pelatihan',
			'Konsumsi (Coffee Break dan Makan Siang untuk kelas offline)',
			'Instruktur Praktisi dan Asesor Berpengalaman',
			'Diskusi dan Konsultasi Pasca Pelatihan',
		)
	);

	$default_method = implode(
		"\n",
		array(
			'Presentasi Interaktif',
			'Diskusi Kelompok',
			'Studi Kasus Lapangan',
			'Simulasi dan Praktik',
			'Evaluasi dan Ujian Kompetensi',
		)
	);

	$items = array(
		// Sertifikasi (14 items so page 1 has 12 and page 2 has 2).
		array(
			'title'     => 'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI',
			'jenis'     => 'sertifikasi',
			'kategori'  => 'k3-safety',
			'metode'    => 'offline',
			'lokasi'    => 'yogyakarta',
			'tanggal'   => '2026-09-12',
			'durasi'    => '3 Hari (30 JP)',
			'info'      => 'Sertifikasi resmi KEMNAKER RI untuk pekerjaan di ketinggian',
			'content'   => '<p>Program Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 dirancang untuk membekali pekerja yang beraktivitas pada ketinggian dengan pemahaman regulasi K3, teknik penggunaan sistem penahan jatuh (fall arrest), serta prosedur penyelamatan darurat.</p><p>Peserta akan mengikuti sesi teori di kelas dan praktik langsung menggunakan peralatan kerja di ketinggian bersama instruktur K3 bersertifikat. Setelah dinyatakan lulus evaluasi, peserta berhak memperoleh sertifikat dan lisensi K3 dari Kementerian Ketenagakerjaan RI.</p>',
			'jadwal'    => "12 - 14 September 2026 | 08.00 - 16.00 WIB | Yogyakarta\n19 - 21 Oktober 2026 | 08.00 - 16.00 WIB | Jakarta",
		),
		array(
			'title'    => 'Pelatihan dan Sertifikasi Ahli K3 Umum KEMNAKER RI',
			'jenis'    => 'sertifikasi',
			'kategori' => 'k3-safety',
			'metode'   => 'online',
			'lokasi'   => 'yogyakarta',
			'tanggal'  => '2026-09-15',
			'durasi'   => '12 Hari (120 JP)',
			'info'     => 'Program pembinaan calon Ahli K3 Umum sesuai Permenaker No. 2 Tahun 1992',
			'jadwal'   => "15 - 27 September 2026 | 08.00 - 17.00 WIB | Online (Zoom)\n12 - 24 Oktober 2026 | 08.00 - 17.00 WIB | Yogyakarta",
		),
		array(
			'title'    => 'Pembinaan dan Sertifikasi Ahli K3 Listrik KEMNAKER RI',
			'jenis'    => 'sertifikasi',
			'kategori' => 'teknik-operasional',
			'metode'   => 'offline',
			'lokasi'   => 'jakarta',
			'tanggal'  => '2026-09-21',
			'durasi'   => '18 Hari',
			'info'     => 'Sertifikasi kompetensi keselamatan instalasi dan sistem kelistrikan',
			'jadwal'   => '21 September - 10 Oktober 2026 | 08.00 - 16.30 WIB | Jakarta',
		),
		array(
			'title'    => 'Sertifikasi Petugas K3 Ruang Terbatas (Confined Space)',
			'jenis'    => 'sertifikasi',
			'kategori' => 'k3-safety',
			'metode'   => 'offline',
			'lokasi'   => 'yogyakarta',
			'tanggal'  => '2026-09-24',
			'durasi'   => '3 Hari',
			'info'     => 'Pembinaan teknisi dan petugas masuk ruang terbatas',
		),
		array(
			'title'    => 'Pelatihan dan Sertifikasi Ahli K3 Kimia KEMNAKER RI',
			'jenis'    => 'sertifikasi',
			'kategori' => 'lingkungan-kerja',
			'metode'   => 'online',
			'lokasi'   => 'yogyakarta',
			'tanggal'  => '2026-10-05',
			'durasi'   => '12 Hari',
			'info'     => 'Pengendalian bahan kimia berbahaya di tempat kerja',
		),
		array(
			'title'    => 'Sertifikasi Petugas P3K di Tempat Kerja KEMNAKER RI',
			'jenis'    => 'sertifikasi',
			'kategori' => 'k3-safety',
			'metode'   => 'hybrid',
			'lokasi'   => 'yogyakarta',
			'tanggal'  => '2026-10-08',
			'durasi'   => '3 Hari',
			'info'     => 'Pembinaan pertolongan pertama pada kecelakaan kerja',
		),
		array(
			'title'    => 'Pembinaan K3 Penanggulangan Kebakaran Kelas D',
			'jenis'    => 'sertifikasi',
			'kategori' => 'k3-safety',
			'metode'   => 'offline',
			'lokasi'   => 'surabaya',
			'tanggal'  => '2026-10-12',
			'durasi'   => '3 Hari',
			'info'     => 'Sertifikasi petugas peran kebakaran sesuai Kepmenaker 186/1999',
		),
		array(
			'title'    => 'Sertifikasi Operator Forklift Kelas 2 KEMNAKER RI',
			'jenis'    => 'sertifikasi',
			'kategori' => 'teknik-operasional',
			'metode'   => 'offline',
			'lokasi'   => 'surabaya',
			'tanggal'  => '2026-10-15',
			'durasi'   => '3 Hari',
			'info'     => 'Lisensi K3 operator pesawat angkat dan pesawat angkut',
		),
		array(
			'title'    => 'Sertifikasi Auditor Sistem Manajemen K3 (SMK3)',
			'jenis'    => 'sertifikasi',
			'kategori' => 'manajemen-sdm',
			'metode'   => 'online',
			'lokasi'   => 'jakarta',
			'tanggal'  => '2026-10-19',
			'durasi'   => '4 Hari',
			'info'     => 'Pembinaan auditor internal dan eksternal SMK3 PP 50/2012',
		),
		array(
			'title'    => 'Ahli Muda K3 Lingkungan Kerja KEMNAKER RI',
			'jenis'    => 'sertifikasi',
			'kategori' => 'lingkungan-kerja',
			'metode'   => 'hybrid',
			'lokasi'   => 'bandung',
			'tanggal'  => '2026-10-22',
			'durasi'   => '6 Hari',
			'info'     => 'Pengukuran dan pengendalian faktor fisika, kimia, dan ergonomi',
		),
		array(
			'title'    => 'Sertifikasi Teknisi Perancah (Scaffolding) KEMNAKER RI',
			'jenis'    => 'sertifikasi',
			'kategori' => 'teknik-operasional',
			'metode'   => 'offline',
			'lokasi'   => 'jakarta',
			'tanggal'  => '2026-10-26',
			'durasi'   => '4 Hari',
			'info'     => 'Kompetensi pemasangan dan pemeriksaan perancah kerja',
		),
		array(
			'title'    => 'Sertifikasi Operator Boiler (Pesawat Uap) Kelas 2',
			'jenis'    => 'sertifikasi',
			'kategori' => 'teknik-operasional',
			'metode'   => 'offline',
			'lokasi'   => 'surabaya',
			'tanggal'  => '2026-11-02',
			'durasi'   => '5 Hari',
			'info'     => 'Pembinaan keselamatan operasi pesawat uap dan bejana tekan',
		),
		array(
			'title'    => 'Sertifikasi BNSP Pengawas Operasional Pertama (POP)',
			'jenis'    => 'sertifikasi',
			'kategori' => 'k3-safety',
			'metode'   => 'online',
			'lokasi'   => 'yogyakarta',
			'tanggal'  => '2026-11-09',
			'durasi'   => '4 Hari',
			'info'     => 'Uji kompetensi pengawas operasional sektor pertambangan',
		),
		array(
			'title'    => 'Sertifikasi Ahli K3 Konstruksi Muda KEMNAKER RI',
			'jenis'    => 'sertifikasi',
			'kategori' => 'k3-safety',
			'metode'   => 'hybrid',
			'lokasi'   => 'bandung',
			'tanggal'  => '2026-11-16',
			'durasi'   => '5 Hari',
			'info'     => 'Pembinaan keselamatan kerja pada proyek konstruksi',
		),

		// Non Sertifikasi (6 items).
		array(
			'title'    => 'Workshop Penyusunan HIRADC dan Job Safety Analysis (JSA)',
			'jenis'    => 'non-sertifikasi',
			'kategori' => 'k3-safety',
			'metode'   => 'online',
			'lokasi'   => 'yogyakarta',
			'tanggal'  => '2026-09-18',
			'durasi'   => '2 Hari',
			'info'     => 'Praktik penyusunan dokumen identifikasi bahaya dan analisis risiko',
		),
		array(
			'title'    => 'Pelatihan Investigasi Kecelakaan Kerja (Root Cause Analysis)',
			'jenis'    => 'non-sertifikasi',
			'kategori' => 'k3-safety',
			'metode'   => 'online',
			'lokasi'   => 'yogyakarta',
			'tanggal'  => '2026-09-25',
			'durasi'   => '2 Hari',
			'info'     => 'Teknik penelusuran akar penyebab insiden di tempat kerja',
		),
		array(
			'title'    => 'Pelatihan Pengelolaan Limbah B3 dan Kepatuhan Lingkungan',
			'jenis'    => 'non-sertifikasi',
			'kategori' => 'lingkungan-kerja',
			'metode'   => 'hybrid',
			'lokasi'   => 'jakarta',
			'tanggal'  => '2026-10-02',
			'durasi'   => '2 Hari',
			'info'     => 'Pemahaman penyimpanan, pelaporan, dan manifest limbah B3',
		),
		array(
			'title'    => 'Safety Leadership untuk Supervisor dan Kepala Regu',
			'jenis'    => 'non-sertifikasi',
			'kategori' => 'manajemen-sdm',
			'metode'   => 'offline',
			'lokasi'   => 'yogyakarta',
			'tanggal'  => '2026-10-09',
			'durasi'   => '2 Hari',
			'info'     => 'Membangun budaya kerja aman di tingkat operasional',
		),
		array(
			'title'    => 'Pelatihan Basic Fire Fighting dan Evakuasi Gedung',
			'jenis'    => 'non-sertifikasi',
			'kategori' => 'k3-safety',
			'metode'   => 'offline',
			'lokasi'   => 'bandung',
			'tanggal'  => '2026-10-16',
			'durasi'   => '1 Hari',
			'info'     => 'Simulasi penggunaan APAR dan prosedur evakuasi darurat',
		),
		array(
			'title'    => 'Pelatihan Dokumentasi dan Persiapan Audit ISO 45001:2018',
			'jenis'    => 'non-sertifikasi',
			'kategori' => 'manajemen-sdm',
			'metode'   => 'online',
			'lokasi'   => 'yogyakarta',
			'tanggal'  => '2026-10-23',
			'durasi'   => '2 Hari',
			'info'     => 'Pemahaman klausul dan persiapan audit internal ISO 45001',
		),
	);

	foreach ( $items as $item ) {
		$content = $item['content'] ?? '<p>Program ' . esc_html( $item['title'] ) . ' diselenggarakan oleh PT Fresh Galang Mandiri (Fresh Consultant) untuk membantu perusahaan dan tenaga kerja memenuhi standar kompetensi serta penerapan keselamatan kerja di lapangan.</p><p>Materi disusun berdasarkan regulasi yang berlaku dan dilengkapi sesi diskusi studi kasus agar peserta dapat langsung menerapkannya di unit kerja masing-masing.</p>';

		$post_id = wp_insert_post(
			array(
				'post_type'    => 'pelatihan',
				'post_status'  => 'publish',
				'post_title'   => $item['title'],
				'post_content' => $content,
			)
		);

		if ( ! $post_id || is_wp_error( $post_id ) ) {
			continue;
		}

		wp_set_object_terms( $post_id, $item['jenis'], 'jenis_sertifikasi' );
		wp_set_object_terms( $post_id, $item['kategori'], 'kategori_pelatihan' );
		wp_set_object_terms( $post_id, $item['metode'], 'metode_pelatihan' );
		wp_set_object_terms( $post_id, $item['lokasi'], 'lokasi_pelatihan' );

		$jadwal = $item['jadwal'] ?? ( fc_format_date( $item['tanggal'] ) . ' | 08.00 - 16.00 WIB | ' . ucfirst( $item['lokasi'] ) );

		update_post_meta( $post_id, '_fc_penyelenggara', 'Fresh Consultant' );
		update_post_meta( $post_id, '_fc_tanggal', $item['tanggal'] );
		update_post_meta( $post_id, '_fc_durasi', $item['durasi'] );
		update_post_meta( $post_id, '_fc_info', $item['info'] );
		update_post_meta( $post_id, '_fc_modul', $default_modules );
		update_post_meta( $post_id, '_fc_persyaratan', $default_req );
		update_post_meta( $post_id, '_fc_fasilitas', $default_fac );
		update_post_meta( $post_id, '_fc_metode_training', $default_method );
		update_post_meta( $post_id, '_fc_jadwal', $jadwal );
	}
}
