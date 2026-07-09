/**
 * IFSF Members Directory — front-end renderer.
 * Fully client-side: filters, sorts and renders the localized member data
 * (see IFSF_Shortcode::render_directory / wp_localize_script).
 */
( function () {
	'use strict';

	function escapeHtml( str ) {
		return String( str == null ? '' : str ).replace( /[&<>"']/g, function ( c ) {
			return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ c ];
		} );
	}

	function objEntries( obj ) {
		return Object.keys( obj || {} ).map( function ( k ) {
			return [ k, obj[ k ] ];
		} );
	}

	function Instance( root, data ) {
		this.root = root;
		this.members = ( data && data.members ) || [];
		this.config = ( data && data.config ) || { memberTypes: {}, services: {}, legacy: {}, api: {}, levels: {}, countries: [] };
		this.state = {
			search: '',
			memberType: 'all',
			levels: [],
			countries: [],
			services: [],
			legacy: [],
			api: [],
			certStatus: 'any',
			sortKey: 'company',
			selectedId: null,
			mobileFiltersOpen: false,
		};
		this.bind();
		this.render();
	}

	Instance.prototype.setState = function ( patch ) {
		Object.assign( this.state, patch );
		this.render();
	};

	Instance.prototype.toggleIn = function ( key, value ) {
		var arr = this.state[ key ].slice();
		var i = arr.indexOf( value );
		if ( i === -1 ) {
			arr.push( value );
		} else {
			arr.splice( i, 1 );
		}
		this.setState( ( function ( k, v ) {
			var patch = {};
			patch[ k ] = v;
			return patch;
		} )( key, arr ) );
	};

	Instance.prototype.clearAllFilters = function () {
		this.setState( { levels: [], countries: [], services: [], legacy: [], api: [], certStatus: 'any' } );
	};

	// ---- derived data -------------------------------------------------

	Instance.prototype.getFiltered = function () {
		var s = this.state;
		var q = s.search.trim().toLowerCase();
		return this.members.filter( function ( m ) {
			if ( s.memberType !== 'all' && m.memberType !== s.memberType ) return false;
			if ( q && m.company.toLowerCase().indexOf( q ) === -1 ) return false;
			if ( s.levels.length && s.levels.indexOf( m.level ) === -1 ) return false;
			if ( s.countries.length && s.countries.indexOf( m.country ) === -1 ) return false;
			if ( s.services.length && ! s.services.some( function ( sv ) { return m.services.indexOf( sv ) !== -1; } ) ) return false;
			if ( s.legacy.length && ! s.legacy.some( function ( l ) { return m.legacySupported.indexOf( l ) !== -1; } ) ) return false;
			if ( s.api.length && ! s.api.some( function ( a ) { return m.apiSupported.indexOf( a ) !== -1; } ) ) return false;
			if ( s.certStatus === 'certified' && ! m.isCertified ) return false;
			if ( s.certStatus === 'none' && m.isCertified ) return false;
			return true;
		} );
	};

	Instance.prototype.getSorted = function () {
		var s = this.state;
		var order = { gold: 0, silver: 1, bronze: 2 };
		var list = this.getFiltered().slice();
		list.sort( function ( a, b ) {
			if ( s.sortKey === 'level' ) {
				var av = order.hasOwnProperty( a.level ) ? order[ a.level ] : 9;
				var bv = order.hasOwnProperty( b.level ) ? order[ b.level ] : 9;
				if ( av !== bv ) return av - bv;
				return a.company.localeCompare( b.company );
			}
			if ( s.sortKey === 'country' ) {
				var c = ( a.country || '' ).localeCompare( b.country || '' );
				return c !== 0 ? c : a.company.localeCompare( b.company );
			}
			return a.company.localeCompare( b.company );
		} );
		return list;
	};

	Instance.prototype.activeChips = function () {
		var self = this, s = this.state, chips = [];
		s.levels.forEach( function ( v ) { chips.push( { label: self.config.levels[ v ] || v, group: 'levels', value: v } ); } );
		s.countries.forEach( function ( v ) { chips.push( { label: v, group: 'countries', value: v } ); } );
		s.services.forEach( function ( v ) { chips.push( { label: self.config.services[ v ] || v, group: 'services', value: v } ); } );
		s.legacy.forEach( function ( v ) { chips.push( { label: 'XML: ' + ( self.config.legacy[ v ] || v ), group: 'legacy', value: v } ); } );
		s.api.forEach( function ( v ) { chips.push( { label: 'API: ' + ( self.config.api[ v ] || v ), group: 'api', value: v } ); } );
		if ( s.certStatus !== 'any' ) {
			chips.push( { label: s.certStatus === 'certified' ? 'Certified only' : 'Not yet certified', group: 'cert', value: s.certStatus } );
		}
		return chips;
	};

	Instance.prototype.activeFilterCount = function () {
		var s = this.state;
		return s.levels.length + s.countries.length + s.services.length + s.legacy.length + s.api.length + ( s.certStatus !== 'any' ? 1 : 0 );
	};

	// ---- templates ------------------------------------------------------

	Instance.prototype.avatarMarkup = function ( m, size ) {
		var fontSize = Math.round( size * 0.36 );
		if ( m.showLogo ) {
			return '<div class="ifsf-avatar" style="width:' + size + 'px;height:' + size + 'px;background:' + escapeHtml( m.avatarBg ) + ';">' +
				'<img src="' + escapeHtml( m.logoUrl ) + '" alt="" class="ifsf-avatar-img" onerror="window.ifsfLogoError && window.ifsfLogoError(this)">' +
				'<span class="ifsf-avatar-initials" style="display:none;font-size:' + fontSize + 'px;">' + escapeHtml( m.initials ) + '</span>' +
				'</div>';
		}
		return '<div class="ifsf-avatar" style="width:' + size + 'px;height:' + size + 'px;background:' + escapeHtml( m.avatarBg ) + ';">' +
			'<span class="ifsf-avatar-initials" style="font-size:' + fontSize + 'px;">' + escapeHtml( m.initials ) + '</span></div>';
	};

	Instance.prototype.checkboxRow = function ( group, value, label, checked, shape ) {
		shape = shape || 'square';
		return '<label class="ifsf-check-row" data-action="toggle" data-group="' + group + '" data-value="' + escapeHtml( value ) + '">' +
			'<span class="ifsf-check-box ifsf-check-' + shape + ( checked ? ' is-checked' : '' ) + '">' +
			( checked ? ( shape === 'round' ? '<span class="ifsf-dot"></span>' : '✓' ) : '' ) +
			'</span><span class="ifsf-check-label">' + escapeHtml( label ) + '</span></label>';
	};

	Instance.prototype.filterGroupsHtml = function () {
		var self = this, s = this.state;
		var html = '';

		html += '<div class="ifsf-filter-group"><div class="ifsf-filter-title">Membership level</div><div class="ifsf-check-list">';
		objEntries( this.config.levels ).forEach( function ( pair ) {
			html += self.checkboxRow( 'levels', pair[ 0 ], pair[ 1 ], s.levels.indexOf( pair[ 0 ] ) !== -1 );
		} );
		html += '</div></div>';

		html += '<div class="ifsf-filter-group"><div class="ifsf-filter-title">Services provided</div><div class="ifsf-check-list">';
		objEntries( this.config.services ).forEach( function ( pair ) {
			html += self.checkboxRow( 'services', pair[ 0 ], pair[ 1 ], s.services.indexOf( pair[ 0 ] ) !== -1 );
		} );
		html += '</div></div>';

		html += '<div class="ifsf-filter-group"><div class="ifsf-filter-title ifsf-title-legacy">Legacy / XML standards</div>' +
			'<div class="ifsf-filter-sub">Older XML-based message standards</div><div class="ifsf-check-list">';
		objEntries( this.config.legacy ).forEach( function ( pair ) {
			html += self.checkboxRow( 'legacy', pair[ 0 ], pair[ 1 ], s.legacy.indexOf( pair[ 0 ] ) !== -1 );
		} );
		html += '</div></div>';

		html += '<div class="ifsf-filter-group"><div class="ifsf-filter-title ifsf-title-api">API standards</div>' +
			'<div class="ifsf-filter-sub">Newer REST / JSON API standards</div><div class="ifsf-check-list">';
		objEntries( this.config.api ).forEach( function ( pair ) {
			html += self.checkboxRow( 'api', pair[ 0 ], pair[ 1 ], s.api.indexOf( pair[ 0 ] ) !== -1 );
		} );
		html += '</div></div>';

		html += '<div class="ifsf-filter-group"><div class="ifsf-filter-title">Certification status</div><div class="ifsf-check-list">';
		[ [ 'any', 'Any status' ], [ 'certified', 'Certified only' ], [ 'none', 'Not yet certified' ] ].forEach( function ( pair ) {
			html += '<label class="ifsf-check-row" data-action="set-cert" data-value="' + pair[ 0 ] + '">' +
				'<span class="ifsf-check-box ifsf-check-round' + ( s.certStatus === pair[ 0 ] ? ' is-checked' : '' ) + '">' +
				( s.certStatus === pair[ 0 ] ? '<span class="ifsf-dot"></span>' : '' ) + '</span>' +
				'<span class="ifsf-check-label">' + pair[ 1 ] + '</span></label>';
		} );
		html += '</div></div>';

		html += '<div class="ifsf-filter-group"><div class="ifsf-filter-title">Country</div><div class="ifsf-check-list ifsf-country-list">';
		this.config.countries.forEach( function ( c ) {
			html += self.checkboxRow( 'countries', c, c, s.countries.indexOf( c ) !== -1 );
		} );
		html += '</div></div>';

		return html;
	};

	Instance.prototype.tagsMarkup = function ( m ) {
		var html = '';
		m.serviceTags.forEach( function ( t ) {
			html += '<span class="ifsf-tag">' + escapeHtml( t ) + '</span>';
		} );
		return html;
	};

	Instance.prototype.standardBadges = function ( m ) {
		var html = '';
		if ( m.hasLegacy ) html += '<span class="ifsf-std-badge ifsf-std-xml">XML ×' + m.legacyCount + '</span>';
		if ( m.hasApi ) html += '<span class="ifsf-std-badge ifsf-std-api">API ×' + m.apiCount + '</span>';
		return html;
	};

	Instance.prototype.tableHtml = function ( list ) {
		var self = this;
		var rows = list.map( function ( m ) {
			return '<div class="ifsf-row" data-action="open-detail" data-id="' + m.id + '">' +
				'<div class="ifsf-col ifsf-col-company">' + self.avatarMarkup( m, 34 ) +
				'<div class="ifsf-company-text"><div class="ifsf-company-name">' + escapeHtml( m.company ) + '</div>' +
				'<div class="ifsf-hq">' + escapeHtml( m.hqLabel ) + '</div></div></div>' +
				'<div class="ifsf-col"><span class="ifsf-badge" style="color:' + m.levelTextColor + ';background:' + m.levelBg + ';">' + escapeHtml( m.badgeLabel ) + '</span></div>' +
				'<div class="ifsf-col ifsf-country-cell">' + escapeHtml( m.country ) + '</div>' +
				'<div class="ifsf-col ifsf-tags-cell">' + self.tagsMarkup( m ) + '</div>' +
				'<div class="ifsf-col ifsf-tags-cell">' + self.standardBadges( m ) + '</div>' +
				'<div class="ifsf-col"><span class="ifsf-cert" style="color:' + m.certColor + ';"><span class="ifsf-dot-sm" style="background:' + m.certColor + ';"></span>' + escapeHtml( m.certLabel ) + '</span></div>' +
				'</div>';
		} ).join( '' );

		return '<div class="ifsf-table-wrap">' +
			'<div class="ifsf-table-head">' +
			'<div class="ifsf-col">Company</div><div class="ifsf-col">Membership</div><div class="ifsf-col">Country</div>' +
			'<div class="ifsf-col">Services</div><div class="ifsf-col">Standards supported</div><div class="ifsf-col">Certification</div>' +
			'</div>' + rows + '</div>';
	};

	Instance.prototype.cardsHtml = function ( list ) {
		var self = this;
		return '<div class="ifsf-card-list">' + list.map( function ( m ) {
			return '<div class="ifsf-card" data-action="open-detail" data-id="' + m.id + '">' +
				'<div class="ifsf-card-head">' + self.avatarMarkup( m, 38 ) +
				'<div class="ifsf-card-title"><div class="ifsf-company-name">' + escapeHtml( m.company ) + '</div>' +
				'<div class="ifsf-hq">' + escapeHtml( m.country ) + '</div></div>' +
				'<span class="ifsf-badge" style="color:' + m.levelTextColor + ';background:' + m.levelBg + ';">' + escapeHtml( m.badgeLabel ) + '</span></div>' +
				'<div class="ifsf-card-tags">' + self.tagsMarkup( m ) + '</div>' +
				'<div class="ifsf-card-foot"><div class="ifsf-card-std">' + self.standardBadges( m ) + '</div>' +
				'<span class="ifsf-cert" style="color:' + m.certColor + ';"><span class="ifsf-dot-sm" style="background:' + m.certColor + ';"></span>' + escapeHtml( m.certLabel ) + '</span></div>' +
				'</div>';
		} ).join( '' ) + '</div>';
	};

	Instance.prototype.detailDrawerHtml = function () {
		if ( ! this.state.selectedId ) return '';
		var m = this.members.filter( function ( x ) { return x.id === this.state.selectedId; }, this )[ 0 ];
		if ( ! m ) return '';

		var legacyBlock;
		if ( m.hasLegacy ) {
			legacyBlock = '<div class="ifsf-std-rows">' + m.legacyRows.map( function ( r ) {
				return '<div class="ifsf-std-row ifsf-std-row-legacy"><span class="ifsf-std-name">' + escapeHtml( r.name ) + '</span>' +
					( r.certified ? '<span class="ifsf-std-status is-certified">✓ Certified</span>' : '<span class="ifsf-std-status">Supported</span>' ) +
					'</div>';
			} ).join( '' ) + '</div>';
		} else {
			legacyBlock = '<div class="ifsf-std-empty">No legacy / XML standards declared.</div>';
		}

		var apiBlock;
		if ( m.hasApi ) {
			apiBlock = '<div class="ifsf-std-rows">' + m.apiRows.map( function ( r ) {
				return '<div class="ifsf-std-row ifsf-std-row-api"><span class="ifsf-std-name">' + escapeHtml( r.name ) + '</span>' +
					( r.certified ? '<span class="ifsf-std-status is-certified">✓ Certified</span>' : '<span class="ifsf-std-status">Supported</span>' ) +
					'</div>';
			} ).join( '' ) + '</div>';
		} else {
			apiBlock = '<div class="ifsf-std-empty">No API standards declared.</div>';
		}

		return '<div class="ifsf-overlay-root ifsf-overlay-detail">' +
			'<div class="ifsf-overlay-bg" data-action="close-detail"></div>' +
			'<div class="ifsf-drawer ifsf-detail-drawer">' +
			'<div class="ifsf-detail-head">' +
			'<span class="ifsf-close ifsf-close-abs" data-action="close-detail">✕</span>' +
			'<div class="ifsf-detail-top">' + this.avatarMarkup( Object.assign( {}, m, { avatarBg: 'rgba(255,255,255,0.15)' } ), 52 ) +
			'<div><div class="ifsf-detail-name">' + escapeHtml( m.company ) + '</div>' +
			'<div class="ifsf-detail-sub">' + escapeHtml( m.country ) + ' · ' + escapeHtml( m.hqLabel ) + '</div></div></div>' +
			'<div class="ifsf-detail-badges">' +
			'<span class="ifsf-badge ifsf-badge-onwhite" style="color:' + m.levelTextColor + ';">' + escapeHtml( m.badgeLabel ) + '</span>' +
			'<span class="ifsf-badge ifsf-badge-onred"><span class="ifsf-dot-sm" style="background:' + m.certColor + ';"></span>' + escapeHtml( m.certLabel ) + '</span>' +
			'</div></div>' +
			'<div class="ifsf-detail-body">' +
			'<div class="ifsf-detail-blurb">' + escapeHtml( m.blurb ) + '</div>' +
			'<div class="ifsf-filter-title">Services provided</div>' +
			'<div class="ifsf-detail-tags">' + m.serviceTags.map( function ( t ) { return '<span class="ifsf-tag ifsf-tag-lg">' + escapeHtml( t ) + '</span>'; } ).join( '' ) + '</div>' +
			'<div class="ifsf-filter-title ifsf-title-legacy">Legacy / XML standards supported</div>' + legacyBlock +
			'<div class="ifsf-filter-title ifsf-title-api">API standards supported</div>' + apiBlock +
			'</div></div></div>';
	};

	Instance.prototype.mobileSheetHtml = function () {
		if ( ! this.state.mobileFiltersOpen ) return '';
		return '<div class="ifsf-overlay-root ifsf-overlay-sheet">' +
			'<div class="ifsf-overlay-bg" data-action="close-mobile-filters"></div>' +
			'<div class="ifsf-drawer ifsf-mobile-sheet">' +
			'<div class="ifsf-sheet-head"><div class="ifsf-sheet-title">Filters</div><span class="ifsf-close" data-action="close-mobile-filters">✕</span></div>' +
			'<div class="ifsf-sheet-body">' + this.filterGroupsHtml() + '</div>' +
			'<div class="ifsf-sheet-foot">' +
			'<div class="ifsf-btn ifsf-btn-ghost" data-action="clear-all">Clear all</div>' +
			'<div class="ifsf-btn ifsf-btn-primary" data-action="close-mobile-filters">Show ' + this.getSorted().length + ' results</div>' +
			'</div></div></div>';
	};

	Instance.prototype.render = function () {
		var self = this;
		var s = this.state;
		var sorted = this.getSorted();
		var chips = this.activeChips();
		var count = this.activeFilterCount();

		var tabs = [ [ 'all', 'All' ] ].concat( objEntries( this.config.memberTypes ) );
		var tabsHtml = tabs.map( function ( pair ) {
			var active = s.memberType === pair[ 0 ];
			return '<div class="ifsf-tab' + ( active ? ' is-active' : '' ) + '" data-action="set-member-type" data-value="' + pair[ 0 ] + '">' + escapeHtml( pair[ 1 ] ) + '</div>';
		} ).join( '' );

		var chipsHtml = '';
		if ( chips.length ) {
			chipsHtml = '<div class="ifsf-chips">' + chips.map( function ( c, i ) {
				return '<div class="ifsf-chip">' + escapeHtml( c.label ) +
					'<span class="ifsf-chip-remove" data-action="remove-chip" data-group="' + c.group + '" data-value="' + escapeHtml( c.value ) + '">✕</span></div>';
			} ).join( '' ) + '<div class="ifsf-clear-all" data-action="clear-all">Clear all</div></div>';
		}

		var resultsHtml;
		if ( sorted.length === 0 ) {
			resultsHtml = '<div class="ifsf-empty"><div class="ifsf-empty-icon">⌕</div>' +
				'<div class="ifsf-empty-title">No members match these filters</div>' +
				'<div class="ifsf-empty-sub">Try removing a filter or broadening your search.</div>' +
				'<div class="ifsf-btn ifsf-btn-primary ifsf-btn-inline" data-action="clear-all">Clear all filters</div></div>';
		} else {
			resultsHtml = this.tableHtml( sorted ) + this.cardsHtml( sorted );
		}

		var html = '';
		html += '<div class="ifsf-tabs">' + tabsHtml + '</div>';

		html += '<div class="ifsf-mobile-searchbar">' +
			'<div class="ifsf-search-wrap"><input type="text" id="ifsf-search-mobile" class="ifsf-search-input" placeholder="Search company name…" value="' + escapeHtml( s.search ) + '" data-action="search">' +
			'<span class="ifsf-search-icon">⌕</span></div>' +
			'<button type="button" class="ifsf-filters-btn" data-action="open-mobile-filters">Filters' +
			( count ? '<span class="ifsf-count-pill">' + count + '</span>' : '' ) + '</button></div>';

		html += '<div class="ifsf-body">';
		html += '<aside class="ifsf-sidebar">' + this.filterGroupsHtml() + '</aside>';
		html += '<main class="ifsf-main">';
		html += '<div class="ifsf-search-wrap ifsf-main-search"><input type="text" id="ifsf-search-desktop" class="ifsf-search-input" placeholder="Search by company name…" value="' + escapeHtml( s.search ) + '" data-action="search"><span class="ifsf-search-icon">⌕</span></div>';

		html += '<div class="ifsf-results-head">' +
			'<div class="ifsf-result-count"><strong>' + sorted.length + '</strong> member' + ( sorted.length === 1 ? '' : 's' ) + ' found</div>' +
			'<div class="ifsf-sort"><span>Sort by</span><select data-action="sort">' +
			'<option value="company"' + ( s.sortKey === 'company' ? ' selected' : '' ) + '>Company name</option>' +
			'<option value="level"' + ( s.sortKey === 'level' ? ' selected' : '' ) + '>Membership level</option>' +
			'<option value="country"' + ( s.sortKey === 'country' ? ' selected' : '' ) + '>Country</option>' +
			'</select></div></div>';

		html += chipsHtml;
		html += resultsHtml;

		html += '<div class="ifsf-footnote">Data sourced from the IFSF membership register. Companies self-report services, standards supported and certification status; certifications are validated against IFSF Legacy (XML) and API standard test suites.</div>';

		html += '</main></div>';

		html += this.mobileSheetHtml();
		html += this.detailDrawerHtml();

		var focusInfo = this.captureFocus();
		this.root.innerHTML = html;
		this.restoreFocus( focusInfo );
	};

	Instance.prototype.captureFocus = function () {
		var el = document.activeElement;
		if ( ! el || ! this.root.contains( el ) || ! el.id ) return null;
		return { id: el.id, start: el.selectionStart, end: el.selectionEnd };
	};

	Instance.prototype.restoreFocus = function ( info ) {
		if ( ! info ) return;
		var el = document.getElementById( info.id );
		if ( ! el ) return;
		el.focus();
		if ( typeof info.start === 'number' && el.setSelectionRange ) {
			try { el.setSelectionRange( info.start, info.end ); } catch ( e ) {}
		}
	};

	Instance.prototype.bind = function () {
		var self = this;

		this.root.addEventListener( 'click', function ( e ) {
			var el = e.target.closest( '[data-action]' );
			if ( ! el ) return;
			var action = el.getAttribute( 'data-action' );
			var group = el.getAttribute( 'data-group' );
			var value = el.getAttribute( 'data-value' );

			if ( action === 'set-member-type' ) {
				self.setState( { memberType: value } );
			} else if ( action === 'toggle' ) {
				self.toggleIn( group, value );
			} else if ( action === 'remove-chip' ) {
				if ( group === 'cert' ) {
					self.setState( { certStatus: 'any' } );
				} else {
					self.toggleIn( group, value );
				}
			} else if ( action === 'set-cert' ) {
				self.setState( { certStatus: value } );
			} else if ( action === 'clear-all' ) {
				self.clearAllFilters();
			} else if ( action === 'open-detail' ) {
				self.setState( { selectedId: parseInt( el.getAttribute( 'data-id' ), 10 ) } );
			} else if ( action === 'close-detail' ) {
				self.setState( { selectedId: null } );
			} else if ( action === 'open-mobile-filters' ) {
				self.setState( { mobileFiltersOpen: true } );
			} else if ( action === 'close-mobile-filters' ) {
				self.setState( { mobileFiltersOpen: false } );
			}
		} );

		this.root.addEventListener( 'input', function ( e ) {
			if ( e.target.getAttribute( 'data-action' ) === 'search' ) {
				self.setState( { search: e.target.value } );
			}
		} );

		this.root.addEventListener( 'change', function ( e ) {
			if ( e.target.getAttribute( 'data-action' ) === 'sort' ) {
				self.setState( { sortKey: e.target.value } );
			}
		} );
	};

	window.ifsfLogoError = function ( img ) {
		img.style.display = 'none';
		var initials = img.nextElementSibling;
		if ( initials ) initials.style.display = 'flex';
	};

	window.ifsfDirectoryInit = function ( containerId, data ) {
		var root = document.getElementById( containerId );
		if ( ! root ) return;
		new Instance( root, data );
	};
} )();
