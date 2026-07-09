<?php
/**
 * Builds the fully-resolved, display-ready data object for a single member post.
 * All "business logic" (badge labels/colours, initials, certification status,
 * logo resolution) lives here so the front-end JS only has to filter/sort/render.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class IFSF_Data {

	/** Deterministic initials from a company name, mirroring the design's algorithm. */
	public static function initials( $name ) {
		$words = preg_split( '/\s+/', trim( $name ) );
		$caps  = array();
		foreach ( $words as $w ) {
			if ( isset( $w[0] ) && $w[0] === mb_strtoupper( $w[0] ) ) {
				$caps[] = mb_substr( $w, 0, 1 );
			}
			if ( count( $caps ) >= 2 ) {
				break;
			}
		}
		return mb_strtoupper( implode( '', array_slice( $caps, 0, 2 ) ) );
	}

	/** Simple deterministic string hash (djb2-like), matching the design's hashStr(). */
	public static function hash_str( $str ) {
		$h = 0;
		for ( $i = 0; $i < strlen( $str ); $i++ ) {
			$h = ( $h * 31 + ord( $str[ $i ] ) ) & 0xFFFFFFFF;
		}
		return $h;
	}

	public static function avatar_color( $name ) {
		$colors = IFSF_Config::avatar_colors();
		$h      = self::hash_str( $name );
		return $colors[ $h % count( $colors ) ];
	}

	/** Build the full display-ready payload for one member post. */
	public static function get_member_payload( $post ) {
		$post_id = $post->ID;

		$member_type = get_post_meta( $post_id, '_ifsf_member_type', true );
		$level       = get_post_meta( $post_id, '_ifsf_membership_level', true );
		$country     = get_post_meta( $post_id, '_ifsf_country', true );
		$website     = get_post_meta( $post_id, '_ifsf_website', true );
		$logo_url    = get_post_meta( $post_id, '_ifsf_logo_url', true );
		$services    = get_post_meta( $post_id, '_ifsf_services', true );
		$legacy_sup  = get_post_meta( $post_id, '_ifsf_legacy_supported', true );
		$legacy_cert = get_post_meta( $post_id, '_ifsf_legacy_certified', true );
		$api_sup     = get_post_meta( $post_id, '_ifsf_api_supported', true );
		$api_cert    = get_post_meta( $post_id, '_ifsf_api_certified', true );

		$services    = is_array( $services ) ? $services : array();
		$legacy_sup  = is_array( $legacy_sup ) ? $legacy_sup : array();
		$legacy_cert = is_array( $legacy_cert ) ? $legacy_cert : array();
		$api_sup     = is_array( $api_sup ) ? $api_sup : array();
		$api_cert    = is_array( $api_cert ) ? $api_cert : array();

		$member_types      = IFSF_Config::member_types();
		$type_abbr         = IFSF_Config::member_type_abbr();
		$type_style        = IFSF_Config::member_type_style();
		$levels            = IFSF_Config::membership_levels();
		$level_style       = IFSF_Config::membership_level_style();
		$services_opt      = IFSF_Config::services();
		$legacy_opt        = IFSF_Config::legacy_standards();
		$api_opt           = IFSF_Config::api_standards();

		$is_ta = ( 'technical_associate' === $member_type );

		if ( $is_ta && isset( $levels[ $level ] ) ) {
			$badge_label = $levels[ $level ];
			$badge_style = isset( $level_style[ $level ] ) ? $level_style[ $level ] : array( 'bg' => '#E7E7E9', 'text' => '#5B5A62' );
		} else {
			$badge_label = isset( $type_abbr[ $member_type ] ) ? $type_abbr[ $member_type ] : ( isset( $member_types[ $member_type ] ) ? $member_types[ $member_type ] : 'Member' );
			$badge_style = isset( $type_style[ $member_type ] ) ? $type_style[ $member_type ] : array( 'bg' => '#F0EDE7', 'text' => '#5B564D' );
		}

		$legacy_rows = array();
		foreach ( $legacy_sup as $slug ) {
			if ( ! isset( $legacy_opt[ $slug ] ) ) {
				continue;
			}
			$legacy_rows[] = array(
				'name'         => $legacy_opt[ $slug ],
				'certified'    => in_array( $slug, $legacy_cert, true ),
				'notCertified' => ! in_array( $slug, $legacy_cert, true ),
			);
		}
		$api_rows = array();
		foreach ( $api_sup as $slug ) {
			if ( ! isset( $api_opt[ $slug ] ) ) {
				continue;
			}
			$api_rows[] = array(
				'name'         => $api_opt[ $slug ],
				'certified'    => in_array( $slug, $api_cert, true ),
				'notCertified' => ! in_array( $slug, $api_cert, true ),
			);
		}

		$has_standards = ! empty( $legacy_sup ) || ! empty( $api_sup );
		$is_certified  = ! empty( $legacy_cert ) || ! empty( $api_cert );

		if ( ! $has_standards ) {
			$cert_label = 'Not applicable';
			$cert_color = '#9A9488';
		} elseif ( $is_certified ) {
			$cert_label = 'Certified';
			$cert_color = '#1F7A47';
		} else {
			$cert_label = 'Not yet certified';
			$cert_color = '#B0472F';
		}

		// Logo resolution order: Featured Image -> Logo URL meta fallback -> favicon-by-domain -> initials.
		$logo = '';
		if ( has_post_thumbnail( $post_id ) ) {
			$logo = get_the_post_thumbnail_url( $post_id, 'medium' );
		} elseif ( ! empty( $logo_url ) ) {
			$logo = $logo_url;
		} elseif ( ! empty( $website ) ) {
			$domain = preg_replace( '#^https?://#', '', $website );
			$domain = trim( $domain, '/' );
			$logo   = 'https://www.google.com/s2/favicons?domain=' . rawurlencode( $domain ) . '&sz=128';
		}

		$service_tags = array();
		foreach ( $services as $slug ) {
			if ( isset( $services_opt[ $slug ] ) ) {
				$service_tags[] = $services_opt[ $slug ];
			}
		}

		$blurb = trim( wp_strip_all_tags( $post->post_content ) );
		if ( '' === $blurb ) {
			$type_label = isset( $member_types[ $member_type ] ) ? $member_types[ $member_type ] : 'Member';
			$blurb      = $type_label . ' of IFSF' . ( $country ? ', based in ' . $country . '.' : '.' );
		}

		return array(
			'id'             => $post_id,
			'company'        => get_the_title( $post_id ),
			'memberType'     => $member_type,
			'memberTypeLabel'=> isset( $member_types[ $member_type ] ) ? $member_types[ $member_type ] : '',
			'level'          => $level,
			'badgeLabel'     => $badge_label,
			'levelBg'        => $badge_style['bg'],
			'levelTextColor' => $badge_style['text'],
			'country'        => $country,
			'hqLabel'        => 'HQ · ' . $country,
			'website'        => $website,
			'services'       => array_values( $services ),
			'serviceTags'    => $service_tags,
			'legacyRows'     => $legacy_rows,
			'apiRows'        => $api_rows,
			'legacySupported'=> array_values( $legacy_sup ),
			'apiSupported'   => array_values( $api_sup ),
			'hasLegacy'      => count( $legacy_rows ) > 0,
			'noLegacy'       => 0 === count( $legacy_rows ),
			'hasApi'         => count( $api_rows ) > 0,
			'noApi'          => 0 === count( $api_rows ),
			'legacyCount'    => count( $legacy_rows ),
			'apiCount'       => count( $api_rows ),
			'isCertified'    => $is_certified,
			'certLabel'      => $cert_label,
			'certColor'      => $cert_color,
			'initials'       => self::initials( get_the_title( $post_id ) ),
			'avatarBg'       => self::avatar_color( get_the_title( $post_id ) ),
			'logoUrl'        => $logo,
			'showLogo'       => ! empty( $logo ),
			'showInitials'   => empty( $logo ),
			'blurb'          => $blurb,
		);
	}

	/** Fetch every published member, resolved and ready for the front end. */
	public static function get_all_members() {
		$query = new WP_Query( array(
			'post_type'      => IFSF_Post_Type::POST_TYPE,
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => 'title',
			'order'          => 'ASC',
			'no_found_rows'  => true,
		) );

		$members = array();
		foreach ( $query->posts as $post ) {
			$members[] = self::get_member_payload( $post );
		}
		wp_reset_postdata();

		return $members;
	}
}
