( function ( wp ) {
	var el = wp.element.createElement;
	var registerBlockType = wp.blocks.registerBlockType;
	var useBlockProps = wp.blockEditor.useBlockProps;

	registerBlockType( 'qs-addons/post-feedback', {
		title: 'Post Feedback',
		category: 'widgets',
		icon: 'feedback',
		description: 'Collects useful/not useful feedback for posts.',
		attributes: {
			heading: {
				type: 'string',
				default: 'Was this useful?',
			},
			detailsLabel: {
				type: 'string',
				default: 'What could be improved?',
			},
		},
		supports: {
			html: false,
			align: false,
			customClassName: true,
		},
		edit: function ( props ) {
			var blockProps = useBlockProps( {
				className: 'qs-post-feedback mt-10 border-t border-border-light pt-8',
			} );
			var heading = props.attributes.heading || 'Was this useful?';

			return el(
				'div',
				blockProps,
				el( 'p', { className: 'text-sm text-text-muted' }, heading ),
				el(
					'div',
					{ className: 'mt-3 flex flex-wrap gap-2' },
					el(
						'button',
						{ type: 'button', className: 'qs-btn qs-btn-outline' },
						'Yes'
					),
					el(
						'button',
						{ type: 'button', className: 'qs-btn qs-btn-outline' },
						'Needs More Detail'
					)
				)
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp );
