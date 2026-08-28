import { useBlockProps } from '@wordpress/block-editor';

export default function Edit( props ) {
	const blockProps = useBlockProps( {
		className: 'qs-newsletter-signup',
	} );
	const placeholder = props.attributes.placeholder || 'you@company.com';
	const buttonLabel = props.attributes.buttonLabel || 'Join';

	return (
		<div { ...blockProps }>
			<form className="qs-newsletter-signup__form">
				<input
					type="email"
					className="qs-newsletter-signup__input"
					placeholder={ placeholder }
					disabled
				/>
				<button type="button" className="qs-newsletter-signup__submit" disabled>
					{ buttonLabel }
				</button>
			</form>
		</div>
	);
}
