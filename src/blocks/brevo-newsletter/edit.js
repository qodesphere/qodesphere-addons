import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, TextControl, TextareaControl } from '@wordpress/components';

export default function Edit( { attributes, setAttributes } ) {
	const title = attributes.title || 'Newsletter';
	const description =
		attributes.description ||
		'Practical strategies to monetize your WordPress content, attract more readers, and build recurring revenue—plus product updates and new tutorials, once a month.';
	const shortcode = attributes.shortcode || '[sibwp_form id=2]';
	const blockProps = useBlockProps( {
		className: 'qs-brevo-newsletter',
	} );

	return (
		<>
			<InspectorControls>
				<PanelBody title="Newsletter Content" initialOpen={ true }>
					<TextControl
						label="Title"
						value={ title }
						onChange={ ( value ) => setAttributes( { title: value } ) }
					/>
					<TextareaControl
						label="Description"
						value={ description }
						onChange={ ( value ) => setAttributes( { description: value } ) }
					/>
					<TextareaControl
						label="Brevo shortcode"
						help="Paste the Brevo form shortcode, for example [sibwp_form id=2]."
						value={ shortcode }
						onChange={ ( value ) => setAttributes( { shortcode: value } ) }
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<h2 className="qs-brevo-newsletter__title">{ title }</h2>
				<p className="qs-brevo-newsletter__description">{ description }</p>
				<div className="qs-brevo-newsletter__shortcode-preview">
					{ shortcode }
				</div>
			</div>
		</>
	);
}
