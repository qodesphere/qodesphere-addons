( function ( wp ) {
	var el = wp.element.createElement;
	var registerBlockType = wp.blocks.registerBlockType;
	var useBlockProps = wp.blockEditor.useBlockProps;

	registerBlockType( 'qs-addons/newsletter-signup', {
		title: 'QodeSphere Newsletter Signup',
		category: 'widgets',
		icon: 'email-alt',
		description: 'Adds a newsletter signup form integrated with Mailchimp.',
		attributes: {
			placeholder: {
				type: 'string',
				default: 'you@company.com',
			},
			buttonLabel: {
				type: 'string',
				default: 'Join',
			},
			successMessage: {
				type: 'string',
				default: 'Thanks for subscribing. Please check your inbox.',
			},
			errorMessage: {
				type: 'string',
				default: 'We could not complete your subscription right now.',
			},
		},
		supports: {
			html: false,
			align: false,
			customClassName: true,
		},
		edit: function ( props ) {
			var blockProps = useBlockProps( {
				className: 'qs-newsletter-signup',
			} );
			var placeholder = props.attributes.placeholder || 'you@company.com';
			var buttonLabel = props.attributes.buttonLabel || 'Join';

			return el(
				'div',
				blockProps,
				el(
					'form',
					{ className: 'flex gap-2' },
					el( 'input', { type: 'email', className: 'qs-input border-border-strong bg-background text-text-primary placeholder:text-text-muted focus:border-primary', placeholder: placeholder, disabled: true } ),
					el( 'button', { type: 'button', className: 'qs-btn qs-btn-primary px-4', disabled: true }, buttonLabel )
				)
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp );
