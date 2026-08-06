import { useBlockProps } from '@wordpress/block-editor';

export default function Edit( props ) {
	const blockProps = useBlockProps( {
		className: 'qs-newsletter-signup',
	} );
	const placeholder = props.attributes.placeholder || 'you@company.com';
	const buttonLabel = props.attributes.buttonLabel || 'Join';

	return (
		<div { ...blockProps }>
			<form className="flex gap-2">
				<input
					type="email"
					className="qs-input border-border-strong bg-background text-text-primary placeholder:text-text-muted focus:border-primary"
					placeholder={ placeholder }
					disabled
				/>
				<button type="button" className="qs-btn qs-btn-primary px-4" disabled>
					{ buttonLabel }
				</button>
			</form>
		</div>
	);
}
