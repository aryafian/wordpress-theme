<?php
/**
 * Inline SVG icons drawn for this theme (24px grid, 1.75 stroke).
 *
 * @package FreshConsultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Returns an inline SVG. Icons are decorative by default; pass a label to expose one to assistive tech.
 *
 * @param string $name  Icon key.
 * @param string $class Extra class names.
 * @param string $label Accessible label, empty for decorative.
 */
function fc_icon( $name, $class = '', $label = '' ) {
	$stroke = array(
		'search'          => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/>',
		'chevron-down'    => '<path d="M6 9l6 6 6-6"/>',
		'chevron-left'    => '<path d="M15 6l-6 6 6 6"/>',
		'chevron-right'   => '<path d="M9 6l6 6-6 6"/>',
		'calendar'        => '<rect x="3.5" y="5" width="17" height="15.5" rx="2"/><path d="M3.5 10h17M8 3v4M16 3v4"/>',
		'map-pin'         => '<path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
		'clock'           => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/>',
		'phone'           => '<path d="M5 4h3.5l1.7 4.3-2.2 1.4a11 11 0 0 0 6.3 6.3l1.4-2.2L20 15.5V19a1.5 1.5 0 0 1-1.6 1.5A16.5 16.5 0 0 1 3.5 5.6 1.5 1.5 0 0 1 5 4z"/>',
		'mail'            => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3.5 6.5L12 13l8.5-6.5"/>',
		'menu'            => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'           => '<path d="M6 6l12 12M18 6L6 18"/>',
		'check-circle'    => '<circle cx="12" cy="12" r="9"/><path d="M8 12.5l3 3 5.5-6"/>',
		'alert-circle'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7.5V13M12 16.4v.2"/>',
		'file-text'       => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h4"/>',
		'clipboard-check' => '<rect x="5.5" y="4.5" width="13" height="16.5" rx="2"/><path d="M9 3h6v3H9zM9 13.5l2 2 4-4"/>',
		'package'         => '<path d="M12 3l8 4.5v9L12 21l-8-4.5v-9z"/><path d="M4 7.5L12 12l8-4.5M12 12v9"/>',
		'presentation'    => '<rect x="3" y="4" width="18" height="12" rx="1.5"/><path d="M12 16v4M8 20h8"/>',
		'building'        => '<rect x="5" y="3" width="14" height="18" rx="1"/><path d="M9 7h2M13 7h2M9 11h2M13 11h2M10 21v-4h4v4"/>',
		'helmet'          => '<path d="M4 16a8 8 0 0 1 16 0"/><path d="M2.5 16h19v2.5h-19zM10 8.6V6h4v2.6"/>',
		'users'           => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0M16 4.6a3.5 3.5 0 0 1 0 6.8M18 14a6.5 6.5 0 0 1 3.5 6"/>',
		'instagram'       => '<rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.3 6.7v.1"/>',
	);

	$fill = array(
		'linkedin' => '<path d="M6.5 8.5h-3v12h3zM5 3.5a1.75 1.75 0 1 0 0 3.5 1.75 1.75 0 0 0 0-3.5zM20.5 13.3c0-3-1.6-4.9-4.2-4.9-1.4 0-2.4.7-2.8 1.5V8.5h-3v12h3v-6.3c0-1.5.7-2.6 2-2.6s1.9 1 1.9 2.6v6.3h3.1z"/>',
		'facebook' => '<path d="M14 8.5V6.8c0-.8.5-1.3 1.3-1.3H17V2.6h-2.6C11.7 2.6 10.5 4.3 10.5 6.6v1.9H8v3h2.5v9.9H14v-9.9h2.6l.4-3z"/>',
		'youtube'  => '<path fill-rule="evenodd" d="M21.6 7.2a2.6 2.6 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.6 2.6 0 0 0 2.4 7.2 27 27 0 0 0 2 12a27 27 0 0 0 .4 4.8 2.6 2.6 0 0 0 1.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.6 2.6 0 0 0 1.8-1.8A27 27 0 0 0 22 12a27 27 0 0 0-.4-4.8zM10 15V9l5.2 3z"/>',
		'tiktok'   => '<path d="M16.6 3h-3.1v12.2a2.7 2.7 0 1 1-2.7-2.7c.3 0 .6 0 .8.1V9.4a5.9 5.9 0 1 0 5 5.8V9.1a7.4 7.4 0 0 0 4.3 1.4V7.4a4.3 4.3 0 0 1-4.3-4.4z"/>',
	);

	if ( isset( $stroke[ $name ] ) ) {
		$paint = 'fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"';
		$body  = $stroke[ $name ];
	} elseif ( isset( $fill[ $name ] ) ) {
		$paint = 'fill="currentColor"';
		$body  = $fill[ $name ];
	} else {
		return '';
	}

	$a11y = $label
		? 'role="img" aria-label="' . esc_attr( $label ) . '"'
		: 'aria-hidden="true" focusable="false"';

	return sprintf(
		'<svg class="fc-icon %1$s" viewBox="0 0 24 24" width="24" height="24" %2$s %3$s>%4$s</svg>',
		esc_attr( trim( 'fc-icon--' . $name . ' ' . $class ) ),
		$paint,
		$a11y,
		$body
	);
}
