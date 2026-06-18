( function ( wp ) {
	var el = wp.element.createElement;
	var registerBlockType = wp.blocks.registerBlockType;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var PanelBody = wp.components.PanelBody;
	var TextControl = wp.components.TextControl;
	var TextareaControl = wp.components.TextareaControl;
	var __ = wp.i18n.__;

	registerBlockType( 'qs-addons/contact-form', {
		title: 'QodeSphere Contact Form',
		category: 'widgets',
		icon: 'email',
		description: 'Contact form with email delivery and Turnstile anti-spam.',
		attributes: {
			formTitle: { type: 'string', default: 'Send us a message' },
			formDescription: { type: 'string', default: 'Tell us what you are building and where you need support.' },
			nameLabel: { type: 'string', default: 'Name' },
			namePlaceholder: { type: 'string', default: 'Your full name' },
			emailLabel: { type: 'string', default: 'Email' },
			emailPlaceholder: { type: 'string', default: 'you@company.com' },
			companyLabel: { type: 'string', default: 'Company' },
			companyPlaceholder: { type: 'string', default: 'Company name' },
			messageLabel: { type: 'string', default: 'Project details' },
			messagePlaceholder: { type: 'string', default: 'Goals, timeline, and current challenges' },
			submitButtonText: { type: 'string', default: 'Send Message' },
			bookCallButtonText: { type: 'string', default: 'Book Discovery Call' },
			bookCallUrl: { type: 'string', default: '' },
			recipientEmail: { type: 'string', default: '' },
			successMessage: { type: 'string', default: 'Thanks! Your message has been sent.' },
			errorMessage: { type: 'string', default: 'We could not send your message right now.' },
		},
		supports: {
			html: false,
			align: false,
			customClassName: true,
		},
		edit: function ( props ) {
			var attrs = props.attributes;
			var setAttributes = props.setAttributes;
			var blockProps = useBlockProps( { className: 'qs-contact-form-block qs-card' } );

			return el(
				wp.element.Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Content', 'qs-addons' ), initialOpen: true },
						el( TextControl, { label: __( 'Title', 'qs-addons' ), value: attrs.formTitle || '', onChange: function ( v ) { setAttributes( { formTitle: v } ); } } ),
						el( TextareaControl, { label: __( 'Description', 'qs-addons' ), value: attrs.formDescription || '', onChange: function ( v ) { setAttributes( { formDescription: v } ); } } ),
						el( TextControl, { label: __( 'Recipient Email', 'qs-addons' ), value: attrs.recipientEmail || '', onChange: function ( v ) { setAttributes( { recipientEmail: v } ); }, help: __( 'Messages will be sent to this email address.', 'qs-addons' ) } ),
						el( TextControl, { label: __( 'Success Message', 'qs-addons' ), value: attrs.successMessage || '', onChange: function ( v ) { setAttributes( { successMessage: v } ); } } ),
						el( TextControl, { label: __( 'Error Message', 'qs-addons' ), value: attrs.errorMessage || '', onChange: function ( v ) { setAttributes( { errorMessage: v } ); } } )
					),
					el(
						PanelBody,
						{ title: __( 'Field Labels and Placeholders', 'qs-addons' ), initialOpen: false },
						el( TextControl, { label: __( 'Name Label', 'qs-addons' ), value: attrs.nameLabel || '', onChange: function ( v ) { setAttributes( { nameLabel: v } ); } } ),
						el( TextControl, { label: __( 'Name Placeholder', 'qs-addons' ), value: attrs.namePlaceholder || '', onChange: function ( v ) { setAttributes( { namePlaceholder: v } ); } } ),
						el( TextControl, { label: __( 'Email Label', 'qs-addons' ), value: attrs.emailLabel || '', onChange: function ( v ) { setAttributes( { emailLabel: v } ); } } ),
						el( TextControl, { label: __( 'Email Placeholder', 'qs-addons' ), value: attrs.emailPlaceholder || '', onChange: function ( v ) { setAttributes( { emailPlaceholder: v } ); } } ),
						el( TextControl, { label: __( 'Company Label', 'qs-addons' ), value: attrs.companyLabel || '', onChange: function ( v ) { setAttributes( { companyLabel: v } ); } } ),
						el( TextControl, { label: __( 'Company Placeholder', 'qs-addons' ), value: attrs.companyPlaceholder || '', onChange: function ( v ) { setAttributes( { companyPlaceholder: v } ); } } ),
						el( TextControl, { label: __( 'Message Label', 'qs-addons' ), value: attrs.messageLabel || '', onChange: function ( v ) { setAttributes( { messageLabel: v } ); } } ),
						el( TextControl, { label: __( 'Message Placeholder', 'qs-addons' ), value: attrs.messagePlaceholder || '', onChange: function ( v ) { setAttributes( { messagePlaceholder: v } ); } } )
					),
					el(
						PanelBody,
						{ title: __( 'Buttons', 'qs-addons' ), initialOpen: false },
						el( TextControl, { label: __( 'Submit Button Text', 'qs-addons' ), value: attrs.submitButtonText || '', onChange: function ( v ) { setAttributes( { submitButtonText: v } ); } } ),
						el( TextControl, { label: __( 'Book Discovery Call Text', 'qs-addons' ), value: attrs.bookCallButtonText || '', onChange: function ( v ) { setAttributes( { bookCallButtonText: v } ); } } ),
						el( TextControl, { label: __( 'Book Discovery Call URL', 'qs-addons' ), value: attrs.bookCallUrl || '', onChange: function ( v ) { setAttributes( { bookCallUrl: v } ); }, help: __( 'External calendar link for the secondary button.', 'qs-addons' ) } )
					)
				),
				el(
					'div',
					blockProps,
					el( 'h2', { className: 'qs-h2 text-3xl' }, attrs.formTitle || 'Send us a message' ),
					el( 'p', { className: 'qs-small mt-3' }, attrs.formDescription || 'Tell us what you are building and where you need support.' ),
					el(
						'form',
						{ className: 'mt-6 qs-stack', style: { '--qs-stack-space': '0.875rem' } },
						el(
							'div',
							{ className: 'grid gap-3 md:grid-cols-2' },
							el( 'div', null, el( 'label', { className: 'mb-2 block text-sm font-medium text-text-primary' }, attrs.nameLabel || 'Name' ), el( 'input', { type: 'text', className: 'qs-input', placeholder: attrs.namePlaceholder || 'Your full name', disabled: true } ) ),
							el( 'div', null, el( 'label', { className: 'mb-2 block text-sm font-medium text-text-primary' }, attrs.emailLabel || 'Email' ), el( 'input', { type: 'email', className: 'qs-input', placeholder: attrs.emailPlaceholder || 'you@company.com', disabled: true } ) )
						),
						el( 'div', null, el( 'label', { className: 'mb-2 block text-sm font-medium text-text-primary' }, attrs.companyLabel || 'Company' ), el( 'input', { type: 'text', className: 'qs-input', placeholder: attrs.companyPlaceholder || 'Company name', disabled: true } ) ),
						el( 'div', null, el( 'label', { className: 'mb-2 block text-sm font-medium text-text-primary' }, attrs.messageLabel || 'Project details' ), el( 'textarea', { className: 'qs-input', rows: 6, placeholder: attrs.messagePlaceholder || 'Goals, timeline, and current challenges', disabled: true } ) ),
						el(
							'div',
							{ className: 'flex flex-wrap gap-3 pt-2' },
							el( 'button', { type: 'button', className: 'qs-btn qs-btn-primary', disabled: true }, attrs.submitButtonText || 'Send Message' ),
							el( 'button', { type: 'button', className: 'qs-btn qs-btn-outline', disabled: true }, attrs.bookCallButtonText || 'Book Discovery Call' )
						),
						el( 'p', { className: 'text-xs text-text-muted' }, attrs.recipientEmail ? 'Recipient: ' + attrs.recipientEmail : 'Set Recipient Email in block settings.' )
					)
				)
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp );
