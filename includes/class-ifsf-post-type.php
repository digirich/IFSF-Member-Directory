<?php
/**
 * Registers the ifsf_member custom post type and its "Member Details" meta box,
 * where every directory field (member type, level, country, services, standards,
 * certification, logo fallback) is edited.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class IFSF_Post_Type {

	const POST_TYPE = 'ifsf_member';

	public static function init() {
		add_action( 'init', array( __CLASS__, 'register_post_type' ) );
		add_action( 'add_meta_boxes', array( __CLASS__, 'add_meta_box' ) );
		add_action( 'save_post_' . self::POST_TYPE, array( __CLASS__, 'save_meta' ) );
		add_filter( 'manage_' . self::POST_TYPE . '_posts_columns', array( __CLASS__, 'admin_columns' ) );
		add_action( 'manage_' . self::POST_TYPE . '_posts_custom_column', array( __CLASS__, 'admin_column_content' ), 10, 2 );
	}

	public static function register_post_type() {
		$labels = array(
			'name'               => 'Members',
			'singular_name'      => 'Member',
			'add_new'            => 'Add New Member',
			'add_new_item'       => 'Add New Member',
			'edit_item'          => 'Edit Member',
			'new_item'           => 'New Member',
			'view_item'          => 'View Member',
			'search_items'       => 'Search Members',
			'not_found'          => 'No members found',
			'not_found_in_trash' => 'No members found in Trash',
			'menu_name'          => 'Our Members',
			'all_items'          => 'All Members',
		);

		register_post_type( self::POST_TYPE, array(
			'labels'        => $labels,
			'public'        => true,
			'show_in_menu'  => true,
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-groups',
			'supports'      => array( 'title', 'editor', 'thumbnail' ),
			'has_archive'   => false,
			'rewrite'       => array( 'slug' => 'member' ),
			'capability_type' => 'post',
		) );
	}

	public static function add_meta_box() {
		add_meta_box(
			'ifsf_member_details',
			'Member Details',
			array( __CLASS__, 'render_meta_box' ),
			self::POST_TYPE,
			'normal',
			'high'
		);
	}

	/** Small helper: render a group of checkboxes for a slug=>label list against a saved array of slugs. */
	private static function render_checkbox_group( $name, $options, $saved, $columns = 2 ) {
		$saved = is_array( $saved ) ? $saved : array();
		echo '<div style="columns:' . (int) $columns . ';-webkit-columns:' . (int) $columns . ';">';
		foreach ( $options as $slug => $label ) {
			printf(
				'<label style="display:block;margin-bottom:6px;break-inside:avoid;"><input type="checkbox" name="%1$s[]" value="%2$s" %3$s /> %4$s</label>',
				esc_attr( $name ),
				esc_attr( $slug ),
				checked( in_array( $slug, $saved, true ), true, false ),
				esc_html( $label )
			);
		}
		echo '</div>';
	}

	public static function render_meta_box( $post ) {
		wp_nonce_field( 'ifsf_save_member', 'ifsf_member_nonce' );

		$member_type  = get_post_meta( $post->ID, '_ifsf_member_type', true );
		$level        = get_post_meta( $post->ID, '_ifsf_membership_level', true );
		$country      = get_post_meta( $post->ID, '_ifsf_country', true );
		$website      = get_post_meta( $post->ID, '_ifsf_website', true );
		$logo_url     = get_post_meta( $post->ID, '_ifsf_logo_url', true );
		$services     = get_post_meta( $post->ID, '_ifsf_services', true );
		$legacy_sup   = get_post_meta( $post->ID, '_ifsf_legacy_supported', true );
		$legacy_cert  = get_post_meta( $post->ID, '_ifsf_legacy_certified', true );
		$api_sup      = get_post_meta( $post->ID, '_ifsf_api_supported', true );
		$api_cert     = get_post_meta( $post->ID, '_ifsf_api_certified', true );

		$member_types = IFSF_Config::member_types();
		$levels       = IFSF_Config::membership_levels();
		$services_opt = IFSF_Config::services();
		$legacy_opt   = IFSF_Config::legacy_standards();
		$api_opt      = IFSF_Config::api_standards();
		?>
		<style>
			.ifsf-field { margin-bottom: 20px; }
			.ifsf-field label.main { display:block; font-weight:600; margin-bottom:6px; }
			.ifsf-field .desc { color:#666; font-size:12px; margin-top:4px; }
			.ifsf-standard-row { display:flex; align-items:center; gap:18px; padding:6px 0; border-bottom:1px solid #eee; }
			.ifsf-standard-row .name { flex: 1; }
		</style>

		<div class="ifsf-field">
			<label class="main" for="ifsf_member_type">Member type</label>
			<select name="ifsf_member_type" id="ifsf_member_type">
				<?php foreach ( $member_types as $slug => $label ) : ?>
					<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $member_type, $slug ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
			<div class="desc">Controls which top tab (All / Full Members / Technical Associates / …) this member appears under.</div>
		</div>

		<div class="ifsf-field">
			<label class="main" for="ifsf_membership_level">Membership level</label>
			<select name="ifsf_membership_level" id="ifsf_membership_level">
				<option value="">— None —</option>
				<?php foreach ( $levels as $slug => $label ) : ?>
					<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $level, $slug ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
			<div class="desc">Gold / Silver / Bronze tier. Mainly used for Technical Associates; other member types show their member type as the badge instead.</div>
		</div>

		<div class="ifsf-field">
			<label class="main" for="ifsf_country">Country</label>
			<input type="text" class="regular-text" name="ifsf_country" id="ifsf_country" value="<?php echo esc_attr( $country ); ?>" placeholder="e.g. United Kingdom" />
		</div>

		<div class="ifsf-field">
			<label class="main" for="ifsf_website">Website domain</label>
			<input type="text" class="regular-text" name="ifsf_website" id="ifsf_website" value="<?php echo esc_attr( $website ); ?>" placeholder="e.g. example.com" />
			<div class="desc">Used to fetch a favicon as a logo fallback if no Featured Image or Logo URL is set.</div>
		</div>

		<div class="ifsf-field">
			<label class="main" for="ifsf_logo_url">Logo URL (fallback)</label>
			<input type="url" class="regular-text" name="ifsf_logo_url" id="ifsf_logo_url" value="<?php echo esc_attr( $logo_url ); ?>" placeholder="https://…" />
			<div class="desc">Used only if no Featured Image is set on this post. Set the Featured Image (right-hand panel) to upload a real logo instead.</div>
		</div>

		<div class="ifsf-field">
			<label class="main">Services provided</label>
			<?php self::render_checkbox_group( 'ifsf_services', $services_opt, $services, 3 ); ?>
		</div>

		<div class="ifsf-field">
			<label class="main" style="color:#8A6A2A;">Legacy / XML standards</label>
			<div class="desc" style="margin-top:0;margin-bottom:8px;">Tick "Supported" if the member's product supports the standard; tick "Certified" if that support has been certified by IFSF.</div>
			<?php foreach ( $legacy_opt as $slug => $label ) :
				$is_sup  = is_array( $legacy_sup ) && in_array( $slug, $legacy_sup, true );
				$is_cert = is_array( $legacy_cert ) && in_array( $slug, $legacy_cert, true );
				?>
				<div class="ifsf-standard-row">
					<span class="name"><?php echo esc_html( $label ); ?></span>
					<label><input type="checkbox" name="ifsf_legacy_supported[]" value="<?php echo esc_attr( $slug ); ?>" <?php checked( $is_sup ); ?> /> Supported</label>
					<label><input type="checkbox" name="ifsf_legacy_certified[]" value="<?php echo esc_attr( $slug ); ?>" <?php checked( $is_cert ); ?> /> Certified</label>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="ifsf-field">
			<label class="main" style="color:#1E5F8C;">API standards</label>
			<div class="desc" style="margin-top:0;margin-bottom:8px;">Newer REST / JSON API standards.</div>
			<?php foreach ( $api_opt as $slug => $label ) :
				$is_sup  = is_array( $api_sup ) && in_array( $slug, $api_sup, true );
				$is_cert = is_array( $api_cert ) && in_array( $slug, $api_cert, true );
				?>
				<div class="ifsf-standard-row">
					<span class="name"><?php echo esc_html( $label ); ?></span>
					<label><input type="checkbox" name="ifsf_api_supported[]" value="<?php echo esc_attr( $slug ); ?>" <?php checked( $is_sup ); ?> /> Supported</label>
					<label><input type="checkbox" name="ifsf_api_certified[]" value="<?php echo esc_attr( $slug ); ?>" <?php checked( $is_cert ); ?> /> Certified</label>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="ifsf-field">
			<div class="desc">The post's main content editor above is used as the member's "About" blurb shown in the detail drawer. The Featured Image (right-hand panel) is used as the company logo.</div>
		</div>
		<?php
	}

	public static function save_meta( $post_id ) {
		if ( ! isset( $_POST['ifsf_member_nonce'] ) || ! wp_verify_nonce( $_POST['ifsf_member_nonce'], 'ifsf_save_member' ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$text_fields = array(
			'ifsf_member_type'       => '_ifsf_member_type',
			'ifsf_membership_level'  => '_ifsf_membership_level',
			'ifsf_country'           => '_ifsf_country',
			'ifsf_website'           => '_ifsf_website',
		);
		foreach ( $text_fields as $field => $meta_key ) {
			$value = isset( $_POST[ $field ] ) ? sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) : '';
			update_post_meta( $post_id, $meta_key, $value );
		}

		$logo_url = isset( $_POST['ifsf_logo_url'] ) ? esc_url_raw( wp_unslash( $_POST['ifsf_logo_url'] ) ) : '';
		update_post_meta( $post_id, '_ifsf_logo_url', $logo_url );

		$array_fields = array(
			'ifsf_services'          => '_ifsf_services',
			'ifsf_legacy_supported'  => '_ifsf_legacy_supported',
			'ifsf_legacy_certified'  => '_ifsf_legacy_certified',
			'ifsf_api_supported'     => '_ifsf_api_supported',
			'ifsf_api_certified'     => '_ifsf_api_certified',
		);
		foreach ( $array_fields as $field => $meta_key ) {
			$value = isset( $_POST[ $field ] ) && is_array( $_POST[ $field ] )
				? array_map( 'sanitize_text_field', wp_unslash( $_POST[ $field ] ) )
				: array();
			update_post_meta( $post_id, $meta_key, $value );
		}
	}

	public static function admin_columns( $columns ) {
		$new = array();
		foreach ( $columns as $key => $label ) {
			$new[ $key ] = $label;
			if ( 'title' === $key ) {
				$new['ifsf_member_type'] = 'Member Type';
				$new['ifsf_level']       = 'Level';
				$new['ifsf_country']     = 'Country';
			}
		}
		return $new;
	}

	public static function admin_column_content( $column, $post_id ) {
		if ( 'ifsf_member_type' === $column ) {
			$types = IFSF_Config::member_types();
			$slug  = get_post_meta( $post_id, '_ifsf_member_type', true );
			echo esc_html( isset( $types[ $slug ] ) ? $types[ $slug ] : '—' );
		} elseif ( 'ifsf_level' === $column ) {
			$levels = IFSF_Config::membership_levels();
			$slug   = get_post_meta( $post_id, '_ifsf_membership_level', true );
			echo esc_html( isset( $levels[ $slug ] ) ? $levels[ $slug ] : '—' );
		} elseif ( 'ifsf_country' === $column ) {
			echo esc_html( get_post_meta( $post_id, '_ifsf_country', true ) ?: '—' );
		}
	}
}
