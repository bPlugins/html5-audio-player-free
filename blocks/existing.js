/**
 * Editor script of the "HTML5 Audio Player - Insert" block (h5ap/existing) that older versions of the plugin added.
 * Posts that already contain the block keep working: it shows the chosen player on the page, and in the editor it
 * lets you pick the player. The block is rendered by PHP (blocks/init.php), so nothing is saved in the post content.
 */
( function ( wp ) {
	var el = wp.element.createElement;
	var __ = wp.i18n.__;

	wp.blocks.registerBlockType( 'h5ap/existing', {
		apiVersion: 3,
		title: __( 'HTML5 Audio Player - Insert', 'html5-audio-player' ),
		description: __( 'Shows a player you created under Audio Players.', 'html5-audio-player' ),
		category: 'media',
		icon: 'format-audio',
		attributes: {
			selectedPlayer: { type: 'string', default: 'empty' },
			contentAlign: { type: 'string', default: 'left' },
		},
		edit: function ( props ) {
			var players = wp.data.useSelect( function ( select ) {
				return select( 'core' ).getEntityRecords( 'postType', 'audioplayer', { per_page: -1, status: 'publish' } );
			}, [] );
			var options = [ { label: __( 'Select a player', 'html5-audio-player' ), value: 'empty' } ].concat(
				( players || [] ).map( function ( post ) {
					var title = post.title && post.title.rendered ? post.title.rendered : '';
					return { label: ( title || __( '(no title)', 'html5-audio-player' ) ) + ' (#' + post.id + ')', value: String( post.id ) };
				} )
			);
			var blockProps = wp.blockEditor.useBlockProps();

			return el(
				'div',
				blockProps,
				el( wp.components.SelectControl, {
					label: __( 'Audio player', 'html5-audio-player' ),
					value: props.attributes.selectedPlayer,
					options: options,
					onChange: function ( value ) {
						props.setAttributes( { selectedPlayer: value } );
					},
				} ),
				props.attributes.selectedPlayer !== 'empty'
					? el( wp.serverSideRender, { block: 'h5ap/existing', attributes: props.attributes } )
					: null
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp );
