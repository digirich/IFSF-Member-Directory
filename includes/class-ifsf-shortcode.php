<?php
/**
 * Front-end entry points: [ifsf_members_directory] shortcode, a matching
 * Gutenberg block, and a WPBakery Page Builder ("Visual Composer") element —
 * all three funnel into the same render_directory() output.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class IFSF_Shortcode {

	const HANDLE = 'ifsf-members-directory';
	private static $rendered_instance = 0;

	public static function init() {
		add_action( 'init', array( __CLASS__, 'register_block' ) );
		add_action( 'vc_before_init', array( __CLASS__, 'register_wpbakery_element' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'register_assets' ) );
	}

	public static function register_assets() {
		wp_register_style(
			self::HANDLE,
			IFSF_MEMBER_DIRECTORY_URL . 'assets/css/directory.css',
			array(),
			IFSF_MEMBER_DIRECTORY_VERSION
		);
		wp_register_script(
			self::HANDLE,
			IFSF_MEMBER_DIRECTORY_URL . 'assets/js/directory.js',
			array(),
			IFSF_MEMBER_DIRECTORY_VERSION,
			true
		);
	}

	public static function render_directory() {
		wp_enqueue_style( self::HANDLE );
		wp_enqueue_script( self::HANDLE );

		self::$rendered_instance++;
		$instance_id = 'ifsf-directory-' . self::$rendered_instance;

		$members = IFSF_Data::get_all_members();

		$countries = array();
		foreach ( $members as $m ) {
			if ( ! empty( $m['country'] ) ) {
				$countries[ $m['country'] ] = true;
			}
		}
		$countries = array_keys( $countries );
		sort( $countries );

		$config = array(
			'memberTypes'   => IFSF_Config::member_types(),
			'services'      => IFSF_Config::services(),
			'legacy'        => IFSF_Config::legacy_standards(),
			'api'           => IFSF_Config::api_standards(),
			'levels'        => IFSF_Config::membership_levels(),
			'countries'     => $countries,
		);

		wp_localize_script( self::HANDLE, 'ifsfDirectoryData_' . self::$rendered_instance, array(
			'members' => $members,
			'config'  => $config,
		) );

		ob_start();
		?>
		<div id="<?php echo esc_attr( $instance_id ); ?>" class="ifsf-directory" data-instance="<?php echo esc_attr( self::$rendered_instance ); ?>">
			<noscript><p>Please enable JavaScript to browse the IFSF members directory.</p></noscript>
		</div>
		<script>
			(function(){
				if ( typeof window.ifsfDirectoryInit === 'function' ) {
					window.ifsfDirectoryInit( <?php echo wp_json_encode( $instance_id ); ?>, window[ 'ifsfDirectoryData_<?php echo (int) self::$rendered_instance; ?>' ] );
				} else {
					document.addEventListener( 'DOMContentLoaded', function () {
						window.ifsfDirectoryInit( <?php echo wp_json_encode( $instance_id ); ?>, window[ 'ifsfDirectoryData_<?php echo (int) self::$rendered_instance; ?>' ] );
					} );
				}
			})();
		</script>
		<?php
		return ob_get_clean();
	}

	public static function register_block() {
		if ( ! function_exists( 'register_block_type' ) ) {
			return;
		}
		wp_register_script(
			'ifsf-members-directory-block',
			IFSF_MEMBER_DIRECTORY_URL . 'blocks/members-directory/block.js',
			array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n', 'wp-server-side-render' ),
			IFSF_MEMBER_DIRECTORY_VERSION,
			true
		);

		register_block_type( 'ifsf/members-directory', array(
			'editor_script'   => 'ifsf-members-directory-block',
			'render_callback' => array( __CLASS__, 'render_directory_block' ),
		) );
	}

	public static function render_directory_block( $attributes, $content ) {
		return self::render_directory();
	}

	public static function register_wpbakery_element() {
		if ( ! function_exists( 'vc_map' ) ) {
			return;
		}
		vc_map( array(
			'name'        => 'IFSF Members Directory',
			'base'        => 'ifsf_members_directory',
			'description' => 'Searchable, filterable IFSF member directory (full members, technical associates, partner organisations, associate members, affiliated organisations).',
			'category'    => 'Content',
			'icon'        => 'icon-wpb-simple-grid',
			'params'      => array(),
		) );
	}
}

// WPBakery renders shortcodes by calling a function named after the shortcode "base".
if ( ! function_exists( 'ifsf_members_directory' ) ) {
	function ifsf_members_directory( $atts, $content = null ) {
		return IFSF_Shortcode::render_directory();
	}
}
add_shortcode( 'ifsf_members_directory', 'ifsf_members_directory' );
