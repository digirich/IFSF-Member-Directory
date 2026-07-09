<?php
/**
 * Central definition of the fixed vocabularies used across the plugin:
 * member types, membership levels, services, and standards.
 * Single source of truth for both the admin meta box and the front-end filters.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class IFSF_Config {

	/** @return array<string,string> slug => label, in tab display order. */
	public static function member_types() {
		return array(
			'full_member'            => 'Full Member',
			'technical_associate'    => 'Technical Associate',
			'partner_organisation'   => 'Partner Organisation',
			'associate_member'       => 'Associate Member',
			'affiliated_organisation'=> 'Affiliated Organisation',
		);
	}

	/** Abbreviated badge label shown in the results table/cards for non-TA member types. */
	public static function member_type_abbr() {
		return array(
			'full_member'             => 'Full Member',
			'partner_organisation'    => 'Partner Org',
			'associate_member'        => 'Associate',
			'affiliated_organisation' => 'Affiliated',
		);
	}

	/** Badge colours for non-TA member types (background / text). */
	public static function member_type_style() {
		return array(
			'full_member'             => array( 'bg' => '#F5D9DC', 'text' => '#8E1B2E' ),
			'partner_organisation'    => array( 'bg' => '#DCE8F5', 'text' => '#1E5F8C' ),
			'associate_member'        => array( 'bg' => '#DCEFE1', 'text' => '#1F7A47' ),
			'affiliated_organisation' => array( 'bg' => '#EAE3F2', 'text' => '#5B4A8A' ),
		);
	}

	/** @return array<string,string> slug => label. */
	public static function membership_levels() {
		return array(
			'gold'   => 'Gold',
			'silver' => 'Silver',
			'bronze' => 'Bronze',
		);
	}

	public static function membership_level_style() {
		return array(
			'gold'   => array( 'bg' => '#FBF0D2', 'text' => '#8A6A0F' ),
			'silver' => array( 'bg' => '#E7E7E9', 'text' => '#5B5A62' ),
			'bronze' => array( 'bg' => '#F0E0D2', 'text' => '#8A5A32' ),
		);
	}

	/** @return array<string,string> slug => label. */
	public static function services() {
		return array(
			'pos'                  => 'POS',
			'payments'             => 'Payments',
			'loyalty'              => 'Loyalty',
			'dispenser'            => 'Dispenser',
			'car_wash'             => 'Car Wash',
			'ev_charging'          => 'EV Charging',
			'forecourt_controllers'=> 'Forecourt Controllers',
		);
	}

	/** @return array<string,string> slug => label. Legacy / XML message standards. */
	public static function legacy_standards() {
		return array(
			'forecourt_controller_protocol' => 'Forecourt Controller Protocol (XML)',
			'standard_payment_message'       => 'Standard Payment Message (Legacy)',
			'loyalty_data_exchange'          => 'Loyalty Data Exchange (XML)',
			'site_configuration_exchange'    => 'Site Configuration Exchange (XML)',
		);
	}

	/** @return array<string,string> slug => label. Newer REST/JSON API standards. */
	public static function api_standards() {
		return array(
			'forecourt_api' => 'Forecourt API',
			'payment_api'   => 'Payment API (REST)',
			'loyalty_api'   => 'Loyalty API',
			'ev_charging_api' => 'EV Charging API',
		);
	}

	/** Palette used to derive a deterministic initials-avatar background colour per company. */
	public static function avatar_colors() {
		return array( '#8E1B2E', '#1E5F8C', '#1F7A47', '#8A6A2A', '#5B4A8A', '#B0472F' );
	}
}
