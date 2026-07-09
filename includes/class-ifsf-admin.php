<?php
/**
 * Admin-side extras: a submenu page under "Our Members" for (re)importing the
 * bundled sample data on demand, in case the activation-time seed didn't run
 * (e.g. the plugin was already active when files were updated).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class IFSF_Admin {

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'add_menu' ) );
		add_action( 'admin_post_ifsf_import_sample_data', array( __CLASS__, 'handle_import' ) );
		add_action( 'admin_notices', array( __CLASS__, 'notices' ) );
	}

	public static function add_menu() {
		add_submenu_page(
			'edit.php?post_type=' . IFSF_Post_Type::POST_TYPE,
			'Sample Data',
			'Sample Data',
			'manage_options',
			'ifsf-sample-data',
			array( __CLASS__, 'render_page' )
		);
	}

	public static function render_page() {
		$count = wp_count_posts( IFSF_Post_Type::POST_TYPE );
		$total = isset( $count->publish ) ? (int) $count->publish : 0;
		?>
		<div class="wrap">
			<h1>IFSF Member Directory — Sample Data</h1>
			<p>There are currently <strong><?php echo esc_html( $total ); ?></strong> published member(s).</p>
			<p>This imports the ~170 real IFSF member companies used in the directory design (company name, country and, where published on ifsf.org, real logos). For Technical Associates, membership level, services, standards and certification status are not publicly listed, so they are generated deterministically per company as illustrative placeholder data — edit any member individually afterwards to enter real values.</p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<?php wp_nonce_field( 'ifsf_import_sample_data' ); ?>
				<input type="hidden" name="action" value="ifsf_import_sample_data" />
				<p>
					<label>
						<input type="checkbox" name="ifsf_wipe_existing" value="1" />
						Delete existing members first (start fresh)
					</label>
				</p>
				<?php submit_button( 'Import Sample Data' ); ?>
			</form>
		</div>
		<?php
	}

	public static function handle_import() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Insufficient permissions.' );
		}
		check_admin_referer( 'ifsf_import_sample_data' );

		if ( ! empty( $_POST['ifsf_wipe_existing'] ) ) {
			IFSF_Sample_Data::delete_all_members();
		}
		$created = IFSF_Sample_Data::seed();

		$redirect = add_query_arg(
			array( 'post_type' => IFSF_Post_Type::POST_TYPE, 'page' => 'ifsf-sample-data', 'ifsf_imported' => (int) $created ),
			admin_url( 'edit.php' )
		);
		wp_safe_redirect( $redirect );
		exit;
	}

	public static function notices() {
		if ( isset( $_GET['ifsf_imported'] ) ) {
			printf(
				'<div class="notice notice-success is-dismissible"><p>%s</p></div>',
				esc_html( sprintf( 'Imported %d sample member(s).', (int) $_GET['ifsf_imported'] ) )
			);
		}
	}
}
