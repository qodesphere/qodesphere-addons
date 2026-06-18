( function ( wp ) {
	var el = wp.element.createElement;
	var registerBlockType = wp.blocks.registerBlockType;
	var useBlockProps = wp.blockEditor.useBlockProps;

	registerBlockType( 'qs-addons/post-share', {
		title: 'Post Share',
		category: 'widgets',
		icon: 'share',
		description: 'Displays social sharing buttons for the current post.',
		attributes: {
			heading: {
				type: 'string',
				default: 'Share this post',
			},
		},
		supports: {
			html: false,
			align: false,
			customClassName: true,
		},
		edit: function ( props ) {
			var blockProps = useBlockProps( {
				className: 'qs-post-share mt-10 border-t border-border-light pt-8',
			} );
			var heading = props.attributes.heading || 'Share this post';

			return el(
				'div',
				blockProps,
				el( 'p', { className: 'text-sm text-text-muted' }, heading ),
				el(
					'div',
					{ className: 'mt-3 flex flex-wrap gap-2' },
					el( 'button', { type: 'button', className: 'qs-btn qs-btn-outline px-4' }, 'Facebook' ),
					el( 'button', { type: 'button', className: 'qs-btn qs-btn-outline px-4' }, 'X/Twitter' ),
					el( 'button', { type: 'button', className: 'qs-btn qs-btn-outline px-4' }, 'LinkedIn' ),
					el( 'button', { type: 'button', className: 'qs-btn qs-btn-outline px-4' }, 'Email' )
				)
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp );
