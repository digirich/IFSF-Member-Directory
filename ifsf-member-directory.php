<?php
/**
 * Plugin Name: IFSF Member Directory
 * Plugin URI: https://ifsf.org
 * Description: A searchable, filterable "Our Members" directory (Full Members, Technical Associates, Partner Organisations, Associate Members, Affiliated Organisations) with member level, services, standards (Legacy/XML + API) and certification-status filtering. Provides a "Member" custom post type, a [ifsf_members_directory] shortcode, a Gutenberg block and a WPBakery Page Builder element.
 * Version: 1.0.0
 * Author: IFSF
 * License: GPL-2.0-or-later
 * Text Domain: ifsf-member-directory
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'IFSF_MEMBER_DIRECTORY_VERSION', '1.0.0' );
define( 'IFSF_MEMBER_DIRECTORY_FILE', __FILE__ );
define( 'IFSF_MEMBER_DIRECTORY_DIR', plugin_dir_path( __FILE__ ) );
define( 'IFSF_MEMBER_DIRECTORY_URL', plugin_dir_url( __FILE__ ) );

require_once IFSF_MEMBER_DIRECTORY_DIR . 'includes/class-ifsf-config.php';
require_once IFSF_MEMBER_DIRECTORY_DIR . 'includes/class-ifsf-post-type.php';
require_once IFSF_MEMBER_DIRECTORY_DIR . 'includes/class-ifsf-data.php';
require_once IFSF_MEMBER_DIRECTORY_DIR . 'includes/class-ifsf-shortcode.php';
require_once IFSF_MEMBER_DIRECTORY_DIR . 'includes/class-ifsf-sample-data.php';
require_once IFSF_MEMBER_DIRECTORY_DIR . 'includes/class-ifsf-admin.php';

IFSF_Post_Type::init();
IFSF_Shortcode::init();
IFSF_Admin::init();

register_activation_hook( __FILE__, array( 'IFSF_Sample_Data', 'maybe_seed_on_activation' ) );
