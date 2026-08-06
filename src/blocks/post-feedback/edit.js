import { useBlockProps } from '@wordpress/block-editor';

export default function Edit( props ) {
	const blockProps = useBlockProps( {
		className: 'qs-post-feedback mt-10 border-t border-border-light pt-8',
	} );
	const heading = props.attributes.heading || 'Was this useful?';

	return (
		<div { ...blockProps }>
			<p className="text-sm text-text-muted">{ heading }</p>
			<div className="mt-3 flex flex-wrap gap-2">
				<button type="button" className="qs-btn qs-btn-outline">
					Yes
				</button>
				<button type="button" className="qs-btn qs-btn-outline">
					Needs More Detail
				</button>
			</div>
		</div>
	);
}
