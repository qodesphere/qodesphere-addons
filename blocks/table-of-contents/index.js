( function ( wp ) {
	var el = wp.element.createElement;
	var registerBlockType = wp.blocks.registerBlockType;
	var useBlockProps = wp.blockEditor.useBlockProps;

	registerBlockType( 'qs-addons/table-of-contents', {
		title: 'Table of Contents',
		category: 'widgets',
		icon: 'list-view',
		description: 'Automatically generates links from post headings.',
		attributes: {
			heading: {
				type: 'string',
				default: 'On this page',
			},
			levels: {
				type: 'array',
				default: [ 2, 3 ],
			},
		},
		supports: {
			html: false,
			align: false,
			customClassName: true,
		},
		edit: function ( props ) {
			var blockProps = useBlockProps( {
				className: 'qs-card',
			} );
			var heading = props.attributes.heading || 'On this page';

			return el(
				'div',
				blockProps,
				el(
					'h2',
					{ className: 'text-lg font-semibold text-navy' },
					heading
				),
				el(
					'p',
					{ className: 'qs-small mt-2' },
					'Links are generated automatically from H2 and H3 headings in this post.'
				)
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp );
