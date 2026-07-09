( function ( blocks, element, blockEditor, components, i18n ) {
	var el = element.createElement;
	var __ = i18n.__;
	var ServerSideRender = wp.serverSideRender || ( wp.components && wp.components.ServerSideRender );

	blocks.registerBlockType( 'ifsf/members-directory', {
		title: __( 'IFSF Members Directory', 'ifsf-member-directory' ),
		description: __( 'Searchable, filterable directory of IFSF members.', 'ifsf-member-directory' ),
		icon: 'groups',
		category: 'widgets',
		supports: { html: false },

		edit: function () {
			var props = blockEditor.useBlockProps ? blockEditor.useBlockProps() : {};
			if ( ServerSideRender ) {
				return el(
					'div',
					props,
					el( ServerSideRender, {
						block: 'ifsf/members-directory',
					} )
				);
			}
			return el(
				'div',
				props,
				el( 'p', {}, __( 'IFSF Members Directory (preview shown on the front end)', 'ifsf-member-directory' ) )
			);
		},

		save: function () {
			return null;
		},
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor || window.wp.editor, window.wp.components, window.wp.i18n );
