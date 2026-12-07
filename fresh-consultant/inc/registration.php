<?php
/**
 * Registration forms: validation, storage, notification, admin view.
 *
 * Both forms post to the same handler. With JS the request goes through admin-ajax
 * and gets JSON back; without JS it goes through admin-post and redirects.
 *
 * @package FreshConsultant
 */

defined( 'ABSPATH' ) || exit;

const FC_RATE_LIMIT  = 5;
const FC_RATE_WINDOW = 10 * MINUTE_IN_SECONDS;

function fc_participant_options() {
	return array(
		'1'    => __( '1 orang', 'fresh-consultant' ),
		'2-5'  => __( '2 sampai 5 orang', 'fresh-consultant' ),
		'6-10' => __( '6 sampai 10 orang', 'fresh-consultant' ),
		'10+'  => __( 'Lebih dari 10 orang', 'fresh-consultant' ),
	);
}

function fc_method_options() {
	return array(
		'offline' => __( 'Offline (tatap muka)', 'fresh-consultant' ),
		'online'  => __( 'Online', 'fresh-consultant' ),
		'hybrid'  => __( 'Hybrid', 'fresh-consultant' ),
		'belum'   => __( 'Belum ditentukan', 'fresh-consultant' ),
	);
}

/**
 * Human labels for stored fields (admin view and email).
 */
function fc_registration_labels() {
	return array(
		'pelatihan'      => __( 'Pelatihan', 'fresh-consultant' ),
		'jadwal'         => __( 'Jadwal dipilih', 'fresh-consultant' ),
		'judul'          => __( 'Judul pelatihan', 'fresh-consultant' ),
		'jumlah'         => __( 'Jumlah peserta', 'fresh-consultant' ),
		'perusahaan'     => __( 'Nama perusahaan', 'fresh-consultant' ),
		'nama'           => __( 'Nama lengkap', 'fresh-consultant' ),
		'jabatan'        => __( 'Jabatan', 'fresh-consultant' ),
		'email'          => __( 'Email', 'fresh-consultant' ),
		'whatsapp'       => __( 'No. WhatsApp', 'fresh-consultant' ),
		'metode'         => __( 'Metode', 'fresh-consultant' ),
		'waktu'          => __( 'Perkiraan waktu', 'fresh-consultant' ),
		'lokasi'         => __( 'Lokasi pelaksanaan', 'fresh-consultant' ),
		'catatan'        => __( 'Catatan', 'fresh-consultant' ),
	);
}

/**
 * Hidden fields every registration form needs.
 *
 * @param string $type "detail" or "kebutuhan".
 */
function fc_registration_hidden_fields( $type ) {
	wp_nonce_field( 'fc_registration', '_fc_nonce' );
	echo '<input type="hidden" name="action" value="fc_register">';
	echo '<input type="hidden" name="form_type" value="' . esc_attr( $type ) . '">';
	// Honeypot: hidden from people and assistive tech, bots tend to fill it.
	echo '<div class="fc-hp" aria-hidden="true"><label>Website<input type="text" name="fc_website" tabindex="-1" autocomplete="off"></label></div>';
}

/**
 * Notice for the no-JS redirect flow.
 */
function fc_registration_notice() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$status = isset( $_GET['pendaftaran'] ) ? sanitize_key( wp_unslash( $_GET['pendaftaran'] ) ) : '';
	if ( 'sukses' === $status ) {
		echo '<div class="fc-alert fc-alert--success" role="status">' . fc_icon( 'check-circle' ) . '<p>' . esc_html__( 'Pendaftaran terkirim. Tim kami akan menghubungi Anda lewat email atau WhatsApp pada jam kerja.', 'fresh-consultant' ) . '</p></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	} elseif ( 'gagal' === $status ) {
		echo '<div class="fc-alert fc-alert--error" role="alert">' . fc_icon( 'alert-circle' ) . '<p>' . esc_html__( 'Pendaftaran belum terkirim. Periksa kembali kolom bertanda bintang, lalu kirim ulang.', 'fresh-consultant' ) . '</p></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

/**
 * @return array{0: array, 1: array} Clean data and field errors.
 */
function fc_validate_registration( array $input ) {
	$type   = isset( $input['form_type'] ) && 'detail' === $input['form_type'] ? 'detail' : 'kebutuhan';
	$data   = array();
	$errors = array();

	$text = static function ( $key, $max ) use ( $input ) {
		$value = isset( $input[ $key ] ) ? sanitize_text_field( wp_unslash( $input[ $key ] ) ) : '';
		return mb_substr( $value, 0, $max );
	};

	$data['nama'] = $text( 'nama', 100 );
	if ( '' === $data['nama'] ) {
		$errors['nama'] = __( 'Nama lengkap wajib diisi.', 'fresh-consultant' );
	}

	$email = isset( $input['email'] ) ? sanitize_email( wp_unslash( $input['email'] ) ) : '';
	if ( '' === $email ) {
		$errors['email'] = __( 'Email wajib diisi.', 'fresh-consultant' );
	} elseif ( ! is_email( $email ) ) {
		$errors['email'] = __( 'Format email belum benar, contoh: nama@perusahaan.com', 'fresh-consultant' );
	}
	$data['email'] = $email;

	$phone = preg_replace( '/[\s\-().]/', '', $text( 'whatsapp', 30 ) );
	if ( '' === $phone ) {
		$errors['whatsapp'] = __( 'Nomor WhatsApp wajib diisi.', 'fresh-consultant' );
	} elseif ( ! preg_match( '/^\+?\d{9,15}$/', $phone ) ) {
		$errors['whatsapp'] = __( 'Nomor WhatsApp hanya berisi angka, 9 sampai 15 digit.', 'fresh-consultant' );
	}
	$data['whatsapp'] = $phone;

	$data['perusahaan'] = $text( 'perusahaan', 150 );
	$data['catatan']    = isset( $input['catatan'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $input['catatan'] ) ), 0, 1000 ) : '';

	if ( 'detail' === $type ) {
		$training_id = isset( $input['pelatihan_id'] ) ? absint( $input['pelatihan_id'] ) : 0;
		$training    = $training_id ? get_post( $training_id ) : null;
		if ( ! $training || 'pelatihan' !== $training->post_type || 'publish' !== $training->post_status ) {
			$errors['pelatihan_id'] = __( 'Pelatihan tidak ditemukan. Muat ulang halaman lalu coba lagi.', 'fresh-consultant' );
		} else {
			$data['pelatihan_id'] = $training_id;
			$data['pelatihan']    = get_the_title( $training );

			$allowed = wp_list_pluck( fc_get_schedule( $training_id ), 'tanggal' );
			$allowed = $allowed ? $allowed : array( 'menyusul' );
			$jadwal  = $text( 'jadwal', 100 );
			if ( ! in_array( $jadwal, $allowed, true ) ) {
				$errors['jadwal'] = __( 'Pilih salah satu jadwal.', 'fresh-consultant' );
			}
			$data['jadwal'] = 'menyusul' === $jadwal ? __( 'Menunggu jadwal berikutnya', 'fresh-consultant' ) : $jadwal;
		}

		$jumlah = $text( 'jumlah', 10 );
		if ( ! array_key_exists( $jumlah, fc_participant_options() ) ) {
			$errors['jumlah'] = __( 'Pilih jumlah peserta.', 'fresh-consultant' );
		}
		$data['jumlah'] = $jumlah;
	} else {
		$data['judul']   = $text( 'judul', 150 );
		$data['jabatan'] = $text( 'jabatan', 100 );
		$data['lokasi']  = $text( 'lokasi', 150 );

		if ( '' === $data['perusahaan'] ) {
			$errors['perusahaan'] = __( 'Nama perusahaan wajib diisi.', 'fresh-consultant' );
		}

		$jumlah = $text( 'jumlah', 6 );
		if ( '' !== $jumlah && ( ! ctype_digit( $jumlah ) || (int) $jumlah < 1 || (int) $jumlah > 10000 ) ) {
			$errors['jumlah'] = __( 'Isi dengan angka minimal 1.', 'fresh-consultant' );
		}
		$data['jumlah'] = $jumlah;

		$metode = $text( 'metode', 20 );
		if ( '' !== $metode && ! array_key_exists( $metode, fc_method_options() ) ) {
			$metode = '';
		}
		$data['metode'] = $metode ? fc_method_options()[ $metode ] : '';

		$waktu         = $text( 'waktu', 7 );
		$data['waktu'] = preg_match( '/^\d{4}-(0[1-9]|1[0-2])$/', $waktu ) ? $waktu : '';
	}

	if ( 'detail' === $type && isset( $data['jumlah'] ) && isset( fc_participant_options()[ $data['jumlah'] ] ) ) {
		$data['jumlah'] = fc_participant_options()[ $data['jumlah'] ];
	}

	$data['form_type'] = $type;
	return array( $data, $errors );
}

/**
 * True when this visitor is over the submission limit. Uses REMOTE_ADDR only;
 * forwarded headers are client-controlled and would make the limit trivial to dodge.
 */
function fc_rate_limited() {
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$key = 'fc_rl_' . md5( $ip . wp_salt( 'nonce' ) );
	$hit = (int) get_transient( $key );
	if ( $hit >= FC_RATE_LIMIT ) {
		return true;
	}
	set_transient( $key, $hit + 1, FC_RATE_WINDOW );
	return false;
}

function fc_store_registration( array $data ) {
	$title = $data['nama'] . ( $data['perusahaan'] ? ' (' . $data['perusahaan'] . ')' : '' );

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'fc_pendaftaran',
			'post_status' => 'private',
			'post_title'  => $title,
		),
		true
	);
	if ( is_wp_error( $post_id ) ) {
		return $post_id;
	}

	update_post_meta( $post_id, '_fc_form_type', $data['form_type'] );
	update_post_meta( $post_id, '_fc_email', $data['email'] );
	update_post_meta( $post_id, '_fc_data', $data );
	if ( ! empty( $data['pelatihan_id'] ) ) {
		update_post_meta( $post_id, '_fc_training_id', (int) $data['pelatihan_id'] );
	}
	return $post_id;
}

function fc_notify_registration( $post_id, array $data ) {
	$to = fc_mod( 'notify_email' );
	$to = is_email( $to ) ? $to : get_option( 'admin_email' );

	$lines = array();
	foreach ( fc_registration_labels() as $key => $label ) {
		if ( isset( $data[ $key ] ) && '' !== $data[ $key ] ) {
			$lines[] = $label . ': ' . $data[ $key ];
		}
	}
	$lines[] = '';
	$lines[] = __( 'Lihat di admin:', 'fresh-consultant' ) . ' ' . admin_url( 'post.php?post=' . (int) $post_id . '&action=edit' );

	/* translators: 1: site name, 2: registrant name. */
	$subject = sprintf( __( '[%1$s] Pendaftaran baru dari %2$s', 'fresh-consultant' ), wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $data['nama'] );

	// Strip RFC 5322 specials from the display name alongside single-line sanitization.
	$safe_name = trim( preg_replace( '/[\r\n<>",;]+/', '', $data['nama'] ) );
	$headers   = array( 'Reply-To: ' . ( $safe_name ? $safe_name . ' <' . $data['email'] . '>' : $data['email'] ) );

	return wp_mail( $to, $subject, implode( "\n", $lines ), $headers );
}

function fc_handle_registration() {
	$is_ajax = wp_doing_ajax();

	$respond = static function ( $ok, $message, $errors = array(), $status = 200 ) use ( $is_ajax ) {
		if ( $is_ajax ) {
			wp_send_json(
				array(
					'success' => $ok,
					'message' => $message,
					'errors'  => (object) $errors,
				),
				$status
			);
		}
		$back = wp_get_referer();
		$back = $back ? $back : home_url( '/' );
		$back = remove_query_arg( 'pendaftaran', $back );
		wp_safe_redirect( add_query_arg( 'pendaftaran', $ok ? 'sukses' : 'gagal', $back ) . ( $ok ? '' : '#form-pendaftaran' ) );
		exit;
	};

	// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- verified as a nonce.
	if ( ! isset( $_POST['_fc_nonce'] ) || ! wp_verify_nonce( wp_unslash( $_POST['_fc_nonce'] ), 'fc_registration' ) ) {
		$respond( false, __( 'Sesi formulir sudah kedaluwarsa. Muat ulang halaman, lalu kirim lagi.', 'fresh-consultant' ), array(), 403 );
	}

	// Honeypot filled: answer like a success so the bot learns nothing, but store nothing.
	if ( ! empty( $_POST['fc_website'] ) ) {
		$respond( true, __( 'Pendaftaran terkirim.', 'fresh-consultant' ) );
	}

	if ( fc_rate_limited() ) {
		$respond( false, __( 'Terlalu banyak pengiriman dalam waktu singkat. Coba lagi 10 menit lagi atau hubungi kami lewat telepon.', 'fresh-consultant' ), array(), 429 );
	}

	list( $data, $errors ) = fc_validate_registration( $_POST ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- verified above.
	if ( $errors ) {
		$respond( false, __( 'Ada isian yang perlu diperbaiki.', 'fresh-consultant' ), $errors, 422 );
	}

	$post_id = fc_store_registration( $data );
	if ( is_wp_error( $post_id ) ) {
		$respond( false, __( 'Pendaftaran gagal disimpan karena gangguan server. Silakan coba lagi beberapa saat lagi.', 'fresh-consultant' ), array(), 500 );
	}

	// The entry is already saved; a mail failure must not turn into an error for the visitor.
	fc_notify_registration( $post_id, $data );

	$respond( true, __( 'Pendaftaran terkirim. Tim kami akan menghubungi Anda lewat email atau WhatsApp pada jam kerja.', 'fresh-consultant' ) );
}
add_action( 'wp_ajax_fc_register', 'fc_handle_registration' );
add_action( 'wp_ajax_nopriv_fc_register', 'fc_handle_registration' );
add_action( 'admin_post_fc_register', 'fc_handle_registration' );
add_action( 'admin_post_nopriv_fc_register', 'fc_handle_registration' );

function fc_registration_columns( $columns ) {
	return array(
		'cb'           => $columns['cb'],
		'title'        => __( 'Nama', 'fresh-consultant' ),
		'fc_type'      => __( 'Form', 'fresh-consultant' ),
		'fc_training'  => __( 'Pelatihan', 'fresh-consultant' ),
		'fc_contact'   => __( 'Kontak', 'fresh-consultant' ),
		'date'         => __( 'Masuk', 'fresh-consultant' ),
	);
}
add_filter( 'manage_fc_pendaftaran_posts_columns', 'fc_registration_columns' );

function fc_registration_column_content( $column, $post_id ) {
	$data = (array) get_post_meta( $post_id, '_fc_data', true );
	switch ( $column ) {
		case 'fc_type':
			echo esc_html( 'detail' === ( $data['form_type'] ?? '' ) ? __( 'Halaman detail', 'fresh-consultant' ) : __( 'Kebutuhan pelatihan', 'fresh-consultant' ) );
			break;
		case 'fc_training':
			echo esc_html( $data['pelatihan'] ?? ( $data['judul'] ?? '' ) );
			break;
		case 'fc_contact':
			echo esc_html( ( $data['email'] ?? '' ) . ' / ' . ( $data['whatsapp'] ?? '' ) );
			break;
	}
}
add_action( 'manage_fc_pendaftaran_posts_custom_column', 'fc_registration_column_content', 10, 2 );

function fc_registration_meta_box() {
	add_meta_box( 'fc-registration-data', __( 'Data Pendaftar', 'fresh-consultant' ), 'fc_render_registration_data', 'fc_pendaftaran', 'normal', 'high' );
}
add_action( 'add_meta_boxes_fc_pendaftaran', 'fc_registration_meta_box' );

function fc_render_registration_data( $post ) {
	$data = (array) get_post_meta( $post->ID, '_fc_data', true );
	echo '<table class="widefat striped"><tbody>';
	foreach ( fc_registration_labels() as $key => $label ) {
		if ( ! isset( $data[ $key ] ) || '' === $data[ $key ] ) {
			continue;
		}
		$value = esc_html( $data[ $key ] );
		if ( 'email' === $key ) {
			$value = '<a href="' . esc_url( 'mailto:' . $data[ $key ] ) . '">' . $value . '</a>';
		} elseif ( 'whatsapp' === $key ) {
			// wa.me needs the country code: local 08xx numbers become 628xx.
			$digits = preg_replace( '/^0/', '62', preg_replace( '/\D/', '', $data[ $key ] ) );
			$value  = '<a href="' . esc_url( 'https://wa.me/' . $digits ) . '" target="_blank" rel="noopener noreferrer">' . $value . '</a>';
		}
		echo '<tr><th style="width:200px">' . esc_html( $label ) . '</th><td>' . nl2br( $value ) . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
	}
	echo '</tbody></table>';
}
