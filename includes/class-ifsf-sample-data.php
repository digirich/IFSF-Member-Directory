<?php
/**
 * Bundled sample data: ports the ~170 real IFSF member companies (and the
 * deterministic placeholder-profile generator) from the original design mockup
 * so the plugin ships fully populated out of the box, exactly matching the
 * design's illustrative data.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class IFSF_Sample_Data {

	const SEEDED_OPTION = 'ifsf_sample_data_seeded';

	public static function maybe_seed_on_activation() {
		if ( get_option( self::SEEDED_OPTION ) ) {
			return;
		}
		$existing = wp_count_posts( IFSF_Post_Type::POST_TYPE );
		$has_any  = $existing && ( (int) $existing->publish + (int) $existing->draft + (int) $existing->pending > 0 );
		if ( ! $has_any ) {
			self::seed();
		}
		update_option( self::SEEDED_OPTION, 1 );
	}

	public static function delete_all_members() {
		$posts = get_posts( array(
			'post_type'      => IFSF_Post_Type::POST_TYPE,
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
		) );
		foreach ( $posts as $post_id ) {
			wp_delete_post( $post_id, true );
		}
	}

	/** Technical Associates: real company + country + website domain (may be null), IFSF roster. */
	private static function ta_members() {
		return array(
			array( 'Pesapal', 'Africa', 'pesapal.com' ), array( 'StepForward', 'Africa', 'steppro.ao' ),
			array( 'OrionTech', 'Argentina', 'oriontech.com.ar' ),
			array( 'Navta Technology Ltd', 'Armenia', 'navta-tech.com' ),
			array( 'AVIA International', 'Austria', 'avia-international.com' ),
			array( 'Titan Cloud', 'Australia', 'titancloud.com' ),
			array( 'Dover Fuelling Solutions', 'Belgium', 'doverfuelingsolutions.com' ), array( 'ICASA', 'Belgium', 'icasa-group.com' ), array( 'OpenWay Europe S.A.', 'Belgium', 'openwaygroup.com' ), array( 'Mastercard Europe', 'Belgium', 'mastercard.com' ), array( 'Romac Fuels', 'Belgium', 'romacfuels.com' ),
			array( 'Bejing Sanki Petroleum Technology Co Ltd', 'China', 'sankichina.com' ), array( 'Censtar Science & Technology Co. Ltd', 'China', null ), array( 'Guangzhou ACE Renovation Engineering Co.,Ltd', 'China', 'gzace.com' ), array( 'Hongyang Group Co., Ltd.', 'China', 'chinahongyang.com' ), array( 'Wenzhou Changlong Fuel', 'China', 'zchanglong.com' ),
			array( 'Beta Control Ltd', 'Czech Republic', 'betacontrol.cz' ), array( 'Ready2Wash', 'Czech Republic', 'ready2wash.com' ), array( 'Tatsuno Europe a.s.', 'Czech Republic', 'tatsuno-europe.com' ), array( 'UNICODE SYSTEMS s.r.o.', 'Czech Republic', 'unicode.cz' ), array( 'WAG Payment Solutions AS', 'Czech Republic', 'eurowag.com' ),
			array( 'A2i Systems', 'Denmark', 'a2isystems.com' ), array( 'Logos Payment Solutions', 'Denmark', 'logospayments.com' ), array( "Trucks'NB", 'Denmark', 'trucksnb.eu' ),
			array( 'Astro Baltics', 'Estonia', 'astrobaltics.eu' ), array( 'Olerex', 'Estonia', 'olerex.ee' ),
			array( 'Finnpos Systems Oy', 'Finland', 'openpos.tech' ), array( 'Fujitsu Finland Oy', 'Finland', 'fujitsu.com' ), array( 'St1 OY', 'Finland', 'st1.eu' ), array( 'Nexi Group', 'Finland', 'nexigroup.com' ),
			array( 'AMEX Payment Services Ltd', 'France', 'americanexpress.com' ), array( 'FillnDrive', 'France', 'fillndrive.com' ), array( 'Madic Industries', 'France', 'lafon.fr' ), array( 'MaxiCoffee Support', 'France', 'maxicoffee.com' ),
			array( 'AGES Maut System', 'Germany', 'ages.de' ), array( 'Diebold Nixdorf International GmbH', 'Germany', 'dieboldnixdorf.com' ), array( 'DKV Mobility Services Business', 'Germany', 'dkv-mobility.com' ), array( 'Gesytec GmbH', 'Germany', 'gesytec.de' ), array( 'GK Software', 'Germany', 'gk-software.com' ), array( 'Hectronic GmbH', 'Germany', 'hectronic.com' ), array( 'HUTH Elektonik Systeme GmbH', 'Germany', 'huth-software.de' ), array( 'I. Dohmann GmbH', 'Germany', 'dohmanngmbh.de' ), array( 'Julius Stiglechner GmbH', 'Germany', 'stiglechner.com' ), array( 'Lavego AG', 'Germany', 'lavego.de' ), array( 'Otto Christ AG', 'Germany', 'christ-ag.com' ), array( 'Pace Telematics GmbH', 'Germany', 'connectedfueling.com' ), array( 'Ratio Elektronik GmbH', 'Germany', 'ratio-elektronik.com' ), array( 'Saltcreek GmbH & Co KG', 'Germany', 'saltcreek.at' ), array( 'Scheidt & Bachmann Energy Retail Solutions GmbH', 'Germany', 'scheidt-bachmann.de' ), array( 'SRC GmbH', 'Germany', 'src-gmbh.de' ), array( 'Tankpool24', 'Germany', 'tankpool24.eu' ), array( 'TCS Cards & Services GMBH', 'Germany', 'gnc-cardservices.de' ), array( 'Thinxnet GmbH', 'Germany', 'thinxnet.com' ), array( 'Union Tank Eckstein GmbH & Co. KG', 'Germany', 'uta.com' ), array( 'WashTec Cleaning Technologie', 'Germany', 'washtec.com' ), array( 'WEAT', 'Germany', 'weat.de' ),
			array( 'Spyrides', 'Greece', 'spyrides.gr' ), array( 'Epsilon SingularLogic', 'Greece', 'epsilonnet.gr' ),
			array( 'Euronet', 'Hungary', 'euronetworldwide.com' ), array( 'Kvaliwash', 'Hungary', 'kvaliwash.com' ), array( 'Multicore Keresekedelmi és Szolgáltató Kft', 'Hungary', 'euronetatms.com' ), array( 'Senso Media Zrt', 'Hungary', 'sensomedia.hu' ),
			array( 'Aquarama Srl', 'Italy', 'aquarama.it' ), array( 'Engineering Ingegneria Informatica Spa', 'Italy', 'eng.it' ), array( 'Fortech srl', 'Italy', 'fortech.it' ), array( 'Icad Sistemi Srl', 'Italy', 'icadsistemi.com' ),
			array( 'Nayax', 'Israel', 'nayax.com' ), array( 'Picafuel', 'Israel', 'picafuel.com' ),
			array( 'EquensWorldline SE', 'Netherlands', 'worldline.com' ), array( 'Haia Consultancy', 'Netherlands', 'haia-consultancy.nl' ), array( 'Lodder EV', 'Netherlands', 'loddersoftware.com' ), array( 'MoveYou', 'Netherlands', 'moveyou.com' ),
			array( 'Compac Industries Ltd', 'New Zealand', 'compac.co.nz' ),
			array( 'CGI Norge AS', 'Norway', 'cgi.com' ),
			array( 'Comarch S.A.', 'Poland', 'comarch.com' ),
			array( 'Petrotec-Inovacao e Industria SA', 'Portugal', 'petrotec.com' ),
			array( 'Artisoft', 'Puerto Rico', 'artisoftlabs.com' ),
			array( 'Woojoo PNC Inc.', 'Republic of Korea', 'wjpnc.com' ),
			array( 'Petrosol', 'Romania', 'petrosol.ro' ), array( 'Smartdiesel SRL', 'Romania', 'smartdiesel.com' ),
			array( 'Petrol d.d. Ljubljana', 'Slovenia', 'petrol.eu' ),
			array( '2i', 'Spain', '2ionline.com' ), array( 'Alvic', 'Spain', 'alvic.net' ), array( 'Andamur', 'Spain', 'andamur.com' ), array( 'DISA Holding Energético S.L.U', 'Spain', 'disagrupo.es' ), array( 'Istobal', 'Spain', 'istobal.com' ), array( 'NTT Data', 'Spain', 'nttdata.com' ), array( 'Petronics Technologica', 'Spain', 'petronics.es' ),
			array( 'Card Network Solutions', 'Sweden', 'cardnetworksolutions.com' ), array( 'Fillngo I Sverige AB', 'Sweden', 'fillngo.se' ), array( 'Swedbank', 'Sweden', 'swedbank.com' ),
			array( 'Bica AG', 'Switzerland', 'cirrusoft.com' ), array( 'Winarco', 'Switzerland', 'winarco.ch' ),
			array( 'Diyar United Company', 'United Arab Emirates', 'diyarme.com' ), array( 'FuelTrans FZ LLC', 'United Arab Emirates', 'fuel-trans.com' ),
			array( 'Allstar Business Solutions', 'United Kingdom', 'allstarcard.co.uk' ), array( 'FIS Payments Ltd', 'United Kingdom', 'fisglobal.com' ), array( 'Gilbarco Veeder-Root', 'United Kingdom', 'gilbarco.com' ), array( 'Integration Technologies Ltd', 'United Kingdom', null ), array( 'Oyslans', 'United Kingdom', 'oyslans.com' ), array( 'Transaction Network Services (TNS)', 'United Kingdom', 'tnsi.com' ), array( 'The ai Corporation', 'United Kingdom', 'aicorporation.com' ), array( 'The Fuel Company', 'United Kingdom', 'tfc-power.com' ), array( 'Titan Cloud', 'United Kingdom', 'titancloud.com' ), array( 'UK Fuels Ltd', 'United Kingdom', 'ukfuels.co.uk' ), array( 'Cardtrend UK Ltd', 'United Kingdom', 'cardtrend.com' ),
			array( 'Loyalty Methods', 'United States', 'loyaltymethods.com' ), array( 'NCR Voyix', 'United States', 'ncrvoyix.com' ), array( 'PDI Software', 'United States', 'pdisoftware.com' ), array( 'P97 Networks, Inc.', 'United States', 'p97.com' ), array( 'Sorrento Technologies', 'United States', 'sorrentotech.com' ), array( 'Titan Cloud', 'United States', 'titancloud.com' ), array( 'Tote Technologies', 'United States', 'tote.ai' ), array( 'Visa', 'United States', 'visa.com' ),
		);
	}

	/** Other published member categories: real logos hosted on ifsf.org. */
	private static function other_members() {
		return array(
			array( 'bp', 'United Kingdom', 'full_member', 'https://ifsf.org/wp-content/uploads/2018/06/bp-logo_0.jpg' ),
			array( 'Shell', 'Netherlands', 'full_member', 'https://ifsf.org/wp-content/uploads/2018/06/shell_0.jpg' ),
			array( 'Circle K', 'Canada', 'full_member', 'https://ifsf.org/wp-content/uploads/2018/06/circle_k_logo_detail.png' ),
			array( 'TotalEnergies', 'France', 'full_member', 'https://ifsf.org/wp-content/uploads/2021/09/TotalEnergies_Logos_ColorTotalEnergies_Logo_RGB-150x150.png' ),
			array( 'Q8 (Kuwait Petroleum)', 'Netherlands', 'full_member', 'https://ifsf.org/wp-content/uploads/2018/06/q8_0.png' ),
			array( 'OMV', 'Austria', 'full_member', 'https://ifsf.org/wp-content/uploads/2018/06/omvlogo.jpg' ),
			array( 'ExxonMobil', 'United States', 'full_member', 'https://ifsf.org/wp-content/uploads/2018/06/exxon_mobil_logo.svg_.png' ),
			array( 'Conexxus', 'United States', 'partner_organisation', 'https://ifsf.org/wp-content/uploads/2020/01/conexxus-300x169.jpg' ),
			array( 'nexo', 'Belgium', 'partner_organisation', 'https://ifsf.org/wp-content/uploads/2018/06/nexo_logo-300x128.jpg' ),
			array( 'Smart Payment Association', 'Belgium', 'partner_organisation', 'https://ifsf.org/wp-content/uploads/2018/06/spa_logo_full_colour_rgb.jpg' ),
			array( 'UNITI expo', 'Germany', 'partner_organisation', 'https://ifsf.org/wp-content/uploads/2026/01/UNITIexpo2026_date_EN.png' ),
			array( 'Forecourt Tech', 'United Kingdom', 'partner_organisation', 'https://ifsf.org/wp-content/uploads/2026/02/fct26-Logo-Stacked-colour-1.png' ),
			array( 'EV Roaming Foundation', 'Netherlands', 'partner_organisation', 'https://ifsf.org/wp-content/uploads/2026/02/EV-Roaming-300x82.jpg' ),
			array( 'ENI', 'Italy', 'associate_member', 'https://ifsf.org/wp-content/uploads/2020/01/ENI-244x300.png' ),
			array( 'Preem', 'Sweden', 'associate_member', 'https://ifsf.org/wp-content/uploads/2025/06/Preem_logo_RGB-300x300-1.png' ),
			array( 'Uno-X', 'Norway', 'associate_member', 'https://ifsf.org/wp-content/uploads/2025/07/Uno-X_RGB-300x161.png' ),
			array( 'MOL Group', 'Hungary', 'associate_member', 'https://ifsf.org/wp-content/uploads/2022/10/2560px-MOL_Group.svg.png' ),
			array( 'Tesco', 'United Kingdom', 'associate_member', 'https://ifsf.org/wp-content/uploads/2025/06/Tesco-Logo-300x169.png' ),
			array( 'Tradex', 'Saudi Arabia', 'associate_member', 'https://ifsf.org/wp-content/uploads/2026/05/Logo-Ombrelle-Tradex-002-1-300x232.jpg' ),
		);
	}

	/** Keyword -> service-slug rules, checked against the company name (case-insensitive), design-matched. */
	private static function keyword_services() {
		return array(
			array( '/wash/i', 'car_wash' ),
			array( '/loyalty/i', 'loyalty' ),
			array( '/pay|card|mastercard|visa|amex|swedbank/i', 'payments' ),
			array( '/fuel|tank|petrol|diesel|dispens|gilbarco|tatsuno/i', 'dispenser' ),
			array( '/ev\b|charg|electric|move ?you/i', 'ev_charging' ),
			array( '/control|elektronik|automation|hectronic/i', 'forecourt_controllers' ),
			array( '/pos|software|system|tech|solution|data|cloud|network|nixdorf|comarch|ncr|pdi|sanki|censtar/i', 'pos' ),
		);
	}

	/**
	 * Deterministic illustrative profile generator, ported 1:1 from the design
	 * mockup's generateProfile()/hashStr(), so re-running the seed always
	 * produces the same placeholder services/level/standards/certifications.
	 */
	private static function generate_profile( $name ) {
		$h = IFSF_Data::hash_str( $name );

		$services = array();
		foreach ( self::keyword_services() as $rule ) {
			list( $pattern, $slug ) = $rule;
			if ( preg_match( $pattern, $name ) && ! in_array( $slug, $services, true ) ) {
				$services[] = $slug;
			}
		}
		if ( empty( $services ) ) {
			$pool = array( 'pos', 'payments', 'loyalty', 'dispenser', 'car_wash', 'ev_charging', 'forecourt_controllers' );
			$services[] = $pool[ $h % count( $pool ) ];
			if ( 0 === $h % 3 ) {
				$services[] = $pool[ ( $h >> 3 ) % count( $pool ) ];
			}
			$services = array_values( array_unique( $services ) );
		}

		$level_roll = $h % 10;
		$level      = $level_roll < 2 ? 'gold' : ( $level_roll < 5 ? 'silver' : 'bronze' );

		$legacy_keys = array_keys( IFSF_Config::legacy_standards() );
		$api_keys    = array_keys( IFSF_Config::api_standards() );

		$legacy = array();
		for ( $i = 0; $i < 4; $i++ ) {
			if ( ( $h >> ( $i + 4 ) ) & 1 ) {
				$legacy[] = $legacy_keys[ $i ];
			}
		}
		$api = array();
		for ( $i = 0; $i < 4; $i++ ) {
			if ( ( $h >> ( $i + 10 ) ) & 1 ) {
				$api[] = $api_keys[ $i ];
			}
		}
		$legacy_certified = array();
		foreach ( $legacy as $li ) {
			$idx = array_search( $li, $legacy_keys, true );
			if ( ( $h >> ( $idx + 16 ) ) & 1 ) {
				$legacy_certified[] = $li;
			}
		}
		$api_certified = array();
		foreach ( $api as $ai ) {
			$idx = array_search( $ai, $api_keys, true );
			if ( ( $h >> ( $idx + 20 ) ) & 1 ) {
				$api_certified[] = $ai;
			}
		}

		return array(
			'level'           => $level,
			'services'        => $services,
			'legacy'          => $legacy,
			'api'             => $api,
			'legacyCertified' => $legacy_certified,
			'apiCertified'    => $api_certified,
		);
	}

	private static function insert_member( $name, $country, $member_type, $args = array() ) {
		$post_id = wp_insert_post( array(
			'post_type'   => IFSF_Post_Type::POST_TYPE,
			'post_title'  => $name,
			'post_status' => 'publish',
			'post_content'=> isset( $args['blurb'] ) ? $args['blurb'] : '',
		), true );

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			return 0;
		}

		update_post_meta( $post_id, '_ifsf_member_type', $member_type );
		update_post_meta( $post_id, '_ifsf_membership_level', isset( $args['level'] ) ? $args['level'] : '' );
		update_post_meta( $post_id, '_ifsf_country', $country );
		update_post_meta( $post_id, '_ifsf_website', isset( $args['website'] ) ? $args['website'] : '' );
		update_post_meta( $post_id, '_ifsf_logo_url', isset( $args['logo_url'] ) ? $args['logo_url'] : '' );
		update_post_meta( $post_id, '_ifsf_services', isset( $args['services'] ) ? $args['services'] : array() );
		update_post_meta( $post_id, '_ifsf_legacy_supported', isset( $args['legacy'] ) ? $args['legacy'] : array() );
		update_post_meta( $post_id, '_ifsf_legacy_certified', isset( $args['legacy_certified'] ) ? $args['legacy_certified'] : array() );
		update_post_meta( $post_id, '_ifsf_api_supported', isset( $args['api'] ) ? $args['api'] : array() );
		update_post_meta( $post_id, '_ifsf_api_certified', isset( $args['api_certified'] ) ? $args['api_certified'] : array() );

		return $post_id;
	}

	/** Create all bundled sample members. Returns the number of posts created. */
	public static function seed() {
		$created = 0;

		foreach ( self::ta_members() as $row ) {
			list( $name, $country, $domain ) = $row;
			$profile = self::generate_profile( $name );
			$services_labels = array_intersect_key( IFSF_Config::services(), array_flip( $profile['services'] ) );
			$blurb = 'IFSF Technical Associate providing ' . strtolower( implode( ', ', $services_labels ) ) . ' capability to forecourt retail operators in ' . $country . '.';

			$post_id = self::insert_member( $name, $country, 'technical_associate', array(
				'level'            => $profile['level'],
				'website'          => $domain ? $domain : '',
				'services'         => $profile['services'],
				'legacy'           => $profile['legacy'],
				'legacy_certified' => $profile['legacyCertified'],
				'api'              => $profile['api'],
				'api_certified'    => $profile['apiCertified'],
				'blurb'            => $blurb,
			) );
			if ( $post_id ) {
				$created++;
			}
		}

		$type_labels = IFSF_Config::member_types();
		foreach ( self::other_members() as $row ) {
			list( $name, $country, $member_type, $logo_url ) = $row;
			$blurb = ( isset( $type_labels[ $member_type ] ) ? $type_labels[ $member_type ] : 'Member' ) . ' of IFSF, based in ' . $country . '.';

			$post_id = self::insert_member( $name, $country, $member_type, array(
				'logo_url' => $logo_url,
				'blurb'    => $blurb,
			) );
			if ( $post_id ) {
				$created++;
			}
		}

		return $created;
	}
}
