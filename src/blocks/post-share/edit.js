import { useBlockProps } from '@wordpress/block-editor';

export default function Edit( props ) {
	const blockProps = useBlockProps( {
		className: 'qs-post-share mt-10 border-t border-border-light pt-8',
	} );
	const heading = props.attributes.heading || 'Share this post';

	return (
		<div { ...blockProps }>
			<p className="text-sm text-text-muted">{ heading }</p>
			<div className="mt-3 flex flex-wrap gap-2">
				<button type="button" className="qs-btn qs-btn-outline px-4">
					Facebook
				</button>
				<button type="button" className="qs-btn qs-btn-outline px-4">
					X/Twitter
				</button>
				<button type="button" className="qs-btn qs-btn-outline px-4">
					LinkedIn
				</button>
				<button type="button" className="qs-btn qs-btn-outline px-4">
					Email
				</button>
			</div>
		</div>
	);
}
