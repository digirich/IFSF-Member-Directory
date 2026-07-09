=== IFSF Member Directory ===
Contributors: ifsf
Tags: directory, members, custom post type
Requires at least: 5.8
Tested up to: 6.6
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later

A searchable, filterable "Our Members" directory: Full Members, Technical Associates, Partner
Organisations, Associate Members and Affiliated Organisations, with filtering by membership level,
services provided, standards supported (Legacy/XML and API, kept as two separate filter groups) and
certification status.

== What this plugin provides ==

* A "Member" custom post type (`ifsf_member`) — every field (member type, membership level,
  country, website, services, legacy/API standards supported + certified) is edited from a single
  meta box on the post edit screen. The Featured Image is used as the company logo; the post's
  main content editor is used as the "About" blurb shown in the detail drawer.
* A `[ifsf_members_directory]` shortcode.
* A Gutenberg block ("IFSF Members Directory").
* A WPBakery Page Builder element (registers automatically if WPBakery/Visual Composer is active).
* Sample data: on activation, ~130 real IFSF member companies (Technical Associates, Full Members,
  Partner Organisations, Associate Members) are imported automatically, so the directory is fully
  populated out of the box. For Technical Associates, membership level/services/standards/
  certification are not publicly listed on ifsf.org, so illustrative placeholder values are
  generated deterministically per company — edit any member to enter real values.
* Go to **Our Members → Sample Data** in wp-admin to re-import (or wipe and re-import) the bundled
  sample data at any time.

== Logo handling ==

Each member supports:
1. Featured Image (preferred — upload a real logo).
2. "Logo URL" fallback field (used only if no Featured Image is set; the bundled sample data uses
   this for the original logo/favicon URLs).
3. A deterministic initials avatar if neither is set (or if the logo fails to load).

== Usage ==

1. Activate the plugin.
2. Add the `[ifsf_members_directory]` shortcode (or the "IFSF Members Directory" block, or the
   WPBakery element) to any page — e.g. an "Our Members" page. The page's own title/breadcrumb are
   provided by your theme; the plugin only renders the tabs, filters, search and results.
3. Edit members under **Our Members** in the wp-admin menu.
