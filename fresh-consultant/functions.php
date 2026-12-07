<?php
/**
 * Fresh Consultant theme bootstrap.
 *
 * @package FreshConsultant
 */

defined( 'ABSPATH' ) || exit;

define( 'FC_VERSION', '1.0.0' );
define( 'FC_DIR', get_template_directory() );
define( 'FC_URI', get_template_directory_uri() );

require FC_DIR . '/inc/setup.php';
require FC_DIR . '/inc/icons.php';
require FC_DIR . '/inc/post-types.php';
require FC_DIR . '/inc/meta-boxes.php';
require FC_DIR . '/inc/customizer.php';
require FC_DIR . '/inc/template-tags.php';
require FC_DIR . '/inc/training-query.php';
require FC_DIR . '/inc/registration.php';
require FC_DIR . '/inc/demo-content.php';
