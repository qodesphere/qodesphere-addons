import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl, TextareaControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

export default function Edit( props ) {
	const attrs = props.attributes;
	const { setAttributes } = props;
	const blockProps = useBlockProps( {
		className: 'qs-wordpress-support-form-block qs-card',
	} );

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
							'Support requests will be sent to this email address.',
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
			</InspectorControls>

			<div { ...blockProps }>
				<h2 className="qs-h2 text-3xl">
					{ attrs.formTitle || 'Get WordPress Help' }
				</h2>
				<p className="qs-small mt-3">
					{ attrs.formDescription ||
						'Share the issue and current status so I can understand the impact, identify the likely path forward and respond with a practical next step.' }
				</p>
				<form
					className="mt-6 qs-stack"
					style={ { '--qs-stack-space': '0.875rem' } }
				>
					<div className="grid gap-3 md:grid-cols-2">
						<div>
							<label className="mb-2 block text-sm font-medium text-text-primary">
								{ __( 'Name', 'qs-addons' ) }
							</label>
							<input
								type="text"
								className="qs-input"
								placeholder={ __( 'Your full name', 'qs-addons' ) }
								disabled
							/>
						</div>
						<div>
							<label className="mb-2 block text-sm font-medium text-text-primary">
								{ __( 'Email', 'qs-addons' ) }
							</label>
							<input
								type="email"
								className="qs-input"
								placeholder={ __( 'you@company.com', 'qs-addons' ) }
								disabled
							/>
						</div>
					</div>
					<div>
						<label className="mb-2 block text-sm font-medium text-text-primary">
							{ __( 'Website URL', 'qs-addons' ) }
						</label>
						<input
							type="url"
							className="qs-input"
							placeholder="https://example.com"
							disabled
						/>
					</div>
					<div>
						<label className="mb-2 block text-sm font-medium text-text-primary">
							{ __( 'What is happening?', 'qs-addons' ) }
						</label>
						<textarea
							className="qs-input"
							rows="5"
							placeholder={ __(
								'Describe the error, affected pages and impact',
								'qs-addons'
							) }
							disabled
						/>
					</div>
					<div>
						<label className="mb-2 block text-sm font-medium text-text-primary">
							{ __( 'What have you already tried?', 'qs-addons' ) }
						</label>
						<textarea
							className="qs-input"
							rows="4"
							placeholder={ __(
								'Tell me what has been tested so far',
								'qs-addons'
							) }
							disabled
						/>
					</div>
					<div>
						<label className="mb-2 block text-sm font-medium text-text-primary">
							{ __( 'Urgency', 'qs-addons' ) }
						</label>
						<select className="qs-input" disabled>
							<option>{ __( 'Today', 'qs-addons' ) }</option>
							<option>{ __( 'This week', 'qs-addons' ) }</option>
							<option>{ __( 'No rush', 'qs-addons' ) }</option>
						</select>
					</div>
					<div className="pt-2">
						<button type="button" className="qs-btn qs-btn-primary" disabled>
							{ __( "Tell Me What's Broken", 'qs-addons' ) }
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
