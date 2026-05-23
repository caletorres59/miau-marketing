<?php

defined( 'ABSPATH' ) || exit;

define( 'MM_VERSION', '1.0.0' );
define( 'MM_DIR', get_template_directory() );
define( 'MM_URI', get_template_directory_uri() );

require_once MM_DIR . '/inc/setup.php';
require_once MM_DIR . '/inc/enqueue.php';
require_once MM_DIR . '/inc/cpt.php';
require_once MM_DIR . '/inc/acf-fields.php';
require_once MM_DIR . '/inc/seo.php';
require_once MM_DIR . '/inc/mail.php';
