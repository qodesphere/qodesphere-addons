import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl, TextareaControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

export default function Edit( props ) {
	const attrs = props.attributes;
	const { setAttributes } = props;
	const blockProps = useBlockProps( { className: 'qs-contact-form-block qs-card' } );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Content', 'qs-addons' ) } initialOpen={ true }>
					<TextControl
						label={ __( 'Title', 'qs-addons' ) }
						value={ attrs.formTitle || '' }
						onChange={ ( value ) => setAttributes( { formTitle: value } ) }
					/>
					<TextareaControl
						label={ __( 'Description', 'qs-addons' ) }
						value={ attrs.formDescription || '' }
						onChange={ ( value ) =>
							setAttributes( { formDescription: value } )
						}
					/>
					<TextControl
						label={ __( 'Recipient Email', 'qs-addons' ) }
						value={ attrs.recipientEmail || '' }
						onChange={ ( value ) =>
							setAttributes( { recipientEmail: value } )
						}
						help={ __(
							'Messages will be sent to this email address.',
							'qs-addons'
						) }
					/>
					<TextControl
						label={ __( 'Success Message', 'qs-addons' ) }
						value={ attrs.successMessage || '' }
						onChange={ ( value ) =>
							setAttributes( { successMessage: value } )
						}
					/>
					<TextControl
						label={ __( 'Error Message', 'qs-addons' ) }
						value={ attrs.errorMessage || '' }
						onChange={ ( value ) =>
							setAttributes( { errorMessage: value } )
						}
					/>
				</PanelBody>
				<PanelBody
					title={ __( 'Field Labels and Placeholders', 'qs-addons' ) }
					initialOpen={ false }
				>
					<TextControl
						label={ __( 'Name Label', 'qs-addons' ) }
						value={ attrs.nameLabel || '' }
						onChange={ ( value ) => setAttributes( { nameLabel: value } ) }
					/>
					<TextControl
						label={ __( 'Name Placeholder', 'qs-addons' ) }
						value={ attrs.namePlaceholder || '' }
						onChange={ ( value ) =>
							setAttributes( { namePlaceholder: value } )
						}
					/>
					<TextControl
						label={ __( 'Email Label', 'qs-addons' ) }
						value={ attrs.emailLabel || '' }
						onChange={ ( value ) => setAttributes( { emailLabel: value } ) }
					/>
					<TextControl
						label={ __( 'Email Placeholder', 'qs-addons' ) }
						value={ attrs.emailPlaceholder || '' }
						onChange={ ( value ) =>
							setAttributes( { emailPlaceholder: value } )
						}
					/>
					<TextControl
						label={ __( 'Company Label', 'qs-addons' ) }
						value={ attrs.companyLabel || '' }
						onChange={ ( value ) =>
							setAttributes( { companyLabel: value } )
						}
					/>
					<TextControl
						label={ __( 'Company Placeholder', 'qs-addons' ) }
						value={ attrs.companyPlaceholder || '' }
						onChange={ ( value ) =>
							setAttributes( { companyPlaceholder: value } )
						}
					/>
					<TextControl
						label={ __( 'Message Label', 'qs-addons' ) }
						value={ attrs.messageLabel || '' }
						onChange={ ( value ) =>
							setAttributes( { messageLabel: value } )
						}
					/>
					<TextControl
						label={ __( 'Message Placeholder', 'qs-addons' ) }
						value={ attrs.messagePlaceholder || '' }
						onChange={ ( value ) =>
							setAttributes( { messagePlaceholder: value } )
						}
					/>
				</PanelBody>
				<PanelBody title={ __( 'Buttons', 'qs-addons' ) } initialOpen={ false }>
					<TextControl
						label={ __( 'Submit Button Text', 'qs-addons' ) }
						value={ attrs.submitButtonText || '' }
						onChange={ ( value ) =>
							setAttributes( { submitButtonText: value } )
						}
					/>
					<TextControl
						label={ __( 'Book Discovery Call Text', 'qs-addons' ) }
						value={ attrs.bookCallButtonText || '' }
						onChange={ ( value ) =>
							setAttributes( { bookCallButtonText: value } )
						}
					/>
					<TextControl
						label={ __( 'Book Discovery Call URL', 'qs-addons' ) }
						value={ attrs.bookCallUrl || '' }
						onChange={ ( value ) => setAttributes( { bookCallUrl: value } ) }
						help={ __(
							'External calendar link for the secondary button.',
							'qs-addons'
						) }
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<h2 className="qs-h2 text-3xl">{ attrs.formTitle || 'Send us a message' }</h2>
				<p className="qs-small mt-3">
					{ attrs.formDescription ||
						'Tell us what you are building and where you need support.' }
				</p>
				<form
					className="mt-6 qs-stack"
					style={ { '--qs-stack-space': '0.875rem' } }
				>
					<div className="grid gap-3 md:grid-cols-2">
						<div>
							<label className="mb-2 block text-sm font-medium text-text-primary">
								{ attrs.nameLabel || 'Name' }
							</label>
							<input
								type="text"
								className="qs-input"
								placeholder={ attrs.namePlaceholder || 'Your full name' }
								disabled
							/>
						</div>
						<div>
							<label className="mb-2 block text-sm font-medium text-text-primary">
								{ attrs.emailLabel || 'Email' }
							</label>
							<input
								type="email"
								className="qs-input"
								placeholder={ attrs.emailPlaceholder || 'you@company.com' }
								disabled
							/>
						</div>
					</div>
					<div>
						<label className="mb-2 block text-sm font-medium text-text-primary">
							{ attrs.companyLabel || 'Company' }
						</label>
						<input
							type="text"
							className="qs-input"
							placeholder={ attrs.companyPlaceholder || 'Company name' }
							disabled
						/>
					</div>
					<div>
						<label className="mb-2 block text-sm font-medium text-text-primary">
							{ attrs.messageLabel || 'Project details' }
						</label>
						<textarea
							className="qs-input"
							rows="6"
							placeholder={
								attrs.messagePlaceholder ||
								'Goals, timeline, and current challenges'
							}
							disabled
						/>
					</div>
					<div className="flex flex-wrap gap-3 pt-2">
						<button type="button" className="qs-btn qs-btn-primary" disabled>
							{ attrs.submitButtonText || 'Send Message' }
						</button>
						<button type="button" className="qs-btn qs-btn-outline" disabled>
							{ attrs.bookCallButtonText || 'Book Discovery Call' }
						</button>
					</div>
					<p className="text-xs text-text-muted">
						{ attrs.recipientEmail
							? `Recipient: ${ attrs.recipientEmail }`
							: 'Set Recipient Email in block settings.' }
					</p>
				</form>
			</div>
		</>
	);
}
