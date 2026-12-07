<?php
/**
 * Training detail fields (classic meta box, works in the block editor too).
 *
 * @package FreshConsultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Field definitions: key => [label, type, help].
 */
function fc_training_fields() {
	return array(
		'_fc_penyelenggara'  => array( __( 'Penyelenggara / Mitra', 'fresh-consultant' ), 'text', __( 'Tampil di kartu pelatihan, contoh: Fresh Consultant.', 'fresh-consultant' ) ),
		'_fc_tanggal'        => array( __( 'Tanggal mulai', 'fresh-consultant' ), 'date', __( 'Dipakai untuk kartu dan urutan "Jadwal terdekat".', 'fresh-consultant' ) ),
		'_fc_durasi'         => array( __( 'Durasi', 'fresh-consultant' ), 'text', __( 'Contoh: 12 hari (96 jam pelajaran).', 'fresh-consultant' ) ),
		'_fc_info'           => array( __( 'Info singkat di bawah judul', 'fresh-consultant' ), 'text', __( 'Satu kalimat, contoh: kuota per kelas atau syarat utama.', 'fresh-consultant' ) ),
		'_fc_modul'          => array( __( 'Modul yang dipelajari', 'fresh-consultant' ), 'textarea', __( 'Awali baris dengan "# " untuk judul kelompok modul, baris berikutnya adalah materi. Contoh:<br># Kelompok Dasar<br>Peraturan perundangan K3', 'fresh-consultant' ) ),
		'_fc_persyaratan'    => array( __( 'Persyaratan peserta', 'fresh-consultant' ), 'textarea', __( 'Satu persyaratan per baris.', 'fresh-consultant' ) ),
		'_fc_fasilitas'      => array( __( 'Fasilitas', 'fresh-consultant' ), 'textarea', __( 'Satu fasilitas per baris.', 'fresh-consultant' ) ),
		'_fc_metode_training' => array( __( 'Training method', 'fresh-consultant' ), 'textarea', __( 'Satu metode per baris.', 'fresh-consultant' ) ),
		'_fc_jadwal'         => array( __( 'Jadwal tersedia', 'fresh-consultant' ), 'textarea', __( 'Satu jadwal per baris dengan format: Tanggal | Waktu | Lokasi', 'fresh-consultant' ) ),
	);
}

function fc_add_training_meta_box() {
	add_meta_box( 'fc-training-details', __( 'Detail Pelatihan', 'fresh-consultant' ), 'fc_render_training_meta_box', 'pelatihan', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'fc_add_training_meta_box' );

function fc_render_training_meta_box( $post ) {
	wp_nonce_field( 'fc_save_training', 'fc_training_nonce' );
	echo '<div class="fc-meta">';
	foreach ( fc_training_fields() as $key => $field ) {
		list( $label, $type, $help ) = $field;
		$value = get_post_meta( $post->ID, $key, true );
		$id    = 'fc-field' . str_replace( '_', '-', $key );

		echo '<p style="margin:0 0 4px"><label for="' . esc_attr( $id ) . '"><strong>' . esc_html( $label ) . '</strong></label></p>';
		if ( 'textarea' === $type ) {
			echo '<textarea class="widefat" rows="6" id="' . esc_attr( $id ) . '" name="' . esc_attr( $key ) . '">' . esc_textarea( $value ) . '</textarea>';
		} else {
			echo '<input class="widefat" type="' . esc_attr( $type ) . '" id="' . esc_attr( $id ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '">';
		}
		echo '<p class="description" style="margin:4px 0 16px">' . wp_kses( $help, array( 'br' => array() ) ) . '</p>';
	}
	echo '</div>';
}

function fc_save_training_meta( $post_id ) {
	if ( ! isset( $_POST['fc_training_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fc_training_nonce'] ) ), 'fc_save_training' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( fc_training_fields() as $key => $field ) {
		if ( ! isset( $_POST[ $key ] ) ) {
			continue;
		}
		$raw = wp_unslash( $_POST[ $key ] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized per type below.

		if ( 'date' === $field[1] ) {
			$value = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $raw ) ? $raw : '';
		} elseif ( 'textarea' === $field[1] ) {
			$value = sanitize_textarea_field( $raw );
		} else {
			$value = sanitize_text_field( $raw );
		}

		if ( '' === $value ) {
			delete_post_meta( $post_id, $key );
		} else {
			update_post_meta( $post_id, $key, $value );
		}
	}
}
add_action( 'save_post_pelatihan', 'fc_save_training_meta' );

/**
 * Non-empty trimmed lines of a textarea field.
 */
function fc_get_lines( $post_id, $key ) {
	$raw = (string) get_post_meta( $post_id, $key, true );
	return array_values( array_filter( array_map( 'trim', preg_split( '/\R/', $raw ) ), 'strlen' ) );
}

/**
 * Modules grouped by "# Heading" lines. Items before the first heading land in an untitled group.
 *
 * @return array<int, array{title: string, items: string[]}>
 */
function fc_get_modules( $post_id ) {
	$groups = array();
	$index  = -1;
	foreach ( fc_get_lines( $post_id, '_fc_modul' ) as $line ) {
		if ( 0 === strpos( $line, '#' ) ) {
			$groups[] = array(
				'title' => trim( ltrim( $line, '#' ) ),
				'items' => array(),
			);
			$index    = count( $groups ) - 1;
			continue;
		}
		if ( $index < 0 ) {
			$groups[] = array(
				'title' => __( 'Materi', 'fresh-consultant' ),
				'items' => array(),
			);
			$index    = 0;
		}
		$groups[ $index ]['items'][] = $line;
	}
	return $groups;
}

/**
 * Schedule rows from "Tanggal | Waktu | Lokasi" lines.
 *
 * @return array<int, array{tanggal: string, waktu: string, lokasi: string}>
 */
function fc_get_schedule( $post_id ) {
	$rows = array();
	foreach ( fc_get_lines( $post_id, '_fc_jadwal' ) as $line ) {
		$parts  = array_map( 'trim', explode( '|', $line ) );
		$rows[] = array(
			'tanggal' => $parts[0] ?? '',
			'waktu'   => $parts[1] ?? '',
			'lokasi'  => $parts[2] ?? '',
		);
	}
	return $rows;
}
